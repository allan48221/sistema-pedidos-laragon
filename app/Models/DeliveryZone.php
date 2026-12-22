<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryZone extends Model
{
        protected $fillable = [
        'store_id',
        'color',
        'type',
        'radius_meters',
        'center_latitude',
        'center_longitude',
        'points',
        'fee',
        'free_shipping',
        'estimated_time_min',
        'estimated_time_max',
    ];

    protected $casts = [
        'radius_meters' => 'integer',
        'center_latitude' => 'decimal:7',
        'center_longitude' => 'decimal:7',
        'points' => 'array',
        'fee' => 'decimal:2',
        'free_shipping' => 'boolean',
        'estimated_time_min' => 'integer',
        'estimated_time_max' => 'integer',
    ];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }
}