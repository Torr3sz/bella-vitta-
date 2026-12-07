<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\View\View;

class HomeController extends Controller
{
    /** Página inicial: categorias reais do banco (as que têm produto disponível). */
    public function index(): View
    {
        $categorias = Categoria::query()
            ->whereHas('produtos', fn ($q) => $q->where('disponivel', true))
            ->orderBy('id')
            ->get();

        return view('loja.inicio', compact('categorias'));
    }
}
