@extends('layouts.loja')

@section('titulo', $categoria->nome.' - Bella Vitta')
@section('classe_body', $classeBody)

@section('conteudo')
<h1 class="titulo-entradas">{{ $categoria->nome }}</h1>

@if ($produtos->isEmpty())
    <p class="texto-centro">Nenhum produto disponível nesta categoria no momento.</p>
@else
<div class="{{ $classeLista }}">
    @foreach ($produtos as $produto)
    <div class="produto">
        @if ($img = imagem_produto($produto->nome))
            <img src="{{ $img }}" alt="{{ $produto->nome }}">
        @endif
        <h3>{{ $produto->nome }}</h3>
        <small class="produto-categoria">{{ $categoria->nome }}</small>
        <p>{{ $produto->descricao }}</p>
        <strong>{{ moeda($produto->preco) }}</strong>
        <p class="produto-disponivel">Disponível</p>
        <form method="post" action="{{ route('carrinho.adicionar') }}" class="form-adicionar">
            @csrf
            <input type="hidden" name="produto_id" value="{{ $produto->id }}">
            <input type="number" name="quantidade" value="1" min="1" max="{{ \App\Services\Carrinho::QTD_MAXIMA }}" aria-label="Quantidade">
            <button type="submit" class="botao botao-pequeno">Adicionar ao carrinho</button>
        </form>
    </div>
    @endforeach
</div>
@endif
@endsection
