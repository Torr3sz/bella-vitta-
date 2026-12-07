@extends('layouts.admin')

@section('titulo', 'Clientes')

@section('conteudo')
<main class="conteudo-pagina">
    <h1>Clientes</h1>

@if ($cliente)
    <div class="caixa caixa-larga">
        <h3>{{ $cliente->name }}</h3>
        <p>E-mail: {{ $cliente->email }}</p>
        <p>Telefone: {{ $cliente->telefone ?? '-' }}</p>
        <p>Cadastrado em: {{ data_br($cliente->created_at) }}</p>
        <h3>Endereços</h3>
        @forelse ($cliente->enderecos as $en)
            <p><strong>{{ $en->apelido ?: 'Endereço' }}:</strong> {{ endereco_texto($en) }}</p>
        @empty
            <p>Nenhum endereço cadastrado.</p>
        @endforelse
        <h3>Pedidos</h3>
        @forelse ($cliente->pedidos as $p)
            <p><a href="{{ route('admin.pedidos.show', $p) }}">#{{ $p->id }}</a> — {{ data_br($p->created_at) }} — {{ moeda($p->total) }} — {{ status_rotulo($p->status) }}</p>
        @empty
            <p>Nenhum pedido.</p>
        @endforelse
    </div>
    <p class="texto-centro"><a href="{{ route('admin.clientes.index') }}">&larr; Voltar à lista</a></p>
@else
    <div class="tabela-rolavel">
    <table class="tabela">
        <thead><tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Pedidos</th><th>Cadastro</th><th></th></tr></thead>
        <tbody>
        @forelse ($clientes as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td>{{ $c->name }}</td>
                <td>{{ $c->email }}</td>
                <td>{{ $c->telefone ?? '-' }}</td>
                <td>{{ $c->pedidos_count }}</td>
                <td>{{ data_br($c->created_at, false) }}</td>
                <td><a class="link-botao" href="{{ route('admin.clientes.show', $c) }}">Detalhes</a></td>
            </tr>
        @empty
            <tr><td colspan="7">Nenhum cliente cadastrado.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
@endif
</main>
@endsection
