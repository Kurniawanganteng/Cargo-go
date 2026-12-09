<?php

namespace Tests\Unit;

use App\Services\RouteGeometryService;
use Tests\TestCase;

class RouteGeometryServiceTest extends TestCase
{
    public function test_sea_route_singapore_to_rotterdam_follows_maritime_chokepoints(): void
    {
        $service = new RouteGeometryService();

        $points = $service->buildRoutePoints([
            ['lat' => 1.29027, 'lng' => 103.851959], // Singapore
            ['lat' => 51.9545, 'lng' => 4.1432],     // Rotterdam
        ], 'SEA', true);

        $this->assertGreaterThan(10, count($points));

        // Must pass near Suez / Red Sea / Gibraltar instead of cutting straight across Eurasia
        $passedSuezArea = collect($points)->contains(fn ($p) => $p['lat'] >= 28.0 && $p['lat'] <= 32.5 && $p['lng'] >= 31.0 && $p['lng'] <= 34.0);
        $passedGibraltarArea = collect($points)->contains(fn ($p) => $p['lat'] >= 35.0 && $p['lat'] <= 37.0 && $p['lng'] >= -7.0 && $p['lng'] <= -4.0);

        $this->assertTrue($passedSuezArea, 'SEA route Singapore -> Rotterdam should traverse Suez Canal');
        $this->assertTrue($passedGibraltarArea, 'SEA route Singapore -> Rotterdam should traverse Strait of Gibraltar');
    }

    public function test_air_route_produces_great_circle_arc_points(): void
    {
        $service = new RouteGeometryService();

        $points = $service->buildRoutePoints([
            ['lat' => 1.3644, 'lng' => 103.9915],  // Singapore Changi
            ['lat' => 50.0379, 'lng' => 8.5622],   // Frankfurt
        ], 'AIR', true);

        $this->assertGreaterThanOrEqual(20, count($points));
    }

    public function test_land_route_rotterdam_to_hamburg_follows_overland_corridor(): void
    {
        $service = new RouteGeometryService();

        $points = $service->buildRoutePoints([
            ['lat' => 51.9545, 'lng' => 4.1432], // Rotterdam
            ['lat' => 53.5320, 'lng' => 9.9800], // Hamburg
        ], 'LAND', true);

        $this->assertGreaterThan(4, count($points));
        // Should pass inland (Ruhr / Bremen) rather than offshore North Sea (> 53.85)
        $maxLat = max(array_column($points, 'lat'));
        $this->assertLessThanOrEqual(53.6, $maxLat);
    }
}
