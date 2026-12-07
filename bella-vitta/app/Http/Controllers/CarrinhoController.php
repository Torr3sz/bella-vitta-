<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Services\Carrinho;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CarrinhoController extends Controller
{
    public function __construct(private Carrinho $carrinho)
    {
    }

    public function index(): View
    {
        $c = $this->carrinho->detalhado();
        if ($c['removidos'] > 0) {
            session()->now('info', 'Alguns itens deixaram de estar disponíveis e foram removidos do carrinho.');
        }

        return view('loja.carrinho', ['c' => $c]);
    }

    public function adicionar(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'produto_id' => ['required', 'integer'],
            'quantidade' => ['required', 'integer', 'min:1', 'max:'.Carrinho::QTD_MAXIMA],
        ]);

        $produto = Produto::where('disponivel', true)->find($dados['produto_id']);
        if (! $produto) {
            return back()->with('erro', 'Este produto não está disponível.');
        }

        $this->carrinho->adicionar($produto->id, (int) $dados['quantidade']);

        return back()->with('ok', '"'.$produto->nome.'" foi adicionado ao carrinho.');
    }

    /** Um único formulário: atualizar quantidades, remover um item ou esvaziar. */
    public function atualizar(Request $request): RedirectResponse
    {
        if ($request->filled('remover')) {
            $this->carrinho->remover((int) $request->input('remover'));
            return redirect()->route('carrinho')->with('ok', 'Item removido do carrinho.');
        }

        if ($request->input('acao') === 'limpar') {
            $this->carrinho->limpar();
            return redirect()->route('carrinho')->with('ok', 'Carrinho esvaziado.');
        }

        $quantidades = $request->input('qtd', []);
        if (is_array($quantidades)) {
            foreach ($quantidades as $id => $qtd) {
                if (is_numeric($qtd)) {
                    $this->carrinho->definir((int) $id, (int) $qtd);
                }
            }
        }

        return redirect()->route('carrinho')->with('ok', 'Carrinho atualizado.');
    }
}
