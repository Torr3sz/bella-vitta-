@extends('layouts.admin')

@section('titulo', 'Entregadores')

@section('conteudo')
@php
    $vAtivo = old('_enviado') ? (bool) old('ativo') : ($editando ? $editando->ativo : true);
@endphp
<main class="conteudo-pagina">
    <h1>Entregadores</h1>

    <form method="post" action="{{ $editando ? route('admin.entregadores.update', $editando) : route('admin.entregadores.store') }}" class="caixa" novalidate>
        @csrf
        @if ($editando) @method('PUT') @endif
        <input type="hidden" name="_enviado" value="1">
        <h3>{{ $editando ? 'Editar entregador' : 'Novo entregador' }}</h3>

        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" maxlength="100" value="{{ old('nome', $editando?->nome) }}" required>

        <label for="telefone">Telefone:</label>
        <input type="text" id="telefone" name="telefone" maxlength="20" value="{{ old('telefone', $editando?->telefone) }}" required>

        <label class="check"><input type="checkbox" name="ativo" value="1" @checked($vAtivo)> Ativo</label>

        <div class="linha-botoes">
            <button type="submit" class="botao botao-pequeno">{{ $editando ? 'Salvar' : 'Cadastrar' }}</button>
            @if ($editando)<a class="link-botao" href="{{ route('admin.entregadores.index') }}">Cancelar</a>@endif
        </div>
    </form>

    <div class="tabela-rolavel">
    <table class="tabela">
        <thead><tr><th>ID</th><th>Nome</th><th>Telefone</th><th>Entregas</th><th>Situação</th><th>Ações</th></tr></thead>
        <tbody>
        @forelse ($entregadores as $en)
            <tr>
                <td>{{ $en->id }}</td>
                <td>{{ $en->nome }}</td>
                <td>{{ $en->telefone }}</td>
                <td>{{ $en->pedidos_count }}</td>
                <td><span class="tag {{ $en->ativo ? 'tag-ok' : 'tag-off' }}">{{ $en->ativo ? 'Ativo' : 'Inativo' }}</span></td>
                <td class="acoes">
                    <a class="link-botao" href="{{ route('admin.entregadores.edit', $en) }}">Editar</a>
                    <form method="post" action="{{ route('admin.entregadores.ativo', $en) }}" class="form-inline">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="ativo" value="{{ $en->ativo ? '0' : '1' }}">
                        <button type="submit" class="botao botao-pequeno">{{ $en->ativo ? 'Desativar' : 'Ativar' }}</button>
                    </form>
                    <form method="post" action="{{ route('admin.entregadores.destroy', $en) }}" class="form-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="botao botao-pequeno botao-perigo">Excluir</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6">Nenhum entregador cadastrado.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    <p class="texto-pequeno texto-centro">Entregadores com histórico de entregas não podem ser excluídos: desative-os.</p>
</main>
@endsection
