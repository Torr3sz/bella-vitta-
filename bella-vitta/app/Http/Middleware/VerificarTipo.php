<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Libera a rota apenas para usuários logados do tipo informado.
 * Uso nas rotas: ->middleware('tipo:cliente') ou ->middleware('tipo:admin').
 */
class VerificarTipo
{
    public function handle(Request $request, Closure $next, string $tipo): Response
    {
        $usuario = Auth::user();
        $loginDaArea = $tipo === 'admin' ? 'admin.login' : 'login';

        if (! $usuario) {
            // Guarda a página pedida para voltar a ela depois do login.
            return redirect()->guest(route($loginDaArea))
                ->with('erro', $tipo === 'admin'
                    ? 'Acesso restrito. Entre com uma conta de administrador.'
                    : 'Faça login para continuar.');
        }

        if ($usuario->tipo !== $tipo) {
            if ($tipo === 'admin') {
                return redirect()->route('admin.login')
                    ->with('erro', 'Acesso restrito. Entre com uma conta de administrador.');
            }
            return redirect()->route('admin.dashboard')
                ->with('info', 'Você está logado como administrador. Para comprar, saia e entre com uma conta de cliente.');
        }

        return $next($request);
    }
}
