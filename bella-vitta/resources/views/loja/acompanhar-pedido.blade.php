@extends('layouts.loja')

@section('titulo', 'Acompanhar pedido - Bella Vitta')

@section('conteudo')
@php
    $etapas = [
        'pendente'          => ['Pedido realizado', 'Seu pedido foi recebido e aguarda confirmação.'],
        'confirmado'        => ['Pedido confirmado', 'O restaurante confirmou o seu pedido.'],
        'em_preparo'        => ['Em preparação', 'A cozinha está preparando seu pedido.'],
        'saiu_para_entrega' => ['Saiu para entrega', 'Seu pedido está a caminho!'],
        'entregue'          => ['Pedido entregue', 'Bom apetite!'],
    ];
    $fluxo = array_keys($etapas);
    $posAtual = array_search($pedido->status, $fluxo, true);
@endphp
    <main class="acompanhar-pedido">
        <h1>Acompanhe seu pedido</h1>

        <div class="pedido">
            <h2>Pedido #{{ $pedido->id }}</h2>

            <p>Cliente: {{ auth()->user()->name }}</p>

<h3>Resumo do pedido</h3>

            @include('partials.pedido-itens')

            <p>Data do pedido: {{ data_br($pedido->created_at) }}</p>
            @include('partials.pedido-pagamento')
            <p>Entrega em:<br>{{ endereco_texto($pedido, 'entrega_') }}</p>
            @if ($pedido->observacao)<p>Observação: {{ $pedido->observacao }}</p>@endif
            @if ($pedido->entregador)
                <p>Entregador: {{ $pedido->entregador->nome }} ({{ $pedido->entregador->telefone }})</p>
            @endif

            <h3>Status do pedido</h3>

@if ($pedido->status === 'cancelado')
            <div class="aviso aviso-erro"><p><strong>Pedido cancelado.</strong></p></div>
@else
<div class="status">
    @foreach ($etapas as $chave => [$tituloEtapa, $descricao])
        @php
            $pos = $loop->index;
            if ($pedido->status === 'entregue' || $pos < $posAtual) { $classe = 'concluida'; $marca = '✓'; }
            elseif ($pos === $posAtual) { $classe = 'andamento'; $marca = $loop->iteration; }
            else { $classe = 'pendente'; $marca = $loop->iteration; }
        @endphp
    <div class="etapa {{ $classe }}">
        <span class="bolinha">{{ $marca }}</span>
        <div class="info">
            <strong>{{ $tituloEtapa }}</strong>
            <small>{{ $descricao }}</small>
        </div>
    </div>
    @endforeach
</div>
@endif

            <p class="texto-pequeno">O status é atualizado quando você abre ou recarrega esta página.</p>
            <div class="linha-botoes">
                <a class="link-botao" href="{{ route('pedidos.show', $pedido) }}">Atualizar status</a>
                <a class="link-botao" href="{{ route('pedidos.index') }}">Todos os pedidos</a>
            </div>
        </div>
    </main>
@endsection
