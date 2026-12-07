<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnderecoRequest;
use App\Models\Pedido;
use App\Services\Carrinho;
use App\Services\PedidoService;
use App\Support\Dinheiro;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

/** Pedidos do CLIENTE: finalizar, concluir e acompanhar. */
class PedidoController extends Controller
{
    public function __construct(private Carrinho $carrinho, private PedidoService $pedidos)
    {
    }

    /** Tela "Finalize o seu pedido" (endereço + resumo + pagamento em dinheiro). */
    public function checkout(Request $request): View|RedirectResponse
    {
        $c = $this->carrinho->detalhado();
        if (! $c['linhas']) {
            return redirect()->route('carrinho')->with('erro', 'Seu carrinho está vazio. Adicione produtos antes de finalizar.');
        }
        if ($c['removidos'] > 0) {
            session()->now('info', 'Alguns itens deixaram de estar disponíveis e foram removidos do carrinho.');
        }

        // Token de uso único: evita pedido duplicado por clique duplo ou "voltar + reenviar".
        $token = Str::random(40);
        session(['checkout_token' => $token]);

        $enderecos = $request->user()->enderecos()->orderBy('id')->get();

        return view('loja.realizar-pedido', compact('c', 'enderecos', 'token'));
    }

    public function store(Request $request): RedirectResponse
    {
        // 1) Envio duplicado: o token só vale uma vez.
        $tokenSessao = session()->pull('checkout_token');
        if (! is_string($tokenSessao) || ! hash_equals($tokenSessao, (string) $request->input('checkout_token'))) {
            return redirect()->route('pedidos.index')
                ->with('info', 'Este pedido já foi enviado ou a página expirou. Confira abaixo antes de pedir de novo.');
        }

        // 2) Carrinho conferido com o banco.
        $c = $this->carrinho->detalhado();
        if (! $c['linhas']) {
            return redirect()->route('carrinho')->with('erro', 'Seu carrinho está vazio.');
        }
        if ($c['removidos'] > 0) {
            return redirect()->route('pedido.checkout')
                ->with('erro', 'Alguns itens ficaram indisponíveis e foram removidos. Confira o resumo e finalize novamente.');
        }

        // 3) Validação do formulário.
        $request->merge(['valor_pago' => Dinheiro::normalizarEntrada($request->input('valor_pago')) ?? $request->input('valor_pago')]);
        $novo = $request->input('endereco_opcao') === 'novo';
        if ($novo) {
            $request->merge(EnderecoRequest::normalizar($request->all(), 'novo_'));
        }

        $regras = [
            'endereco_opcao' => ['required'],
            'valor_pago' => ['required', 'numeric', 'min:0.01', 'max:9999999'],
            'observacao' => ['nullable', 'string', 'max:255'],
        ] + ($novo ? EnderecoRequest::regras('novo_') : []);

        $atributos = ['endereco_opcao' => 'endereço de entrega', 'valor_pago' => 'valor em dinheiro', 'observacao' => 'observação']
            + ($novo ? EnderecoRequest::atributos('novo_') : []);

        $dados = $request->validate($regras, [], $atributos);

        // 4) Endereço (novo ou já salvo) + pedido na mesma transação.
        $usuario = $request->user();
        $itens = collect($c['linhas'])->mapWithKeys(fn ($l) => [$l['id'] => $l['quantidade']])->all();

        $pedido = DB::transaction(function () use ($novo, $dados, $usuario, $itens) {
            $endereco = $novo
                ? $usuario->enderecos()->create(EnderecoRequest::semPrefixo($dados, 'novo_'))
                : $usuario->enderecos()->find((int) $dados['endereco_opcao']);

            if (! $endereco) {
                throw \Illuminate\Validation\ValidationException::withMessages(['endereco_opcao' => 'Escolha um endereço de entrega.']);
            }

            return $this->pedidos->criar($usuario, $endereco, $itens, (string) $dados['valor_pago'], $dados['observacao'] ?? null);
        });

        $this->carrinho->limpar();

        return redirect()->route('pedido.concluido', $pedido);
    }

    /** Tela "Compra concluída" com os dados reais do pedido. */
    public function concluido(Request $request, Pedido $pedido): View
    {
        $this->garantirDono($request, $pedido);
        $pedido->load('itens', 'entregador');

        return view('loja.conclusao', compact('pedido'));
    }

    /** "Meus pedidos". */
    public function index(Request $request): View
    {
        $pedidos = $request->user()->pedidos()->latest('id')->get();

        return view('loja.pedidos', compact('pedidos'));
    }

    /** Acompanhar um pedido (linha do tempo). Atualiza ao recarregar a página. */
    public function show(Request $request, Pedido $pedido): View
    {
        $this->garantirDono($request, $pedido);
        $pedido->load('itens', 'entregador');

        return view('loja.acompanhar-pedido', compact('pedido'));
    }

    private function garantirDono(Request $request, Pedido $pedido): void
    {
        abort_unless($pedido->user_id === $request->user()->id, 404);
    }
}
