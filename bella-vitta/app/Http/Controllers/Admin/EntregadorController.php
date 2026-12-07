<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Entregador;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Entregadores são funcionários do restaurante: não têm login. */
class EntregadorController extends Controller
{
    public function index(): View
    {
        return view('admin.entregadores', ['entregadores' => $this->lista(), 'editando' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        Entregador::create($this->validar($request));

        return redirect()->route('admin.entregadores.index')->with('ok', 'Entregador cadastrado.');
    }

    public function edit(Entregador $entregador): View
    {
        return view('admin.entregadores', ['entregadores' => $this->lista(), 'editando' => $entregador]);
    }

    public function update(Request $request, Entregador $entregador): RedirectResponse
    {
        $entregador->update($this->validar($request));

        return redirect()->route('admin.entregadores.index')->with('ok', 'Entregador atualizado.');
    }

    public function ativo(Request $request, Entregador $entregador): RedirectResponse
    {
        $entregador->update(['ativo' => $request->boolean('ativo')]);

        return back()->with('ok', $entregador->nome.' agora está '.($entregador->ativo ? 'ativo' : 'inativo').'.');
    }

    public function destroy(Entregador $entregador): RedirectResponse
    {
        if ($entregador->pedidos()->exists()) {
            return back()->with('erro', $entregador->nome.' já tem entregas no histórico e não pode ser excluído. Desative-o.');
        }
        $entregador->delete();

        return redirect()->route('admin.entregadores.index')->with('ok', 'Entregador excluído.');
    }

    private function lista()
    {
        return Entregador::withCount('pedidos')->orderBy('nome')->get();
    }

    private function validar(Request $request): array
    {
        $request->merge(['ativo' => $request->boolean('ativo')]);

        return $request->validate([
            'nome' => ['required', 'string', 'max:100'],
            'telefone' => ['required', 'string', 'max:20'],
            'ativo' => ['boolean'],
        ]);
    }
}
