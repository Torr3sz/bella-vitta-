@extends('layouts.admin')

@section('titulo', 'Painel')

@section('conteudo')
<main class="conteudo-pagina">
    <h1>Painel administrativo</h1>

    <div class="grade-cartoes">
    @foreach ($contagem as $status => $qtd)
        <a class="cartao-numero" href="{{ route('admin.pedidos.index', ['status' => $status]) }}">
            <span class="numero">{{ $qtd }}</span>
            <span>{{ status_rotulo($status) }}</span>
        </a>
    @endforeach
    </div>

    <p class="texto-centro">Total de pedidos: <strong>{{ $total }}</strong></p>

    <div class="grade-cartoes">
        <a class="cartao-numero" href="{{ route('admin.pedidos.index') }}"><span>Pedidos</span></a>
        <a class="cartao-numero" href="{{ route('admin.produtos.index') }}"><span>Produtos</span></a>
        <a class="cartao-numero" href="{{ route('admin.categorias.index') }}"><span>Categorias</span></a>
        <a class="cartao-numero" href="{{ route('admin.entregadores.index') }}"><span>Entregadores</span></a>
        <a class="cartao-numero" href="{{ route('admin.clientes.index') }}"><span>Clientes</span></a>
    </div>
</main>
@endsection
