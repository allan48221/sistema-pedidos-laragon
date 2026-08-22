<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'store_id',
        'table_id',
        'type',
        'status',
        'cancellation_reason',
        'customer_name',
        'customer_whatsapp',
        'address',
        'address_number',
        'neighborhood',
        'complement',
        'payment_method',
        'payment_status',
        'change_for',
        'total',
    ];

    protected $casts = [
        'change_for' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(DiningTable::class, 'table_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function delivery(): HasOne
    {
        return $this->hasOne(Delivery::class);
    }

    // Helpers de status
    public function isDelivery(): bool
    {
        return $this->type === 'delivery';
    }

    public function isLocal(): bool
    {
        return $this->type === 'local';
    }

// Helper: pedido delivery que ainda não teve o pagamento tratado
public function needsPaymentConfirmation(): bool
{
    return $this->isDelivery() && is_null($this->payment_status);
}
}