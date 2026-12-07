@extends('layouts.admin')

@section('titulo', 'Pedido #'.$pedido->id)

@section('conteudo')
@php
    $st = $pedido->status;
    $pago = $pedido->pagamento_confirmado;
    $temEntregador = (bool) $pedido->entregador_id;
    $proximos = \App\Models\Pedido::TRANSICOES[$st] ?? [];
@endphp
<main class="conteudo-pagina">
    <h1>Pedidos</h1>

    <div class="caixa caixa-larga">
        <h3>Pedido #{{ $pedido->id }} <span class="tag tag-status">{{ status_rotulo($st) }}</span></h3>
        <p>Feito em: {{ data_br($pedido->created_at) }}</p>
        <p>Cliente: <strong>{{ $pedido->cliente?->name ?? '-' }}</strong>
           ({{ $pedido->cliente?->email }} / {{ $pedido->cliente?->telefone ?? '-' }})</p>
        <p>Entrega em: {{ endereco_texto($pedido, 'entrega_') }}</p>
        @if ($pedido->observacao)<p>Observação: {{ $pedido->observacao }}</p>@endif

        @include('partials.pedido-itens')
        @include('partials.pedido-pagamento')
        @if ($pago)<p>Pagamento confirmado em: {{ data_br($pedido->pagamento_confirmado_em) }}</p>@endif
        <p>Entregador: <strong>{{ $pedido->entregador?->nome ?? 'não atribuído' }}</strong></p>
    </div>

    <div class="caixa caixa-larga">
        <h3>Ações</h3>

        @if (! $proximos)
            <p>Este pedido está em um estado final ({{ status_rotulo($st) }}) e não pode mais mudar.</p>
        @else
            <div class="linha-botoes">
            @foreach ($proximos as $prox)
                @continue($prox === 'cancelado' && $pago) {{-- com pagamento confirmado não cancela --}}
                @php $bloqueado = ($prox === 'saiu_para_entrega' && ! $temEntregador); @endphp
                <form method="post" action="{{ route('admin.pedidos.status', $pedido) }}" class="form-inline">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $prox }}">
                    <button type="submit" class="botao botao-pequeno {{ $prox === 'cancelado' ? 'botao-perigo' : '' }}" @if ($bloqueado) disabled title="Atribua um entregador primeiro" @endif>
                        {{ $prox === 'confirmado' ? 'Confirmar pedido' : ($prox === 'cancelado' ? 'Cancelar pedido' : 'Marcar como: '.status_rotulo($prox)) }}
                    </button>
                </form>
            @endforeach
            </div>
            @if (in_array('saiu_para_entrega', $proximos, true) && ! $temEntregador)
                <p class="texto-pequeno">Para enviar para entrega, atribua um entregador abaixo.</p>
            @endif
        @endif

        @if (in_array($st, ['confirmado', 'em_preparo', 'saiu_para_entrega'], true))
            <form method="post" action="{{ route('admin.pedidos.entregador', $pedido) }}">
                @csrf
                @method('PATCH')
                <label for="entregador_id">Atribuir entregador:</label>
                <select id="entregador_id" name="entregador_id">
                    <option value="">Selecione...</option>
                    @foreach ($entregadoresAtivos as $en)
                        <option value="{{ $en->id }}" @selected($pedido->entregador_id === $en->id)>{{ $en->nome }}</option>
                    @endforeach
                </select>
                <div class="linha-botoes"><button type="submit" class="botao botao-pequeno">Atribuir</button></div>
            </form>
        @elseif ($st === 'pendente')
            <p class="texto-pequeno">Confirme o pedido para poder atribuir um entregador.</p>
        @endif

        @if (! $pago && in_array($st, ['saiu_para_entrega', 'entregue'], true))
            <form method="post" action="{{ route('admin.pedidos.pagamento', $pedido) }}">
                @csrf
                @method('PATCH')
                <div class="linha-botoes"><button type="submit" class="botao botao-pequeno">Confirmar recebimento do dinheiro</button></div>
            </form>
        @elseif (! $pago && $st !== 'cancelado')
            <p class="texto-pequeno">O pagamento só pode ser confirmado quando o pedido saiu para entrega ou foi entregue.</p>
        @endif
    </div>
    <p class="texto-centro"><a href="{{ route('admin.pedidos.index') }}">&larr; Voltar à lista</a></p>
</main>
@endsection
