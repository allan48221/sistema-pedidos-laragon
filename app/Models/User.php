<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'store_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    // Helpers de papel (role)
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isLojista(): bool
    {
        return $this->role === 'lojista';
    }

    public function isCozinha(): bool
    {
        return $this->role === 'cozinha';
    }

        public function isEntregador(): bool
    {
        return $this->role === 'entregador';
    }

    public function isAtendente(): bool
    {
        return $this->role === 'atendente';
    }

    public function isCaixa(): bool
{
    return $this->role === 'caixa';
}

public function roleLabel(): string
{
    return match ($this->role) {
        'admin' => 'Admin',
        'lojista' => 'Lojista',
        'cozinha' => 'Cozinha',
        'entregador' => 'Entregador',
        'atendente' => 'Atendente',
        'caixa' => 'Caixa',
        default => (string) $this->role,
    };
}
}  