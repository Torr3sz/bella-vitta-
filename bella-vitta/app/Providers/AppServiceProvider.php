<?php

namespace App\Providers;

use App\Models\Categoria;
use App\Services\Carrinho;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Carrinho::class);
    }

    public function boot(): void
    {
        // Proteção contra força bruta: 10 tentativas por minuto para cada e-mail + IP.
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(10)->by(mb_strtolower((string) $request->input('email')).'|'.$request->ip());
        });

        // Menu do site: categorias reais do banco + quantidade de itens no carrinho.
        View::composer('layouts.loja', function ($view) {
            $view->with([
                'menuCategorias' => Categoria::query()
                    ->whereHas('produtos', fn ($q) => $q->where('disponivel', true))
                    ->orderBy('id')
                    ->get(),
                'qtdCarrinho' => app(Carrinho::class)->quantidadeTotal(),
            ]);
        });
    }
}
