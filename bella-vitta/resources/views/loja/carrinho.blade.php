@extends('layouts.loja')

@section('titulo', 'Carrinho - Bella Vitta')

@section('conteudo')
<main class="realizar-pedido">
    <h1>Seu carrinho</h1>

@if (! $c['linhas'])
    <div class="meu-pedido larga">
        <p>Seu carrinho está vazio.</p>
        <p><a class="link-botao" href="{{ route('inicio') }}">Ver o cardápio</a></p>
    </div>
@else
    <form method="post" action="{{ route('carrinho.atualizar') }}" class="meu-pedido larga">
        @csrf
        {{-- Botão invisível: apertar Enter num campo de quantidade = "Atualizar" (e não "Remover"). --}}
        <button type="submit" name="acao" value="atualizar" class="invisivel" tabindex="-1" aria-hidden="true">Atualizar</button>

        <h3>Itens selecionados</h3>
        <div class="resumo-produto">
        @foreach ($c['linhas'] as $l)
            <div class="item-carrinho">
                <div class="item-carrinho-nome">
                    <strong>{{ $l['nome'] }}</strong>
                    <small>{{ centavos_moeda($l['preco']) }} cada</small>
                </div>
                <div class="item-carrinho-acoes">
                    <input type="number" name="qtd[{{ $l['id'] }}]" value="{{ $l['quantidade'] }}" min="0" max="{{ \App\Services\Carrinho::QTD_MAXIMA }}" aria-label="Quantidade de {{ $l['nome'] }}">
                    <span class="subtotal">{{ centavos_moeda($l['subtotal']) }}</span>
                    <button type="submit" name="remover" value="{{ $l['id'] }}" class="botao botao-pequeno botao-perigo">Remover</button>
                </div>
            </div>
        @endforeach

            <div class="item-produto"><span>Subtotal</span><span>{{ centavos_moeda($c['total']) }}</span></div>
            <div class="total-pedido"><strong>Total</strong><strong>{{ centavos_moeda($c['total']) }}</strong></div>
        </div>

        <p class="texto-pequeno">Os valores são conferidos pelo restaurante ao finalizar o pedido.</p>

        <div class="linha-botoes">
            <button type="submit" name="acao" value="atualizar" class="botao botao-pequeno">Atualizar quantidades</button>
            <button type="submit" name="acao" value="limpar" class="botao botao-pequeno botao-perigo">Esvaziar</button>
        </div>
    </form>

    <div class="meu-pedido larga linha-botoes">
        <a class="link-botao" href="{{ route('inicio') }}">Continuar comprando</a>
        <a class="link-botao link-botao-destaque" href="{{ route('pedido.checkout') }}">Finalizar pedido</a>
    </div>
@endif
</main>
@endsection
