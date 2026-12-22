<?php

namespace App\Http\Controllers\Lojista;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DeliveryFeeController extends Controller
{
    public function edit(): View
    {
        $store = auth()->user()->store;

        $zones = $store->deliveryZones()->orderBy('id')->get();

        return view('lojista.delivery-fee.edit', compact('store', 'zones'));
    }

    public function update(Request $request): RedirectResponse
    {
        $store = auth()->user()->store;

        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'address_street' => ['required', 'string', 'max:120'],
            'address_number' => ['required', 'string', 'max:20'],
            'address_district' => ['required', 'string', 'max:60'],
            'address_city' => ['required', 'string', 'max:60'],

            'zones' => ['required', 'array', 'min:1'],
            'zones.*.color' => ['required', 'string', 'max:20'],
            'zones.*.type' => ['required', 'in:circle,polygon'],
            'zones.*.fee' => ['required', 'numeric', 'min:0'],
            'zones.*.free_shipping' => ['nullable', 'boolean'],
            'zones.*.estimated_time_min' => ['nullable', 'integer', 'min:1', 'max:999'],
            'zones.*.estimated_time_max' => ['nullable', 'integer', 'min:1', 'max:999', 'gte:zones.*.estimated_time_min'],

            // obrigatórios só quando a zona é círculo
            'zones.*.radius_meters' => ['required_if:zones.*.type,circle', 'nullable', 'integer', 'min:1'],
            'zones.*.center_lat' => ['required_if:zones.*.type,circle', 'nullable', 'numeric', 'between:-90,90'],
            'zones.*.center_lng' => ['required_if:zones.*.type,circle', 'nullable', 'numeric', 'between:-180,180'],

            // obrigatório só quando a zona é polígono
            'zones.*.points' => ['required_if:zones.*.type,polygon', 'nullable', 'string'],
        ]);

                $pickupAddress = "{$validated['address_street']}, {$validated['address_number']} - {$validated['address_district']}, {$validated['address_city']}";        
        DB::transaction(function () use ($store, $validated, $pickupAddress) {
            $store->update([
                'latitude' => $validated['latitude'],
                'longitude' => $validated['longitude'],
                'address_street' => $validated['address_street'],
                'address_number' => $validated['address_number'],
                'address_district' => $validated['address_district'],
                'address_city' => $validated['address_city'],
                'pickup_address' => $pickupAddress,
            ]);

            $store->deliveryZones()->delete();

            foreach ($validated['zones'] as $zone) {
                $isPolygon = $zone['type'] === 'polygon';
                $isFree = $zone['free_shipping'] ?? false;

                if ($isPolygon) {
                    $points = json_decode($zone['points'] ?? '[]', true) ?: [];

                    // exige pelo menos 3 pontos pra formar uma área válida
                    if (count($points) < 3) {
                        continue;
                    }
                }

                $store->deliveryZones()->create([
                    'color' => $zone['color'],
                    'type' => $zone['type'],
                    'radius_meters' => $isPolygon ? null : $zone['radius_meters'],
                    'center_latitude' => $isPolygon ? null : $zone['center_lat'],
                    'center_longitude' => $isPolygon ? null : $zone['center_lng'],
                    // IMPORTANTE: manda o array já decodificado ($points), não a string bruta
                    // ($zone['points']). O cast 'array' do model faz json_encode sozinho —
                    // se mandarmos a string, ele encoda de novo e duplica o JSON.
                    'points' => $isPolygon ? $points : null,
                    'fee' => $isFree ? 0 : $zone['fee'],
                    'free_shipping' => $isFree,
                    'estimated_time_min' => $zone['estimated_time_min'] ?? null,
                    'estimated_time_max' => $zone['estimated_time_max'] ?? null,
                ]);
            }
        });

        return back()->with('success', 'Localização e zonas de entrega atualizadas com sucesso!');
    }
}