<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const TIPO_CLIENTE = 'cliente';
    public const TIPO_ADMIN = 'admin';

    /** "tipo" fica fora do fillable: o cadastro público nunca consegue criar admin. */
    protected $fillable = ['name', 'email', 'password', 'telefone'];

    protected $hidden = ['password', 'remember_token', 'email_verified_at'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function enderecos(): HasMany
    {
        return $this->hasMany(Endereco::class);
    }

    public function pedidos(): HasMany
    {
        return $this->hasMany(Pedido::class);
    }

    public function isAdmin(): bool
    {
        return $this->tipo === self::TIPO_ADMIN;
    }
}
