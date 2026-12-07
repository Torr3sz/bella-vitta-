<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoriaController extends Controller
{
    public function index(): View
    {
        return view('admin.categorias', [
            'categorias' => Categoria::withCount('produtos')->orderBy('id')->get(),
            'editando' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Categoria::create($this->validar($request));

        return redirect()->route('admin.categorias.index')->with('ok', 'Categoria cadastrada.');
    }

    public function edit(Categoria $categoria): View
    {
        return view('admin.categorias', [
            'categorias' => Categoria::withCount('produtos')->orderBy('id')->get(),
            'editando' => $categoria,
        ]);
    }

    public function update(Request $request, Categoria $categoria): RedirectResponse
    {
        $categoria->update($this->validar($request, $categoria));

        return redirect()->route('admin.categorias.index')->with('ok', 'Categoria atualizada.');
    }

    public function destroy(Categoria $categoria): RedirectResponse
    {
        if ($categoria->produtos()->exists()) {
            return back()->with('erro', 'Não é possível excluir: a categoria "'.$categoria->nome.'" ainda tem produtos.');
        }
        $categoria->delete();

        return redirect()->route('admin.categorias.index')->with('ok', 'Categoria excluída.');
    }

    private function validar(Request $request, ?Categoria $categoria = null): array
    {
        return $request->validate([
            'nome' => ['required', 'string', 'max:100', Rule::unique('categorias', 'nome')->ignore($categoria?->id)],
            'descricao' => ['nullable', 'string', 'max:255'],
        ], [], ['nome' => 'nome', 'descricao' => 'descrição']);
    }
}
