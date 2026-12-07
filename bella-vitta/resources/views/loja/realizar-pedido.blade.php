@extends('layouts.loja')

@section('titulo', 'Finalizar pedido - Bella Vitta')

@section('conteudo')
@php
    $opcaoAtual = (string) old('endereco_opcao', $enderecos->isNotEmpty() ? (string) $enderecos->first()->id : 'novo');
    $valorSugerido = old('valor_pago', number_format($c['total'] / 100, 2, ',', ''));
@endphp
    <main class="realizar-pedido">
        <h1>Finalize o seu pedido</h1>

<form method="post" action="{{ route('pedido.store') }}" novalidate>
@csrf
<input type="hidden" name="checkout_token" value="{{ $token }}">

<div class="caixa-endereco">

    <h3>Endereço de entrega</h3>

    @foreach ($enderecos as $en)
        <label class="opcao-endereco">
            <input type="radio" name="endereco_opcao" value="{{ $en->id }}" @checked($opcaoAtual === (string) $en->id)>
            <strong>{{ $en->apelido ?: 'Endereço' }}</strong><br>
            <small>{{ endereco_texto($en) }}</small>
        </label>
    @endforeach

    <label class="opcao-endereco">
        <input type="radio" name="endereco_opcao" value="novo" @checked($opcaoAtual === 'novo')>
        <strong>Usar um novo endereço</strong>
    </label>

    <p class="texto-pequeno">Para o novo endereço, preencha os campos abaixo (ele também fica salvo em "Endereços"):</p>
    @include('partials.endereco-campos', ['valores' => null, 'prefixo' => 'novo_'])
    <p class="texto-pequeno"><a href="{{ route('enderecos.index', ['voltar' => 'pedido']) }}">Gerenciar meus endereços</a></p>
</div>

<div class="meu-pedido">

<h3>Resumo do seu pedido</h3>

<div class="resumo-produto">
@foreach ($c['linhas'] as $l)
    <div class="item-produto">
        <span>{{ $l['quantidade'] }}x {{ $l['nome'] }}</span>
        <span>{{ centavos_moeda($l['subtotal']) }}</span>
    </div>
@endforeach
    <div class="total-pedido">
        <strong>Total</strong>
        <strong>{{ centavos_moeda($c['total']) }}</strong>
    </div>
</div>

<p>Data do pedido: {{ now()->format('d/m/Y') }}</p>

<div class="campo-pedido">
    <h3>Pagamento em dinheiro</h3>
    <label for="valor_pago">Com quanto você vai pagar? (R$)</label>
    <input type="text" id="valor_pago" name="valor_pago" value="{{ $valorSugerido }}" inputmode="decimal" placeholder="Ex.: 100,00">
    <small>Deve ser igual ou maior que o total. O troco é calculado pelo restaurante.</small>

    <label for="observacao">Observação (opcional):</label>
    <textarea id="observacao" name="observacao" rows="3" maxlength="255" placeholder="Ex.: sem cebola">{{ old('observacao') }}</textarea>
</div>

<button type="submit" class="botao-finalizar">Finalizar pedido</button>
<p><a href="{{ route('carrinho') }}">&larr; Voltar ao carrinho</a></p>

</div>
</form>
    </main>
@endsection
