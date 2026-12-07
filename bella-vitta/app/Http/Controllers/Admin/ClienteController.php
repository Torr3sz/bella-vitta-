<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

/** Consulta de clientes (somente leitura). */
class ClienteController extends Controller
{
    public function index(): View
    {
        $clientes = User::where('tipo', User::TIPO_CLIENTE)->withCount('pedidos')->orderBy('name')->get();

        return view('admin.clientes', ['clientes' => $clientes, 'cliente' => null]);
    }

    public function show(User $cliente): View
    {
        abort_unless($cliente->tipo === User::TIPO_CLIENTE, 404);
        $cliente->load(['enderecos', 'pedidos' => fn ($q) => $q->latest('id')]);

        return view('admin.clientes', ['clientes' => collect(), 'cliente' => $cliente]);
    }
}
