<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class GeocodingController extends Controller
{
    public function geocode(Request $request)
    {
        $query = $request->input('q');

        if (empty($query)) {
            return response()->json(['error' => 'Query parameter is required'], 400);
        }

        // Cache geocoding requests for 30 days to save API limits and ensure instant lookups
        $cacheKey = 'geocode_' . md5(strtolower($query));

        $coords = Cache::remember($cacheKey, now()->addDays(30), function () use ($query) {
            try {
                $response = Http::withHeaders([
                    'User-Agent' => 'HelperSevaTrust/1.0 (contact@helperssewatrust.org)',
                    'Accept-Language' => 'hi,en',
                ])
                ->timeout(5)
                ->get('https://nominatim.openstreetmap.org/search', [
                    'q' => $query,
                    'format' => 'json',
                    'limit' => 1,
                ]);

                if ($response->successful() && !empty($response->json())) {
                    $data = $response->json()[0];
                    return [
                        'lat' => parseFloat($data['lat']),
                        'lon' => parseFloat($data['lon']),
                    ];
                }
            } catch (\Exception $e) {
                // Log or fail silently to let it retry next time
            }

            return null;
        });

        if ($coords) {
            return response()->json($coords);
        }

        return response()->json(['error' => 'Location not found'], 404);
    }
}

// Helper function to safely parse float values in all locales
function parseFloat($value) {
    return (float) $value;
}
