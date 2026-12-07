<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    protected $table = 'pedidos';

    public const PENDENTE = 'pendente';
    public const CONFIRMADO = 'confirmado';
    public const EM_PREPARO = 'em_preparo';
    public const SAIU_PARA_ENTREGA = 'saiu_para_entrega';
    public const ENTREGUE = 'entregue';
    public const CANCELADO = 'cancelado';

    public const STATUS = [
        self::PENDENTE, self::CONFIRMADO, self::EM_PREPARO,
        self::SAIU_PARA_ENTREGA, self::ENTREGUE, self::CANCELADO,
    ];

    /** Para onde cada status pode ir. entregue e cancelado são finais. */
    public const TRANSICOES = [
        self::PENDENTE => [self::CONFIRMADO, self::CANCELADO],
        self::CONFIRMADO => [self::EM_PREPARO, self::CANCELADO],
        self::EM_PREPARO => [self::SAIU_PARA_ENTREGA, self::CANCELADO],
        self::SAIU_PARA_ENTREGA => [self::ENTREGUE, self::CANCELADO],
        self::ENTREGUE => [],
        self::CANCELADO => [],
    ];

    /** Nada aqui é preenchível em massa: o controller define cada campo. */
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'entregador_id' => 'integer',
            'total' => 'decimal:2',
            'valor_pago' => 'decimal:2',
            'troco' => 'decimal:2',
            'pagamento_confirmado' => 'boolean',
            'pagamento_confirmado_em' => 'datetime',
        ];
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function entregador(): BelongsTo
    {
        return $this->belongsTo(Entregador::class);
    }

    public function itens(): HasMany
    {
        return $this->hasMany(PedidoItem::class);
    }

    public function podeIrPara(string $novo): bool
    {
        return in_array($novo, self::TRANSICOES[$this->status] ?? [], true);
    }
}
