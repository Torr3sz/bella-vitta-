@extends('layouts.loja')

@section('titulo', 'Cadastro - Bella Vitta')

@section('conteudo')
<div style="text-align: center;">

    <h2 style="font-family: Georgia;">
    Seja bem-vindo ao Bella Vitta!
    </h2>

 <form method="post" action="{{ route('cadastro') }}" class="caixa-cadastro" novalidate>
    @csrf

    <h2>Cadastro de cliente</h2>

    <label for="name">Nome completo:</label>
    <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Digite seu nome completo" maxlength="100" required>

<br><br>

    <label for="email">E-mail:</label>
    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Digite seu e-mail" maxlength="150" required>

<br><br>

    <label for="telefone">Telefone:</label>
    <input type="tel" id="telefone" name="telefone" value="{{ old('telefone') }}" placeholder="Digite seu telefone" maxlength="20">

<br><br>

    <label for="password">Senha:</label>
    <input type="password" id="password" name="password" placeholder="Mínimo de 6 caracteres" minlength="6" autocomplete="new-password" required>

<br><br>

    <button type="submit" class="botao">Cadastrar</button>

    <p class="texto-pequeno">Já tem conta? <a href="{{ route('login') }}">Entrar</a></p>
</form>
</div>
@endsection
