@extends('layouts.loja')

@section('titulo', 'Meus pedidos - Bella Vitta')

@section('conteudo')
    <main class="acompanhar-pedido">
        <h1>Acompanhe seu pedido</h1>

    @forelse ($pedidos as $p)
        <div class="pedido">
            <h2>Pedido #{{ $p->id }}</h2>
            <p>{{ data_br($p->created_at) }}</p>
            <p>Status: <strong>{{ status_rotulo($p->status) }}</strong></p>
            <p>Total: <strong>{{ moeda($p->total) }}</strong></p>
            <div class="linha-botoes"><a class="link-botao" href="{{ route('pedidos.show', $p) }}">Ver detalhes</a></div>
        </div>
    @empty
        <div class="pedido"><p>Você ainda não fez nenhum pedido.</p>
            <p><a href="{{ route('inicio') }}">Ver o cardápio</a></p></div>
    @endforelse
    </main>
@endsection
