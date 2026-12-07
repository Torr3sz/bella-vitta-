<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnderecoRequest;
use App\Models\Endereco;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** CRUD dos endereços do cliente logado. Cada cliente só enxerga os próprios. */
class EnderecoController extends Controller
{
    public function index(Request $request): View
    {
        return view('loja.enderecos', [
            'enderecos' => $request->user()->enderecos()->orderBy('id')->get(),
            'editando' => null,
            'voltar' => $request->query('voltar') === 'pedido',
        ]);
    }

    public function store(EnderecoRequest $request): RedirectResponse
    {
        $request->user()->enderecos()->create($request->validated());

        return $this->voltar($request)->with('ok', 'Endereço cadastrado.');
    }

    public function edit(Request $request, Endereco $endereco): View
    {
        $this->garantirDono($request, $endereco);

        return view('loja.enderecos', [
            'enderecos' => $request->user()->enderecos()->orderBy('id')->get(),
            'editando' => $endereco,
            'voltar' => $request->query('voltar') === 'pedido',
        ]);
    }

    public function update(EnderecoRequest $request, Endereco $endereco): RedirectResponse
    {
        $this->garantirDono($request, $endereco);
        $endereco->update($request->validated());

        return $this->voltar($request)->with('ok', 'Endereço atualizado.');
    }

    public function destroy(Request $request, Endereco $endereco): RedirectResponse
    {
        $this->garantirDono($request, $endereco);
        // Pedidos antigos guardam cópia do endereço (entrega_*), então podem continuar existindo.
        $endereco->delete();

        return $this->voltar($request)->with('ok', 'Endereço excluído.');
    }

    /** Endereço de outro cliente responde 404 (nem confirma que existe). */
    private function garantirDono(Request $request, Endereco $endereco): void
    {
        abort_unless($endereco->user_id === $request->user()->id, 404);
    }

    private function voltar(Request $request): RedirectResponse
    {
        return redirect()->route('enderecos.index', $request->input('voltar') === 'pedido' ? ['voltar' => 'pedido'] : []);
    }
}
