<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class GeocodeController extends Controller
{
    public function autocomplete(Request $request): JsonResponse
    {
        $query = (string) $request->input('q', '');

        if (strlen($query) < 3) {
            return response()->json([]);
        }

        $response = Http::timeout(5)->get('https://api.locationiq.com/v1/autocomplete', [
            'key' => config('services.locationiq.key'),
            'q' => $query,
            'countrycodes' => 'br',
            'limit' => 5,
            'dedupe' => 1,
            'format' => 'json',
            'addressdetails' => 1,
        ]);

        if ($response->failed()) {
            return response()->json([]);
        }

        $results = collect($response->json())
            ->map(fn ($item) => [
                'display_name' => $item['display_name'] ?? '',
                'short_name' => $this->buildShortAddress($item['address'] ?? []),
                'lat' => (float) ($item['lat'] ?? 0),
                'lon' => (float) ($item['lon'] ?? 0),
                'address' => $item['address'] ?? [],
            ])
            ->values();

        return response()->json($results);
    }

    public function reverse(Request $request): JsonResponse
    {
        $lat = $request->input('lat');
        $lon = $request->input('lon');

        if (!$lat || !$lon) {
            return response()->json(['error' => 'missing coordinates'], 422);
        }

        $response = Http::timeout(5)->get('https://us1.locationiq.com/v1/reverse', [
            'key' => config('services.locationiq.key'),
            'lat' => $lat,
            'lon' => $lon,
            'format' => 'json',
            'addressdetails' => 1,
        ]);

        if ($response->failed()) {
            return response()->json(['error' => 'geocode failed'], 502);
        }

        $item = $response->json();

        return response()->json([
            'display_name' => $item['display_name'] ?? '',
            'short_name' => $this->buildShortAddress($item['address'] ?? []),
            'lat' => (float) ($item['lat'] ?? $lat),
            'lon' => (float) ($item['lon'] ?? $lon),
            'address' => $item['address'] ?? [],
        ]);
    }

    /**
     * Monta um endereço curto, estilo iFood: "Rua X, 123 - Bairro".
     * Usa só rua + número + bairro, ignorando cidade, estado, CEP e país.
     */
    private function buildShortAddress(array $address): string
    {
        $street = $address['road']
            ?? $address['pedestrian']
            ?? $address['footway']
            ?? $address['residential']
            ?? '';

        $number = $address['house_number'] ?? '';

        $neighborhood = $address['suburb']
            ?? $address['neighbourhood']
            ?? $address['city_district']
            ?? '';

        $streetPart = trim($street . ($number ? ', ' . $number : ''));

        if ($streetPart && $neighborhood) {
            return $streetPart . ' - ' . $neighborhood;
        }

        return $streetPart ?: $neighborhood;
    }
}