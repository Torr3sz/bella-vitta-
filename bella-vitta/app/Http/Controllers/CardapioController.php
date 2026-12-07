<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CardapioController extends Controller
{
    /**
     * Classes CSS das páginas originais (entradas.php, prato-principal.php, bebidas.php,
     * sobremesas.php), escolhidas pelo nome da categoria para manter o visual de cada uma.
     * Categorias novas usam o visual das Entradas.
     */
    private const VISUAL = [
        'entradas' => ['', 'pagina-entradas'],
        'pratos-principais' => ['pagina-pratos', 'prato'],
        'bebidas' => ['pagina-bebidas', 'bebida'],
        'sobremesas' => ['pagina-sobremesa', 'sobremesa'],
    ];

    public function show(Categoria $categoria): View
    {
        $produtos = $categoria->produtos()
            ->where('disponivel', true)   // indisponível não aparece para o cliente
            ->orderBy('nome')
            ->get();

        [$classeBody, $classeLista] = self::VISUAL[Str::slug($categoria->nome)] ?? self::VISUAL['entradas'];

        return view('loja.cardapio', compact('categoria', 'produtos', 'classeBody', 'classeLista'));
    }
}
