<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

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
        'delivery_fee',
        'service_mode',
        'minimum_order_value',
        'auto_print_all_orders',
        'latitude',
        'longitude',
        'pix_key',
        'auto_accept_local',
        'auto_accept_delivery',
        'auto_accept_pickup',
        'accept_cash_on_delivery',
        'require_pix_proof',
        'auto_accept_pix',
        'auto_ready_enabled',
        'auto_ready_minutes_local',
        'auto_ready_minutes_delivery',
        'payment_gateway',
        'infinitepay_handle',
        'auto_assign_delivery_enabled',
        'last_assigned_delivery_user_id',
        'stalled_alert_minutes',
        'dine_in_estimated_time_min',
        'dine_in_estimated_time_max',
        'pickup_time_min',
        'pickup_time_max',
        'cover',
        'bg_type',
        'bg_color_1',
        'bg_color_2',
        'bg_direction',
        'pickup_address',
        'address_street',
        'address_number',
        'address_district',
        'address_city',
    ];


 protected $casts = [
        'active' => 'boolean',
        'temporarily_closed' => 'boolean',
        'operating_hours' => 'array',
        'delivery_fee' => 'decimal:2',
        'minimum_order_value' => 'decimal:2',
        'auto_print_all_orders' => 'boolean',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'auto_accept_local' => 'boolean',
        'require_pix_proof' => 'boolean',
        'auto_accept_delivery' => 'boolean',
        'auto_accept_pickup' => 'boolean',
        'accept_cash_on_delivery' => 'boolean',
        'auto_accept_pix' => 'boolean',
        'auto_ready_enabled' => 'boolean',
        'auto_assign_delivery_enabled' => 'boolean',
        'pickup_time_min' => 'integer',
        'pickup_time_max' => 'integer',
    ];
        protected static function booted(): void
    {
        static::deleting(function (Store $store) {
            // solta a referência ao último entregador antes de apagar os usuários
            $store->updateQuietly(['last_assigned_delivery_user_id' => null]);

            $store->users()->delete();
        });
    }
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

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function deliveryZones(): HasMany
    {
        return $this->hasMany(DeliveryZone::class);
    }

    public function lastAssignedDeliveryUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'last_assigned_delivery_user_id');
    }

    public function getCoverUrlAttribute(): ?string
{
    return $this->cover ? Storage::url($this->cover) : null;
}

public function getBackgroundCssAttribute(): string
{
    $c1  = $this->bg_color_1 ?: '#4f46e5';
    $c2  = $this->bg_color_2 ?: '#7c3aed';
    $dir = $this->bg_direction ?: '135deg';

    return $this->bg_type === 'solid'
        ? "background: {$c1};"
        : "background: linear-gradient({$dir}, {$c1}, {$c2});";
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

       /**
     * Retorna a zona de entrega (círculo ou polígono) em que o ponto informado cai,
     * ou null se o ponto estiver fora de todas as zonas cadastradas.
     * Entre zonas círculo que se sobrepõem, a de menor raio (mais específica) vence.
     * Círculos têm prioridade sobre polígonos quando ambos batem no mesmo ponto.
     */
    public function deliveryZoneForPoint(float $lat, float $lng): ?DeliveryZone
    {
        $zones = $this->deliveryZones()->get();

        $matchingCircle = $zones
            ->filter(function (DeliveryZone $zone) use ($lat, $lng) {
                if ($zone->type !== 'circle' || is_null($zone->center_latitude) || is_null($zone->center_longitude)) {
                    return false;
                }

                $distanceMeters = self::haversineDistance(
                    (float) $zone->center_latitude,
                    (float) $zone->center_longitude,
                    $lat,
                    $lng
                );

                return $zone->radius_meters >= $distanceMeters;
            })
            ->sortBy('radius_meters')
            ->first();

        if ($matchingCircle) {
            return $matchingCircle;
        }

        return $zones
            ->first(function (DeliveryZone $zone) use ($lat, $lng) {
                if ($zone->type !== 'polygon' || empty($zone->points) || count($zone->points) < 3) {
                    return false;
                }

                return self::pointInPolygon($lat, $lng, $zone->points);
            });
    }

    /**
     * Algoritmo "ray casting": verifica se um ponto (lat, lng) está dentro
     * de um polígono definido por uma lista de pontos [[lat, lng], ...].
     */
    public static function pointInPolygon(float $lat, float $lng, array $polygon): bool
    {
        $inside = false;
        $count = count($polygon);

        for ($i = 0, $j = $count - 1; $i < $count; $j = $i++) {
            [$latI, $lngI] = $polygon[$i];
            [$latJ, $lngJ] = $polygon[$j];

            $intersects = (($latI > $lat) !== ($latJ > $lat))
                && ($lng < ($lngJ - $lngI) * ($lat - $latI) / ($latJ - $latI) + $lngI);

            if ($intersects) {
                $inside = !$inside;
            }
        }

        return $inside;
    }

    public function diasAvisoPagamento(): ?int
{
    if (!$this->payment_warning_started_at) {
        return null;
    }

    $inicio = \Illuminate\Support\Carbon::parse($this->payment_warning_started_at)->startOfDay();
    $dias = 5 - (int) $inicio->diffInDays(now()->startOfDay());

    return $dias > 0 ? $dias : null;
}

    /**
     * Distância em metros entre dois pontos (fórmula de Haversine).
     */
    public static function haversineDistance(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371000; // metros

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
    public function cashRegisters(): HasMany
{
    return $this->hasMany(CashRegister::class);
}

public function currentCashRegister(): ?CashRegister
{
    return $this->cashRegisters()->whereNull('closed_at')->latest('opened_at')->first();
}
}