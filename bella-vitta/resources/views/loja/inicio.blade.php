@extends('layouts.loja')

@section('titulo', 'Bem-vindo ao Bellavitta!')

@section('conteudo')
<section class="categorias">
<h2>Explore nosso cardápio</h2>
<p class="subtitulo">
Descubra os sabores especiais do Bellavita.</p>

<div class="grupo-categorias">
@forelse ($categorias as $categoria)
    <div class="categoria">
        <h3>{{ $categoria->nome }}</h3>
        <p>{{ $categoria->descricao }}</p>
        <a href="{{ route('cardapio', $categoria) }}">Explorar</a>
    </div>
@empty
    <p class="texto-centro">O cardápio ainda não tem produtos disponíveis.</p>
@endforelse
</div>
</section>
@endsection
