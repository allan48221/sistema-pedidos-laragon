<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;


class Order extends Model

{
    use SoftDeletes;

    protected $fillable = [
        'store_id',
        'table_id',
        'table_number',
        'comanda_number',
        'waiter_id',
        'type',
        'status',
        'cancellation_reason',
        'customer_name',
        'customer_whatsapp',
        'address',
        'closed_at',
        'payment_id',
        'address_number',
        'neighborhood',
        'postal_code',
        'complement',
        'payment_method',
        'payment_status',
        'infinitepay_transaction_nsu',
        'infinitepay_invoice_slug',
        'infinitepay_receipt_url',
        'payment_proof',
        'change_for',
        'total',
        'delivery_fee',
        'pickup_time_min',
        'pickup_time_max',
        'delivery_latitude',
        'delivery_longitude',
        'submission_token',
    ];

    protected $casts = [
        'change_for' => 'decimal:2',
        'total' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'closed_at' => 'datetime',
        'delivery_latitude' => 'decimal:7',
        'delivery_longitude' => 'decimal:7',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(DiningTable::class, 'table_id');
    }

    public function waiter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'waiter_id');
    }

    // Quem excluiu o pedido (exclusão em massa da cozinha)
    public function deletedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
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

    public function isPickup(): bool
    {
        return $this->type === 'pickup';
    }

    public function needsPaymentConfirmation(): bool
    {
        if (!$this->isDelivery() && !$this->isPickup()) {
            return false;
        }

        return !in_array($this->payment_status, [
            'confirmado',
            'pagamento_na_entrega',
        ], true);
    }

    public function getPaymentProofUrlAttribute(): ?string
    {
        return $this->payment_proof ? Storage::url($this->payment_proof) : null;
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }
}