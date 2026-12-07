@extends('layouts.admin')

@section('titulo', 'Pedidos')

@section('conteudo')
<main class="conteudo-pagina">
    <h1>Pedidos</h1>

    <form method="get" action="{{ route('admin.pedidos.index') }}" class="filtro-pedidos">
        <label for="status">Filtrar por status:</label>
        <select id="status" name="status">
            <option value="">Todos</option>
            @foreach (\App\Models\Pedido::STATUS as $s)
                <option value="{{ $s }}" @selected($filtro === $s)>{{ status_rotulo($s) }}</option>
            @endforeach
        </select>
        <button type="submit" class="botao botao-pequeno">Filtrar</button>
    </form>

    <div class="tabela-rolavel">
    <table class="tabela">
        <thead><tr><th>Nº</th><th>Data</th><th>Cliente</th><th>Total</th><th>Status</th><th>Pagamento</th><th></th></tr></thead>
        <tbody>
        @forelse ($pedidos as $p)
            <tr>
                <td>#{{ $p->id }}</td>
                <td>{{ data_br($p->created_at) }}</td>
                <td>{{ $p->cliente?->name ?? '-' }}</td>
                <td>{{ moeda($p->total) }}</td>
                <td><span class="tag tag-status">{{ status_rotulo($p->status) }}</span></td>
                <td>{{ $p->pagamento_confirmado ? 'Confirmado' : 'Pendente' }}</td>
                <td><a class="link-botao" href="{{ route('admin.pedidos.show', $p) }}">Detalhes</a></td>
            </tr>
        @empty
            <tr><td colspan="7">Nenhum pedido encontrado.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</main>
@endsection
