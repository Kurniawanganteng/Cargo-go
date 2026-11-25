<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeocodingService
{
    private string $baseUrl;
    private int $timeout;
    private int $cacheTtl;

    /**
     * Fallback dictionary of known global logistics hubs (offline resilience).
     */
    private const FALLBACK_COORDINATES = [
        'singapore' => ['name' => 'Singapore', 'country' => 'Singapore', 'lat' => 1.29027, 'lng' => 103.85195],
        'rotterdam' => ['name' => 'Rotterdam', 'country' => 'Netherlands', 'lat' => 51.9545, 'lng' => 4.1432],
        'shanghai' => ['name' => 'Shanghai', 'country' => 'China', 'lat' => 30.6277, 'lng' => 122.062],
        'los angeles' => ['name' => 'Los Angeles', 'country' => 'United States', 'lat' => 33.74318, 'lng' => -118.26725],
        'jakarta' => ['name' => 'Jakarta', 'country' => 'Indonesia', 'lat' => -6.1011, 'lng' => 106.8833],
        'tanjung priok' => ['name' => 'Tanjung Priok', 'country' => 'Indonesia', 'lat' => -6.1011, 'lng' => 106.8833],
        'hamburg' => ['name' => 'Hamburg', 'country' => 'Germany', 'lat' => 53.532, 'lng' => 9.98],
        'dubai' => ['name' => 'Dubai', 'country' => 'United Arab Emirates', 'lat' => 25.0061, 'lng' => 55.0619],
        'frankfurt' => ['name' => 'Frankfurt', 'country' => 'Germany', 'lat' => 50.0379, 'lng' => 8.5622],
        'busan' => ['name' => 'Busan', 'country' => 'South Korea', 'lat' => 35.1017, 'lng' => 129.0403],
        'sydney' => ['name' => 'Sydney', 'country' => 'Australia', 'lat' => -33.8688, 'lng' => 151.2093],
    ];

    public function __construct()
    {
        $config = config('logistics.geocoding_api', []);
        $this->baseUrl = $config['base_url'] ?? 'https://geocoding-api.open-meteo.com/v1/search';
        $this->timeout = (int) ($config['timeout'] ?? 5);
        $this->cacheTtl = (int) ($config['cache_ttl'] ?? 604800);
    }

    /**
     * Search global locations by query name with caching and graceful fallback.
     *
     * @return array<int, array{name: string, country: string, latitude: float, longitude: float, admin1: ?string}>
     */
    public function search(string $query, int $limit = 5): array
    {
        $trimmed = trim($query);
        if (strlen($trimmed) < 2) {
            return [];
        }

        $cacheKey = 'geocoding_' . md5(strtolower($trimmed) . '_' . $limit);

        return Cache::remember($cacheKey, $this->cacheTtl, function () use ($trimmed, $limit) {
            try {
                $response = Http::timeout($this->timeout)->get($this->baseUrl, [
                    'name' => $trimmed,
                    'count' => $limit,
                    'language' => 'en',
                    'format' => 'json',
                ]);

                if ($response->successful()) {
                    $results = $response->json('results') ?? [];

                    return array_map(function ($item) {
                        return [
                            'name' => $item['name'] ?? '',
                            'country' => $item['country'] ?? '',
                            'latitude' => (float) ($item['latitude'] ?? 0),
                            'longitude' => (float) ($item['longitude'] ?? 0),
                            'admin1' => $item['admin1'] ?? null,
                            'timezone' => $item['timezone'] ?? null,
                        ];
                    }, $results);
                }

                Log::warning('Geocoding API responded with non-200 status', [
                    'status' => $response->status(),
                    'query' => $trimmed,
                ]);
            } catch (Exception $e) {
                Log::warning('Geocoding API request failed: ' . $e->getMessage(), [
                    'query' => $trimmed,
                ]);
            }

            // Offline fallback check
            $key = strtolower($trimmed);
            if (isset(self::FALLBACK_COORDINATES[$key])) {
                $fb = self::FALLBACK_COORDINATES[$key];
                return [[
                    'name' => $fb['name'],
                    'country' => $fb['country'],
                    'latitude' => (float) $fb['lat'],
                    'longitude' => (float) $fb['lng'],
                    'admin1' => null,
                    'timezone' => 'UTC',
                ]];
            }

            return [];
        });
    }

    /**
     * Find coordinates for a single location name.
     *
     * @return array{latitude: float, longitude: float, name: string, country: string}|null
     */
    public function findCoordinates(string $locationName): ?array
    {
        $results = $this->search($locationName, 1);

        if (!empty($results)) {
            return [
                'latitude' => $results[0]['latitude'],
                'longitude' => $results[0]['longitude'],
                'name' => $results[0]['name'],
                'country' => $results[0]['country'],
            ];
        }

        return null;
    }
}
