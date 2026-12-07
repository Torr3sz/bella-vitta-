<?php

use App\Http\Middleware\VerificarTipo;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Controle de acesso por tipo de usuário: ->middleware('tipo:admin') / ('tipo:cliente')
        $middleware->alias(['tipo' => VerificarTipo::class]);

        // Quem não está logado e cai numa rota com 'auth' vai para o login do cliente.
        $middleware->redirectGuestsTo(fn () => route('login'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Páginas de erro amigáveis ficam em resources/views/errors (403, 404, 419, 429, 500).
    })->create();
