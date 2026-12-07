@extends('layouts.admin')

@section('titulo', 'Categorias')

@section('conteudo')
<main class="conteudo-pagina">
    <h1>Categorias</h1>

    <form method="post" action="{{ $editando ? route('admin.categorias.update', $editando) : route('admin.categorias.store') }}" class="caixa" novalidate>
        @csrf
        @if ($editando) @method('PUT') @endif
        <h3>{{ $editando ? 'Editar categoria' : 'Nova categoria' }}</h3>
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" maxlength="100" value="{{ old('nome', $editando?->nome) }}" required>
        <label for="descricao">Descrição (aparece na página inicial):</label>
        <input type="text" id="descricao" name="descricao" maxlength="255" value="{{ old('descricao', $editando?->descricao) }}">
        <div class="linha-botoes">
            <button type="submit" class="botao botao-pequeno">{{ $editando ? 'Salvar' : 'Cadastrar' }}</button>
            @if ($editando)<a class="link-botao" href="{{ route('admin.categorias.index') }}">Cancelar</a>@endif
        </div>
    </form>

    <div class="tabela-rolavel">
    <table class="tabela">
        <thead><tr><th>ID</th><th>Nome</th><th>Descrição</th><th>Produtos</th><th>Ações</th></tr></thead>
        <tbody>
        @forelse ($categorias as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td>{{ $c->nome }}</td>
                <td>{{ $c->descricao }}</td>
                <td>{{ $c->produtos_count }}</td>
                <td class="acoes">
                    <a class="link-botao" href="{{ route('admin.categorias.edit', $c) }}">Editar</a>
                    <form method="post" action="{{ route('admin.categorias.destroy', $c) }}" class="form-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="botao botao-pequeno botao-perigo">Excluir</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Nenhuma categoria cadastrada.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    <p class="texto-pequeno texto-centro">Uma categoria só pode ser excluída se não tiver produtos.</p>
</main>
@endsection
