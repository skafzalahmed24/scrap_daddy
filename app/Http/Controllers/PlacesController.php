<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Address search through Google (Places API New + Geocoding API), called from the server so the key never reaches the browser.
 * Needs GOOGLE_MAPS_API_KEY in .env. When the key is missing or Google refuses, every endpoint answers {status: 0} and the
 * page falls back to the free OpenStreetMap search, so booking keeps working.
 */
class PlacesController extends Controller
{
    private function key(): ?string
    {
        return filled(config('google.maps_key')) ? config('google.maps_key') : null;
    }

    private function fail(string $why = 'unavailable')
    {
        return response()->json(['status' => 0, 'message' => $why]);
    }

    /** Suggestions while typing: "kakin" -> Kakinada, Andhra Pradesh ... (India only). */
    public function suggest(Request $request)
    {
        $q = trim((string) $request->input('q'));
        if (mb_strlen($q) < 3 || !$this->key()) {
            return $this->fail();
        }
        $cacheKey = 'places_suggest_' . md5(mb_strtolower($q));
        $rows = Cache::remember($cacheKey, 86400, function () use ($q) {
            try {
                $res = Http::timeout(8)->withHeaders(['X-Goog-Api-Key' => $this->key()])
                    ->post('https://places.googleapis.com/v1/places:autocomplete', [
                        'input' => $q, 'includedRegionCodes' => ['in'], 'languageCode' => 'en',
                    ]);
                if (!$res->successful()) {
                    Log::warning('Places autocomplete failed', ['status' => $res->status(), 'body' => substr($res->body(), 0, 300)]);

                    return null;
                }

                return collect($res->json('suggestions', []))
                    ->map(fn ($s) => $s['placePrediction'] ?? null)->filter()
                    ->map(fn ($p) => ['place_id' => $p['placeId'] ?? '', 'display_name' => $p['text']['text'] ?? ''])
                    ->filter(fn ($p) => $p['place_id'] && $p['display_name'])->values()->all();
            } catch (\Throwable $e) {
                Log::warning('Places autocomplete error: ' . $e->getMessage());

                return null;
            }
        });
        if ($rows === null) {
            Cache::forget($cacheKey);   // do not remember a failure

            return $this->fail();
        }

        return response()->json(['status' => 1, 'data' => $rows]);
    }

    /** One suggestion picked: full address, PIN code and coordinates. */
    public function detail(Request $request)
    {
        $id = preg_replace('/[^A-Za-z0-9_\-]/', '', (string) $request->input('place_id'));
        if ($id === '' || !$this->key()) {
            return $this->fail();
        }
        $data = Cache::remember('places_detail_' . $id, 86400, function () use ($id) {
            try {
                $res = Http::timeout(8)->withHeaders(['X-Goog-Api-Key' => $this->key(), 'X-Goog-FieldMask' => 'formattedAddress,location,addressComponents'])
                    ->get('https://places.googleapis.com/v1/places/' . $id, ['languageCode' => 'en']);
                if (!$res->successful()) {
                    Log::warning('Places detail failed', ['status' => $res->status(), 'body' => substr($res->body(), 0, 300)]);

                    return null;
                }
                $j = $res->json();
                $comps = collect($j['addressComponents'] ?? []);
                $pick = fn (array $types) => $comps->first(fn ($c) => count(array_intersect($types, $c['types'] ?? [])) > 0)['longText'] ?? '';
                $zip = $comps->first(fn ($c) => in_array('postal_code', $c['types'] ?? []));

                return [
                    'display_name' => $j['formattedAddress'] ?? '',
                    'postcode' => preg_replace('/\D/', '', $zip['longText'] ?? ''),
                    'city' => $pick(['locality', 'administrative_area_level_2']),
                    'state' => $pick(['administrative_area_level_1']),
                    'lat' => $j['location']['latitude'] ?? null,
                    'lon' => $j['location']['longitude'] ?? null,
                ];
            } catch (\Throwable $e) {
                Log::warning('Places detail error: ' . $e->getMessage());

                return null;
            }
        });
        if ($data === null) {
            Cache::forget('places_detail_' . $id);

            return $this->fail();
        }

        return response()->json(['status' => 1, 'data' => $data]);
    }

    /** "Use my location": coordinates -> address + PIN code. */
    public function reverse(Request $request)
    {
        $lat = (float) $request->input('lat');
        $lon = (float) $request->input('lon');
        if (!$this->key() || abs($lat) < 0.0001 || abs($lon) < 0.0001 || abs($lat) > 90 || abs($lon) > 180) {
            return $this->fail();
        }
        try {
            $res = Http::timeout(8)->get('https://maps.googleapis.com/maps/api/geocode/json', [
                'latlng' => round($lat, 5) . ',' . round($lon, 5), 'key' => $this->key(), 'language' => 'en',
            ]);
            $first = $res->json('results.0');
            if (!$res->successful() || !$first) {
                Log::warning('Geocoding failed', ['status' => $res->status(), 'google' => $res->json('status'), 'msg' => $res->json('error_message')]);

                return $this->fail();
            }
            $zip = collect($first['address_components'] ?? [])->first(fn ($c) => in_array('postal_code', $c['types'] ?? []));

            return response()->json(['status' => 1, 'data' => [
                'display_name' => $first['formatted_address'] ?? '',
                'postcode' => preg_replace('/\D/', '', $zip['long_name'] ?? ''),
            ]]);
        } catch (\Throwable $e) {
            Log::warning('Geocoding error: ' . $e->getMessage());

            return $this->fail();
        }
    }
}
