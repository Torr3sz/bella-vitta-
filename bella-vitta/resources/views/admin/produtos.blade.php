@extends('layouts.admin')

@section('titulo', 'Produtos')

@section('conteudo')
@php
    $vCat = (string) old('categoria_id', $editando?->categoria_id);
    $vPreco = old('preco', $editando ? number_format((float) $editando->preco, 2, ',', '') : '');
    $vDisp = old('_enviado') ? (bool) old('disponivel') : ($editando ? $editando->disponivel : true);
@endphp
<main class="conteudo-pagina">
    <h1>Produtos</h1>

    <form method="post" action="{{ $editando ? route('admin.produtos.update', $editando) : route('admin.produtos.store') }}" class="caixa" novalidate>
        @csrf
        @if ($editando) @method('PUT') @endif
        <input type="hidden" name="_enviado" value="1">
        <h3>{{ $editando ? 'Editar produto' : 'Novo produto' }}</h3>

        <label for="categoria_id">Categoria:</label>
        <select id="categoria_id" name="categoria_id" required>
            <option value="">Selecione...</option>
            @foreach ($categorias as $c)
                <option value="{{ $c->id }}" @selected($vCat === (string) $c->id)>{{ $c->nome }}</option>
            @endforeach
        </select>

        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" maxlength="120" value="{{ old('nome', $editando?->nome) }}" required>

        <label for="descricao">Descrição:</label>
        <textarea id="descricao" name="descricao" rows="3" maxlength="500">{{ old('descricao', $editando?->descricao) }}</textarea>

        <label for="preco">Preço (R$):</label>
        <input type="text" id="preco" name="preco" inputmode="decimal" value="{{ $vPreco }}" placeholder="Ex.: 39,90" required>

        <label class="check"><input type="checkbox" name="disponivel" value="1" @checked($vDisp)> Disponível para os clientes</label>

        <div class="linha-botoes">
            <button type="submit" class="botao botao-pequeno">{{ $editando ? 'Salvar' : 'Cadastrar' }}</button>
            @if ($editando)<a class="link-botao" href="{{ route('admin.produtos.index') }}">Cancelar</a>@endif
        </div>
        <p class="texto-pequeno">Foto (opcional): coloque um arquivo em <code>public/imagen/</code> com o nome do produto em minúsculas e com hífens (ex.: <code>pudim-de-leite.jpg</code>).</p>
    </form>

    <div class="tabela-rolavel">
    <table class="tabela">
        <thead><tr><th>ID</th><th>Produto</th><th>Categoria</th><th>Preço</th><th>Situação</th><th>Ações</th></tr></thead>
        <tbody>
        @forelse ($produtos as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td><strong>{{ $p->nome }}</strong><br><small>{{ $p->descricao }}</small></td>
                <td>{{ $p->categoria?->nome ?? '-' }}</td>
                <td>{{ moeda($p->preco) }}</td>
                <td><span class="tag {{ $p->disponivel ? 'tag-ok' : 'tag-off' }}">{{ $p->disponivel ? 'Disponível' : 'Indisponível' }}</span></td>
                <td class="acoes">
                    <a class="link-botao" href="{{ route('admin.produtos.edit', $p) }}">Editar</a>
                    <form method="post" action="{{ route('admin.produtos.disponibilidade', $p) }}" class="form-inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="disponivel" value="{{ $p->disponivel ? '0' : '1' }}">
                        <button type="submit" class="botao botao-pequeno">{{ $p->disponivel ? 'Tornar indisponível' : 'Tornar disponível' }}</button>
                    </form>
                    <form method="post" action="{{ route('admin.produtos.destroy', $p) }}" class="form-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="botao botao-pequeno botao-perigo">Excluir</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Nenhum produto cadastrado.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</main>
@endsection
