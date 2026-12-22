<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    public const METHODS = [
        'dinheiro' => 'Dinheiro',
        'pix'      => 'Pix',
        'debito'   => 'Débito',
        'credito'  => 'Crédito',
    ];

    public static function label(string $method): string
    {
        return self::METHODS[$method] ?? ($method === 'cartao' ? 'Cartão' : ucfirst($method));
    }

    protected $fillable = [
        'store_id', 'cash_register_id', 'table_id', 'comanda_number', 'user_id', 'method', 'amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function cashRegister(): BelongsTo
    {
        return $this->belongsTo(CashRegister::class);
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(DiningTable::class, 'table_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}