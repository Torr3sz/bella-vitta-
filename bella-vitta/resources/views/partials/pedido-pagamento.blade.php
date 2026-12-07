<p>Pagamento em dinheiro na entrega.</p>
<p>Valor a entregar: <strong>{{ moeda($pedido->valor_pago) }}</strong></p>
<p>Troco: <strong>{{ moeda($pedido->troco) }}</strong></p>
<p>Pagamento confirmado: <strong>{{ $pedido->pagamento_confirmado ? 'Sim' : 'Não' }}</strong></p>
