<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Entregador;
use App\Models\Pedido;
use App\Services\PedidoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PedidoController extends Controller
{
    public function __construct(private PedidoService $pedidos)
    {
    }

    public function index(Request $request): View
    {
        $filtro = in_array($request->query('status'), Pedido::STATUS, true) ? $request->query('status') : '';

        $pedidos = Pedido::with('cliente')
            ->when($filtro !== '', fn ($q) => $q->where('status', $filtro))
            ->latest('id')
            ->get();

        return view('admin.pedidos', compact('pedidos', 'filtro'));
    }

    public function show(Pedido $pedido): View
    {
        $pedido->load('cliente', 'itens', 'entregador');
        $entregadoresAtivos = Entregador::where('ativo', true)->orderBy('nome')->get();

        return view('admin.pedido', compact('pedido', 'entregadoresAtivos'));
    }

    public function status(Request $request, Pedido $pedido): RedirectResponse
    {
        $dados = $request->validate(['status' => ['required', Rule::in(Pedido::STATUS)]]);
        $this->pedidos->alterarStatus($pedido, $dados['status']);

        return back()->with('ok', 'Status atualizado para "'.status_rotulo($dados['status']).'".');
    }

    public function entregador(Request $request, Pedido $pedido): RedirectResponse
    {
        $dados = $request->validate(
            ['entregador_id' => ['required', 'integer', 'exists:entregadores,id']],
            ['entregador_id.required' => 'Escolha um entregador.'],
            ['entregador_id' => 'entregador'],
        );
        $entregador = Entregador::findOrFail($dados['entregador_id']);
        $this->pedidos->atribuirEntregador($pedido, $entregador);

        return back()->with('ok', 'Entregador '.$entregador->nome.' atribuído ao pedido #'.$pedido->id.'.');
    }

    public function pagamento(Pedido $pedido): RedirectResponse
    {
        $this->pedidos->confirmarPagamento($pedido);

        return back()->with('ok', 'Pagamento do pedido #'.$pedido->id.' confirmado.');
    }
}
