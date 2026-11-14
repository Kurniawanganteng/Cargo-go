<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class WeatherService
{
    /**
     * Get current weather conditions at given coordinates.
     * Uses Open-Meteo free API. Results are cached to prevent excessive API calls.
     * Failures are handled gracefully — never crashes the page.
     */
    public function getWeather(float $latitude, float $longitude): ?array
    {
        $cacheKey = "weather_{$latitude}_{$longitude}";
        $cacheTtl = config('logistics.weather_api.cache_ttl', 1800);

        return Cache::remember($cacheKey, $cacheTtl, function () use ($latitude, $longitude) {
            try {
                $baseUrl = config('logistics.weather_api.base_url', 'https://api.open-meteo.com/v1/forecast');
                $timeout = config('logistics.weather_api.timeout', 5);

                $response = Http::timeout($timeout)->get($baseUrl, [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'current_weather' => true,
                    'timezone' => 'auto',
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $current = $data['current_weather'] ?? null;

                    if ($current) {
                        return [
                            'temperature' => $current['temperature'] ?? null,
                            'windspeed' => $current['windspeed'] ?? null,
                            'winddirection' => $current['winddirection'] ?? null,
                            'weathercode' => $current['weathercode'] ?? null,
                            'description' => $this->weatherCodeToDescription($current['weathercode'] ?? 0),
                            'is_day' => ($current['is_day'] ?? 1) === 1,
                            'fetched_at' => now()->toIso8601String(),
                        ];
                    }
                }

                Log::warning('Weather API returned unexpected response', [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'status' => $response->status(),
                ]);

                return null;
            } catch (\Exception $e) {
                Log::warning('Weather API request failed', [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                    'error' => $e->getMessage(),
                ]);

                return null;
            }
        });
    }

    /**
     * Convert WMO weather code to human-readable description.
     * @see https://www.nodc.noaa.gov/archive/arc0021/0002199/1.1/data/0-data/HTML/WMO-CODE/WMO4677.HTM
     */
    private function weatherCodeToDescription(int $code): string
    {
        return match (true) {
            $code === 0 => 'Clear sky',
            $code <= 3 => 'Partly cloudy',
            $code <= 49 => 'Foggy',
            $code <= 59 => 'Drizzle',
            $code <= 69 => 'Rain',
            $code <= 79 => 'Snow',
            $code <= 84 => 'Rain showers',
            $code <= 89 => 'Snow showers',
            $code <= 99 => 'Thunderstorm',
            default => 'Unknown',
        };
    }
}
