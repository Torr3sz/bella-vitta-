{{-- Itens + total do pedido (classes originais .resumo-produto/.item-produto/.total-pedido). --}}
<div class="resumo-produto">
    @foreach ($pedido->itens as $item)
        <div class="item-produto">
            <span>{{ $item->quantidade }}x {{ $item->produto_nome }}</span>
            <span>{{ moeda($item->subtotal) }}</span>
        </div>
    @endforeach
    <div class="total-pedido"><strong>Total</strong><strong>{{ moeda($pedido->total) }}</strong></div>
</div>
