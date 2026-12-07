@extends('layouts.loja')

@section('titulo', 'Compra concluída - Bella Vitta')

@section('conteudo')
<main class="mensagem-conclusao">

    <div class="caixa-conclusao">
        <h1>Compra concluída!</h1>

        <h2>Muito obrigada pela preferência!</h2>

        <p>Seu pedido <strong>#{{ $pedido->id }}</strong> foi recebido com sucesso.</p>
        <p>Status atual: <strong>{{ status_rotulo($pedido->status) }}</strong></p>

        <div class="bloco-conclusao">
            @include('partials.pedido-itens')
            @include('partials.pedido-pagamento')
            <p>Entrega em:<br><strong>{{ endereco_texto($pedido, 'entrega_') }}</strong></p>
            @if ($pedido->observacao)
                <p>Observação: {{ $pedido->observacao }}</p>
            @endif
        </div>

        <p>Esperamos que aproveite sua refeição!</p>

        <a href="{{ route('inicio') }}">Voltar ao início</a>

<div class="botao-status">
    <a href="{{ route('pedidos.show', $pedido) }}">Status do pedido</a>
</div>
    </div>

</main>
@endsection
