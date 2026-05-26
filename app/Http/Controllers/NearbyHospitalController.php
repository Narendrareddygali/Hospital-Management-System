<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NearbyHospitalController extends Controller
{
    /**
     * Fetch real nearby hospitals using OpenStreetMap (Overpass API)
     */
    public function index(Request $request)
    {
        $lat = $request->query('lat', 31.255); // Default to LPU area
        $lng = $request->query('lng', 75.705);
        $radius = 10000; // 10km

        try {
            // Overpass API Query for hospitals
            $query = '[out:json];node["amenity"="hospital"](around:' . $radius . ',' . $lat . ',' . $lng . ');out;';
            
            $response = Http::withHeaders([
                'User-Agent' => 'SmartHealthcareAssistant/1.0 (Contact: admin@example.com)'
            ])->withoutVerifying() // Avoid SSL issues on local dev
            ->get('https://overpass-api.de/api/interpreter', [
                'data' => $query
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (count($data['elements'] ?? []) === 0) {
                    return response()->json(\App\Models\Hospital::all());
                }

                // Map real data to our application format and find distance
                $hospitals = collect($data['elements'])->map(function($node) use ($lat, $lng) {
                    // Haversine formula to calculate distance
                    $earthRadius = 6371; // km
                    $latDiff = deg2rad($node['lat'] - $lat);
                    $lonDiff = deg2rad($node['lon'] - $lng);
                    $a = sin($latDiff/2) * sin($latDiff/2) +
                         cos(deg2rad($lat)) * cos(deg2rad($node['lat'])) *
                         sin($lonDiff/2) * sin($lonDiff/2);
                    $c = 2 * atan2(sqrt($a), sqrt(1-$a));
                    $distance = $earthRadius * $c;

                    return [
                        'id' => $node['id'] ?? uniqid(),
                        'name' => $node['tags']['name'] ?? 'General Hospital',
                        'type' => $node['tags']['healthcare:speciality'] ?? 'Hospital',
                        'location' => $node['tags']['address'] ?? 'Coordinates: ' . $node['lat'] . ', ' . $node['lon'],
                        'latitude' => $node['lat'],
                        'longitude' => $node['lon'],
                        'distance' => $distance,
                        'emergency_status' => true,
                        'beds' => rand(10, 100),
                        'services' => array_values(array_filter([
                            $node['tags']['speciality'] ?? null,
                            'Emergency',
                            'General'
                        ]))
                    ];
                })->sortBy('distance')->take(8)->values();

                return response()->json($hospitals);
            }

            return response()->json(\App\Models\Hospital::all());
        } catch (\Exception $e) {
            Log::error('Nearby API Error: ' . $e->getMessage());
            return response()->json(\App\Models\Hospital::all());
        }
    }
}
