<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produto extends Model
{
    protected $table = 'produtos';

    protected $fillable = ['categoria_id', 'nome', 'descricao', 'preco', 'disponivel'];

    protected function casts(): array
    {
        return [
            'categoria_id' => 'integer',
            'preco' => 'decimal:2',
            'disponivel' => 'boolean',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }
}
