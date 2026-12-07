@extends('layouts.loja')

@section('titulo', 'Meus endereços - Bella Vitta')

@section('conteudo')
<main class="realizar-pedido">
    <h1>Meus endereços</h1>

    @if ($enderecos->isEmpty())
        <div class="meu-pedido larga"><p>Você ainda não cadastrou nenhum endereço.</p></div>
    @endif

    @foreach ($enderecos as $en)
        <div class="meu-pedido larga cartao-endereco">
            <h3>{{ $en->apelido ?: 'Endereço' }}</h3>
            <p>{{ endereco_texto($en) }}</p>
            @if ($en->referencia)<p>Referência: {{ $en->referencia }}</p>@endif
            <div class="linha-botoes">
                <a class="link-botao" href="{{ route('enderecos.edit', ['endereco' => $en] + ($voltar ? ['voltar' => 'pedido'] : [])) }}">Editar</a>
                <form method="post" action="{{ route('enderecos.destroy', $en) }}" class="form-inline">
                    @csrf
                    @method('DELETE')
                    @if ($voltar)<input type="hidden" name="voltar" value="pedido">@endif
                    <button type="submit" class="botao botao-pequeno botao-perigo">Excluir</button>
                </form>
            </div>
        </div>
    @endforeach

    <form method="post" action="{{ $editando ? route('enderecos.update', $editando) : route('enderecos.store') }}" class="caixa-endereco" novalidate>
        @csrf
        @if ($editando) @method('PUT') @endif
        @if ($voltar)<input type="hidden" name="voltar" value="pedido">@endif

        <h3>{{ $editando ? 'Editar endereço' : 'Novo endereço' }}</h3>
        @include('partials.endereco-campos', ['valores' => $editando, 'prefixo' => ''])
        <div class="linha-botoes">
            <button type="submit" class="botao">{{ $editando ? 'Salvar alterações' : 'Cadastrar endereço' }}</button>
            @if ($editando)<a class="link-botao" href="{{ route('enderecos.index', $voltar ? ['voltar' => 'pedido'] : []) }}">Cancelar</a>@endif
        </div>
    </form>

@if ($voltar)
    <p class="texto-centro"><a href="{{ route('pedido.checkout') }}">&larr; Voltar à finalização do pedido</a></p>
@endif
</main>
@endsection
