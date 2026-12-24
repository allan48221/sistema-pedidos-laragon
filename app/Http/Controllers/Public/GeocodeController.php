<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class GeocodeController extends Controller
{
    public function autocomplete(Request $request): JsonResponse
{
    $query = mb_strtolower(trim((string) $request->input('q', '')));

    // separa o número digitado no fim: "travessa josé pio 1088"
    $numero = '';
    if (preg_match('/^(\S+\s+.*?\D)[\s,]+(\d{1,5})$/u', $query, $m)) {
        $query = trim($m[1], ' ,');
        $numero = $m[2];
    }

    if (mb_strlen($query) < 3) {
        return response()->json([]);
    }

    $params = [
        'key' => config('services.locationiq.key'),
        'q' => $query,
        'countrycodes' => 'br',
        'limit' => 6,
        'dedupe' => 1,
        'format' => 'json',
        'addressdetails' => 1,
    ];

    $lat = $request->input('lat');
    $lon = $request->input('lon');

    if (is_numeric($lat) && is_numeric($lon)) {
        $lat = (float) $lat;
        $lon = (float) $lon;
        $params['viewbox'] = implode(',', [$lon - 0.25, $lat + 0.25, $lon + 0.25, $lat - 0.25]);
        $params['bounded'] = 1;
    }

    $chave = 'geo2:' . md5(json_encode($params));
    $results = Cache::store('file')->get($chave);

    if (!$results) {
        $response = Http::timeout(5)->get('https://api.locationiq.com/v1/autocomplete', $params);

        if ($response->failed()) {
            return response()->json([]);
        }

        $results = collect($response->json())->map(function ($item) {
            $address = $item['address'] ?? [];

            // rua que vem sem "road": pega o nome em outro campo
            if (empty($address['road']) && ($item['class'] ?? '') === 'highway') {
                $address['road'] = $address['name'] ?? $item['display_place'] ?? '';
            }

            return [
                'display_name' => $item['display_name'] ?? '',
                'short_name' => $this->buildShortAddress($address),
                'lat' => (float) ($item['lat'] ?? 0),
                'lon' => (float) ($item['lon'] ?? 0),
                'address' => $address,
            ];
        })->values()->all();

        Cache::store('file')->put($chave, $results, now()->addDays(7));
    }

    // coloca o número que o cliente digitou nas sugestões de rua
    if ($numero !== '') {
        $results = array_map(function ($item) use ($numero) {
            if (!empty($item['address']['road'])) {
                $item['address']['house_number'] = $numero;
                $item['short_name'] = $this->buildShortAddress($item['address']);
            }
            return $item;
        }, $results);
    }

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