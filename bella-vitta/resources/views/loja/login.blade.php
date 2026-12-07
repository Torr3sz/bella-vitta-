@extends('layouts.loja')

@section('titulo', 'Entrar - Bella Vitta')

@section('conteudo')
<div style="text-align: center;">
    <h2 style="font-family: Georgia;">Que bom ver você de novo!</h2>

    <form method="post" action="{{ route('login') }}" class="caixa-cadastro" novalidate>
        @csrf

        <h2>Entrar</h2>

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Digite seu e-mail" required>

        <br><br>

        <label for="password">Senha:</label>
        <input type="password" id="password" name="password" placeholder="Digite sua senha" autocomplete="current-password" required>

        <br><br>

        <button type="submit" class="botao">Entrar</button>

        <p class="texto-pequeno">Ainda não tem conta? <a href="{{ route('cadastro') }}">Cadastre-se</a></p>
    </form>
</div>
@endsection
