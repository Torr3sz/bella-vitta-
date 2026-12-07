<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** Cadastro, login e logout do CLIENTE. O admin tem login próprio (Admin\AuthController). */
class AuthController extends Controller
{
    public function formCadastro(): View
    {
        return view('loja.cadastro');
    }

    public function cadastrar(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'telefone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', Password::min(6)],
        ]);

        // Só estes campos: o cadastro público sempre cria "cliente" (tipo não é fillable).
        $usuario = new User($dados);
        $usuario->tipo = User::TIPO_CLIENTE;
        $usuario->save();

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->route('inicio')->with('ok', 'Conta criada com sucesso! Bem-vindo ao Bella Vitta.');
    }

    public function formLogin(): View
    {
        return view('loja.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $this->autenticar($request, User::TIPO_CLIENTE);

        return redirect()->intended(route('inicio'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $eraAdmin = $request->user()?->isAdmin();

        Auth::logout();
        $request->session()->invalidate();      // apaga também o carrinho
        $request->session()->regenerateToken();

        return redirect()->route($eraAdmin ? 'admin.login' : 'inicio')->with('ok', 'Você saiu da sua conta.');
    }

    /**
     * Confere e-mail/senha E o tipo da conta: cliente não entra pelo login do admin
     * e admin não entra pelo login do cliente. Mensagem genérica para não revelar se o e-mail existe.
     */
    public static function autenticar(Request $request, string $tipo): void
    {
        $credenciais = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $credenciais['tipo'] = $tipo;

        if (! Auth::attempt($credenciais)) {
            throw ValidationException::withMessages(['email' => 'E-mail ou senha inválidos.']);
        }

        $request->session()->regenerate();
    }
}
