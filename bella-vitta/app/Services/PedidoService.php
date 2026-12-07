<?php

namespace App\Services;

use App\Models\Endereco;
use App\Models\Entregador;
use App\Models\Pedido;
use App\Models\Produto;
use App\Models\User;
use App\Support\Dinheiro;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Todas as regras de negócio do pedido ficam aqui, em um só lugar.
 * Os controllers (cliente e admin) só chamam estes métodos.
 * Violação de regra => ValidationException (volta para o formulário com a mensagem).
 */
class PedidoService
{
    /**
     * Cria o pedido. O preço vem SEMPRE do banco; o total e o troco são calculados aqui.
     *
     * @param  array<int, int>  $itens  [produto_id => quantidade]
     */
    public function criar(User $cliente, Endereco $endereco, array $itens, string $valorPago, ?string $observacao): Pedido
    {
        if ($endereco->user_id !== $cliente->id) {
            throw ValidationException::withMessages(['endereco_opcao' => 'Escolha um endereço de entrega válido.']);
        }
        if (! $itens) {
            throw ValidationException::withMessages(['itens' => 'Seu carrinho está vazio.']);
        }

        return DB::transaction(function () use ($cliente, $endereco, $itens, $valorPago, $observacao) {
            $produtos = Produto::whereIn('id', array_keys($itens))->get()->keyBy('id');

            $linhas = [];
            $totalCentavos = 0;
            foreach ($itens as $produtoId => $quantidade) {
                $produto = $produtos->get((int) $produtoId);
                if (! $produto || ! $produto->disponivel) {
                    throw ValidationException::withMessages([
                        'itens' => 'Um dos produtos do carrinho não está mais disponível. Confira o carrinho e tente de novo.',
                    ]);
                }
                $quantidade = (int) $quantidade;
                if ($quantidade < 1 || $quantidade > Carrinho::QTD_MAXIMA) {
                    throw ValidationException::withMessages(['itens' => 'Quantidade inválida para "'.$produto->nome.'".']);
                }
                $precoCentavos = Dinheiro::paraCentavos($produto->preco);
                $subtotal = $precoCentavos * $quantidade;
                $totalCentavos += $subtotal;
                $linhas[] = [
                    'produto_id' => $produto->id,
                    'produto_nome' => $produto->nome,         // preço e nome históricos
                    'preco_unitario' => Dinheiro::deCentavos($precoCentavos),
                    'quantidade' => $quantidade,
                    'subtotal' => Dinheiro::deCentavos($subtotal),
                ];
            }

            $pagoCentavos = Dinheiro::paraCentavos($valorPago);
            if ($pagoCentavos < $totalCentavos) {
                throw ValidationException::withMessages([
                    'valor_pago' => 'O valor em dinheiro ('.Dinheiro::formatar($valorPago).') é menor que o total do pedido ('
                        .Dinheiro::formatar(Dinheiro::deCentavos($totalCentavos)).').',
                ]);
            }

            $pedido = new Pedido();
            $pedido->user_id = $cliente->id;
            $pedido->status = Pedido::PENDENTE;
            $pedido->total = Dinheiro::deCentavos($totalCentavos);
            $pedido->valor_pago = Dinheiro::deCentavos($pagoCentavos);
            $pedido->troco = Dinheiro::deCentavos($pagoCentavos - $totalCentavos);
            $pedido->observacao = $observacao !== '' ? $observacao : null;
            // Cópia do endereço: editar/excluir o endereço depois não muda este pedido.
            $pedido->entrega_apelido = $endereco->apelido;
            $pedido->entrega_cep = $endereco->cep;
            $pedido->entrega_rua = $endereco->rua;
            $pedido->entrega_numero = $endereco->numero;
            $pedido->entrega_complemento = $endereco->complemento;
            $pedido->entrega_bairro = $endereco->bairro;
            $pedido->entrega_cidade = $endereco->cidade;
            $pedido->entrega_estado = $endereco->estado;
            $pedido->entrega_referencia = $endereco->referencia;
            $pedido->save();

            $pedido->itens()->createMany($linhas);

            return $pedido;
        });
    }

    /** Confirma, cancela ou avança o status, respeitando o fluxo. */
    public function alterarStatus(Pedido $pedido, string $novo): Pedido
    {
        return DB::transaction(function () use ($pedido, $novo) {
            $pedido = Pedido::lockForUpdate()->findOrFail($pedido->id);

            if (! in_array($novo, Pedido::STATUS, true)) {
                throw ValidationException::withMessages(['status' => 'Status inválido.']);
            }
            if (! $pedido->podeIrPara($novo)) {
                throw ValidationException::withMessages([
                    'status' => 'Não é possível mudar de "'.status_rotulo($pedido->status).'" para "'.status_rotulo($novo).'".',
                ]);
            }
            if ($novo === Pedido::SAIU_PARA_ENTREGA && ! $pedido->entregador_id) {
                throw ValidationException::withMessages(['status' => 'Atribua um entregador antes de enviar o pedido para entrega.']);
            }
            if ($novo === Pedido::CANCELADO && $pedido->pagamento_confirmado) {
                throw ValidationException::withMessages(['status' => 'Pedido com pagamento confirmado não pode ser cancelado.']);
            }

            $pedido->status = $novo;
            $pedido->save();

            return $pedido;
        });
    }

    /** Só pedidos já confirmados (e ainda não finalizados) e só entregadores ativos. */
    public function atribuirEntregador(Pedido $pedido, Entregador $entregador): Pedido
    {
        return DB::transaction(function () use ($pedido, $entregador) {
            $pedido = Pedido::lockForUpdate()->findOrFail($pedido->id);

            if (! in_array($pedido->status, [Pedido::CONFIRMADO, Pedido::EM_PREPARO, Pedido::SAIU_PARA_ENTREGA], true)) {
                throw ValidationException::withMessages([
                    'entregador_id' => 'Só é possível atribuir entregador a pedidos confirmados que ainda não foram entregues.',
                ]);
            }
            if (! $entregador->ativo) {
                throw ValidationException::withMessages(['entregador_id' => 'Este entregador está inativo.']);
            }

            $pedido->entregador_id = $entregador->id;
            $pedido->save();

            return $pedido;
        });
    }

    /** Recebimento do dinheiro: só depois que saiu para entrega (ou entregue) e uma única vez. */
    public function confirmarPagamento(Pedido $pedido): Pedido
    {
        return DB::transaction(function () use ($pedido) {
            $pedido = Pedido::lockForUpdate()->findOrFail($pedido->id);

            if ($pedido->pagamento_confirmado) {
                throw ValidationException::withMessages(['pagamento' => 'O pagamento deste pedido já foi confirmado.']);
            }
            if (! in_array($pedido->status, [Pedido::SAIU_PARA_ENTREGA, Pedido::ENTREGUE], true)) {
                throw ValidationException::withMessages([
                    'pagamento' => 'O pagamento só pode ser confirmado quando o pedido saiu para entrega ou foi entregue.',
                ]);
            }

            $pedido->pagamento_confirmado = true;
            $pedido->pagamento_confirmado_em = now();
            $pedido->save();

            return $pedido;
        });
    }
}
