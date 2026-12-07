<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo') - Bella Vitta Admin</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=4">
</head>

<body class="pagina-admin" style="background-color: #fce1ab;">

<header>
    <img src="{{ asset('imagen/italicanva2.pnj.jfif') }}" alt="Banner do restaurante">
</header>

<nav class="menu-topo menu-admin">
    @if (auth()->user()?->tipo === 'admin')
        <a href="{{ route('admin.dashboard') }}">Painel</a>
        <a href="{{ route('admin.pedidos.index') }}">Pedidos</a>
        <a href="{{ route('admin.produtos.index') }}">Produtos</a>
        <a href="{{ route('admin.categorias.index') }}">Categorias</a>
        <a href="{{ route('admin.entregadores.index') }}">Entregadores</a>
        <a href="{{ route('admin.clientes.index') }}">Clientes</a>
        <a href="{{ route('inicio') }}">Ver site</a>
        <span class="usuario">{{ auth()->user()->name }}</span>
        <form method="post" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="link-menu">Sair</button>
        </form>
    @else
        <a href="{{ route('inicio') }}">Voltar ao site</a>
    @endif
</nav>

@include('partials.avisos')

@yield('conteudo')

</body>
</html>
