<?php

namespace Tests\Unit;

use App\Services\GeocodingService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GeocodingServiceTest extends TestCase
{
    private GeocodingService $geocoding;

    protected function setUp(): void
    {
        parent::setUp();
        $this->geocoding = app(GeocodingService::class);
    }

    public function test_geocoding_returns_fallback_coordinates_when_offline(): void
    {
        Http::fake([
            '*' => Http::response([], 500),
        ]);

        $coords = $this->geocoding->findCoordinates('Singapore');

        $this->assertNotNull($coords);
        $this->assertEquals('Singapore', $coords['name']);
        $this->assertEqualsWithDelta(1.29027, $coords['latitude'], 0.001);
        $this->assertEqualsWithDelta(103.85195, $coords['longitude'], 0.001);
    }

    public function test_geocoding_handles_successful_api_response(): void
    {
        Http::fake([
            'https://geocoding-api.open-meteo.com/*' => Http::response([
                'results' => [
                    [
                        'name' => 'Rotterdam',
                        'country' => 'Netherlands',
                        'latitude' => 51.9225,
                        'longitude' => 4.47917,
                        'admin1' => 'South Holland',
                    ]
                ]
            ], 200),
        ]);

        $results = $this->geocoding->search('Rotterdam', 1);

        $this->assertCount(1, $results);
        $this->assertEquals('Rotterdam', $results[0]['name']);
        $this->assertEquals('Netherlands', $results[0]['country']);
    }

    public function test_empty_query_returns_empty_results(): void
    {
        $results = $this->geocoding->search('');
        $this->assertEmpty($results);
    }
}
