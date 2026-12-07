<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Produto;
use App\Support\Dinheiro;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProdutoController extends Controller
{
    /** Lista TODOS os produtos, inclusive indisponíveis. */
    public function index(): View
    {
        return $this->tela(null);
    }

    public function store(Request $request): RedirectResponse
    {
        Produto::create($this->validar($request));

        return redirect()->route('admin.produtos.index')->with('ok', 'Produto cadastrado.');
    }

    public function edit(Produto $produto): View
    {
        return $this->tela($produto);
    }

    public function update(Request $request, Produto $produto): RedirectResponse
    {
        // Pedidos antigos não mudam: cada item guarda nome e preço da época da compra.
        $produto->update($this->validar($request));

        return redirect()->route('admin.produtos.index')->with('ok', 'Produto atualizado.');
    }

    public function disponibilidade(Request $request, Produto $produto): RedirectResponse
    {
        $produto->update(['disponivel' => $request->boolean('disponivel')]);

        return back()->with('ok', '"'.$produto->nome.'" agora está '.($produto->disponivel ? 'disponível' : 'indisponível').'.');
    }

    public function destroy(Produto $produto): RedirectResponse
    {
        // Itens de pedidos antigos ficam com produto_id nulo, mas mantêm nome e preço.
        $produto->delete();

        return redirect()->route('admin.produtos.index')->with('ok', 'Produto excluído.');
    }

    private function tela(?Produto $editando): View
    {
        return view('admin.produtos', [
            'produtos' => Produto::with('categoria')->orderBy('categoria_id')->orderBy('nome')->get(),
            'categorias' => Categoria::orderBy('nome')->get(),
            'editando' => $editando,
        ]);
    }

    private function validar(Request $request): array
    {
        $request->merge([
            'preco' => Dinheiro::normalizarEntrada($request->input('preco')) ?? $request->input('preco'),
            'disponivel' => $request->boolean('disponivel'),
        ]);

        return $request->validate([
            'categoria_id' => ['required', 'integer', 'exists:categorias,id'],
            'nome' => ['required', 'string', 'max:120'],
            'descricao' => ['nullable', 'string', 'max:500'],
            'preco' => ['required', 'numeric', 'min:0.01', 'max:99999.99'],
            'disponivel' => ['boolean'],
        ], [], ['categoria_id' => 'categoria', 'descricao' => 'descrição', 'preco' => 'preço']);
    }
}
