<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $porStatus = Pedido::selectRaw('status, COUNT(*) as qtd')->groupBy('status')->pluck('qtd', 'status');

        $contagem = [];
        foreach (Pedido::STATUS as $status) {
            $contagem[$status] = (int) ($porStatus[$status] ?? 0);
        }

        return view('admin.dashboard', ['contagem' => $contagem, 'total' => array_sum($contagem)]);
    }
}
