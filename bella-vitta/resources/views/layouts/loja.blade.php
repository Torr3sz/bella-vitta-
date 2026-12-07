<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Bella Vitta')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=4">
</head>

<body class="@yield('classe_body')" style="background-color: #fce1ab;">

<header>
    <img src="{{ asset('imagen/italicanva2.pnj.jfif') }}" alt="Banner do restaurante">
</header>

<nav class="menu-topo">
    <a href="{{ route('inicio') }}">Início</a>
    @foreach ($menuCategorias as $cat)
        <a href="{{ route('cardapio', $cat) }}">{{ $cat->nome }}</a>
    @endforeach
    <a href="{{ route('carrinho') }}">Carrinho ({{ $qtdCarrinho }})</a>

    @auth
        @if (auth()->user()->tipo === 'cliente')
            <a href="{{ route('pedidos.index') }}">Meus pedidos</a>
            <a href="{{ route('enderecos.index') }}">Endereços</a>
            <span class="usuario">Olá, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') ?: auth()->user()->name }}</span>
        @else
            <a href="{{ route('admin.dashboard') }}">Painel admin</a>
        @endif
        <form method="post" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="link-menu">Sair</button>
        </form>
    @else
        <a href="{{ route('login') }}">Entrar</a>
        <a href="{{ route('cadastro') }}">Cadastrar</a>
    @endauth
</nav>

@include('partials.avisos')

@yield('conteudo')

<footer class="rodape-site">
    <a href="{{ route('admin.login') }}">Área administrativa</a>
</footer>

</body>
</html>
