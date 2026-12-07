@extends('layouts.admin')

@section('titulo', 'Login')

@section('conteudo')
<div style="text-align: center;">
    <h2 style="font-family: Georgia;">Área administrativa</h2>

    <form method="post" action="{{ route('admin.login.enviar') }}" class="caixa-cadastro" novalidate>
        @csrf
        <h2>Entrar</h2>

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="E-mail do administrador" required>
        <br><br>
        <label for="password">Senha:</label>
        <input type="password" id="password" name="password" placeholder="Senha" autocomplete="current-password" required>
        <br><br>
        <button type="submit" class="botao">Entrar</button>
    </form>
</div>
@endsection
