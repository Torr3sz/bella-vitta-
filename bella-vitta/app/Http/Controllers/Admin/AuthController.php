<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\AuthController as LoginCliente;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Login do painel. Só aceita contas do tipo "admin" (criadas pelo seeder). */
class AuthController extends Controller
{
    public function formLogin(): View
    {
        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        LoginCliente::autenticar($request, User::TIPO_ADMIN);

        return redirect()->intended(route('admin.dashboard'));
    }
}
