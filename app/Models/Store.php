<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Store extends Model
{
    protected $fillable = [
    'name',
    'slug',
    'plan',
    'active',
    'phone',
    'logo',
    'operating_hours',
    'temporarily_closed',
];

protected $casts = [
    'active' => 'boolean',
    'temporarily_closed' => 'boolean',
    'operating_hours' => 'array',
];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function tables(): HasMany
    {
        return $this->hasMany(DiningTable::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // Helpers para verificar o plano
    public function hasDelivery(): bool
    {
        return in_array($this->plan, ['delivery', 'completo']);
    }

    public function hasQrCode(): bool
    {
        return in_array($this->plan, ['qrcode', 'completo']);
    }
    public function isOpenNow(): bool
{
    if ($this->temporarily_closed) {
        return false;
    }

    if (empty($this->operating_hours)) {
        return true; // se não configurou horário, considera sempre aberta
    }

    $days = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'];
    $today = $days[now()->dayOfWeek];

    $todayHours = $this->operating_hours[$today] ?? null;

    if (!$todayHours || ($todayHours['closed'] ?? false)) {
        return false;
    }

    $now = now()->format('H:i');
    $open = $todayHours['open'] ?? '00:00';
    $close = $todayHours['close'] ?? '23:59';

    // Suporta horário que passa da meia-noite (ex: 18:00 às 02:00)
    if ($close < $open) {
        return $now >= $open || $now <= $close;
    }

    return $now >= $open && $now <= $close;
}
}