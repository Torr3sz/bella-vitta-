<?php

namespace App\Services;

use App\Models\Produto;
use App\Support\Dinheiro;

/**
 * Carrinho guardado na sessão: [produto_id => quantidade].
 * Não existe tabela de carrinho. Só IDs e quantidades ficam na sessão;
 * nome e preço são sempre lidos do banco, e o total definitivo é recalculado
 * pelo PedidoService ao finalizar.
 */
class Carrinho
{
    public const CHAVE = 'carrinho';
    public const QTD_MAXIMA = 50;

    public function itens(): array
    {
        $itens = session(self::CHAVE, []);
        return is_array($itens) ? $itens : [];
    }

    public function quantidadeTotal(): int
    {
        return (int) array_sum($this->itens());
    }

    public function adicionar(int $produtoId, int $quantidade): void
    {
        $itens = $this->itens();
        $itens[$produtoId] = max(1, min(self::QTD_MAXIMA, ($itens[$produtoId] ?? 0) + $quantidade));
        session([self::CHAVE => $itens]);
    }

    public function definir(int $produtoId, int $quantidade): void
    {
        if ($quantidade <= 0) {
            $this->remover($produtoId);
            return;
        }
        $itens = $this->itens();
        $itens[$produtoId] = min(self::QTD_MAXIMA, $quantidade);
        session([self::CHAVE => $itens]);
    }

    public function remover(int $produtoId): void
    {
        $itens = $this->itens();
        unset($itens[$produtoId]);
        session([self::CHAVE => $itens]);
    }

    public function limpar(): void
    {
        session()->forget(self::CHAVE);
    }

    /**
     * Linhas do carrinho com dados reais do banco. Itens que ficaram indisponíveis
     * ou foram excluídos saem do carrinho (e são contados em "removidos").
     *
     * @return array{linhas: array<int, array>, total: int, removidos: int}
     */
    public function detalhado(): array
    {
        $res = ['linhas' => [], 'total' => 0, 'removidos' => 0];
        $itens = $this->itens();
        if (! $itens) {
            return $res;
        }

        $produtos = Produto::with('categoria')
            ->whereIn('id', array_keys($itens))
            ->where('disponivel', true)
            ->get()
            ->keyBy('id');

        foreach ($itens as $id => $qtd) {
            $produto = $produtos->get((int) $id);
            if (! $produto) {
                $this->remover((int) $id);
                $res['removidos']++;
                continue;
            }
            $preco = Dinheiro::paraCentavos($produto->preco);
            $subtotal = $preco * (int) $qtd;
            $res['linhas'][] = [
                'id' => $produto->id,
                'nome' => $produto->nome,
                'categoria' => $produto->categoria?->nome,
                'preco' => $preco,
                'quantidade' => (int) $qtd,
                'subtotal' => $subtotal,
            ];
            $res['total'] += $subtotal;
        }

        return $res;
    }
}
