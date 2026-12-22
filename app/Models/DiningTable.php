<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DiningTable extends Model
{
    protected $table = 'tables';

    protected $fillable = [
        'store_id',
        'name',
        'code',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'table_id');
    }
     public function openOrders(): HasMany
{
    return $this->orders()
        ->where('type', 'local')
        ->whereNull('closed_at')
        ->where('status', '!=', 'cancelado');
}
}