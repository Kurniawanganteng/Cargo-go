<?php

namespace App\Services;

class RouteGeometryService
{
    /**
     * Maritime sea-lane chokepoint coordinates (strictly over navigable ocean/strait waters).
     *
     * @var array<string, array{lat: float, lng: float}>
     */
    private const SEA_NODES = [
        'NLRTM_APP'   => ['lat' => 52.04, 'lng' => 3.85],
        'FRISIAN_SEA' => ['lat' => 53.85, 'lng' => 6.20],
        'DEHAM_ELBE'  => ['lat' => 54.02, 'lng' => 8.20],
        'DOVER'       => ['lat' => 51.05, 'lng' => 1.48],
        'CHANNEL_W'   => ['lat' => 49.65, 'lng' => -4.60],
        'BISCAY'      => ['lat' => 46.50, 'lng' => -5.80],
        'FINISTERRE'  => ['lat' => 43.15, 'lng' => -9.60],
        'ST_VINCENT'  => ['lat' => 36.85, 'lng' => -9.25],
        'GIBRALTAR_W' => ['lat' => 35.95, 'lng' => -6.10],
        'GIBRALTAR_E' => ['lat' => 36.02, 'lng' => -4.50],
        'MED_W'       => ['lat' => 37.55, 'lng' => 3.00],
        'SICILY'      => ['lat' => 37.05, 'lng' => 11.80],
        'MED_E'       => ['lat' => 34.10, 'lng' => 24.50],
        'PORT_SAID'   => ['lat' => 31.38, 'lng' => 32.35],
        'SUEZ_S'      => ['lat' => 29.85, 'lng' => 32.56],
        'RED_SEA_N'   => ['lat' => 24.50, 'lng' => 36.30],
        'RED_SEA_S'   => ['lat' => 16.80, 'lng' => 40.70],
        'BAB_MANDAB'  => ['lat' => 12.60, 'lng' => 43.35],
        'ADEN'        => ['lat' => 12.35, 'lng' => 47.00],
        'SOCOTRA'     => ['lat' => 12.60, 'lng' => 55.20],
        'RAS_AL_HADD' => ['lat' => 22.50, 'lng' => 60.20],
        'HORMUZ'      => ['lat' => 26.40, 'lng' => 56.50],
        'AEJEA_APP'   => ['lat' => 25.18, 'lng' => 54.95],
        'ARABIAN_MID' => ['lat' => 14.50, 'lng' => 66.50],
        'SRI_LANKA_S' => ['lat' => 5.60,  'lng' => 80.50],
        'BENGAL_S'    => ['lat' => 5.90,  'lng' => 89.50],
        'MALACCA_N'   => ['lat' => 5.85,  'lng' => 97.60],
        'MALACCA_MID' => ['lat' => 2.55,  'lng' => 101.55],
        'SG_WEST'     => ['lat' => 1.18,  'lng' => 103.62],
        'SG_EAST'     => ['lat' => 1.22,  'lng' => 104.35],
        'RIAU_SEA'    => ['lat' => -0.25, 'lng' => 104.95],
        'BANGKA_N'    => ['lat' => -1.85, 'lng' => 105.25],
        'BANGKA_S'    => ['lat' => -3.15, 'lng' => 106.15],
        'JAVA_SEA_W'  => ['lat' => -5.45, 'lng' => 106.75],
        'SUNDA'       => ['lat' => -6.05, 'lng' => 105.60],
        'BANDA_JAVA'  => ['lat' => -7.50, 'lng' => 116.00],
        'TORRES'      => ['lat' => -10.20, 'lng' => 141.50],
        'CORAL'       => ['lat' => -19.50, 'lng' => 153.00],
        'SYDNEY_APP'  => ['lat' => -33.85, 'lng' => 151.45],
        'SCS_S'       => ['lat' => 5.50,  'lng' => 108.50],
        'SCS_N'       => ['lat' => 17.50, 'lng' => 115.50],
        'TAIWAN_ST'   => ['lat' => 24.10, 'lng' => 119.50],
        'ECS_S'       => ['lat' => 27.80, 'lng' => 122.20],
        'CNSHA_APP'   => ['lat' => 30.72, 'lng' => 122.45],
        'ECS_E'       => ['lat' => 30.80, 'lng' => 128.00],
        'JP_SOUTH'    => ['lat' => 32.00, 'lng' => 136.00],
        'NPAC_W'      => ['lat' => 34.50, 'lng' => 152.00],
        'NPAC_MID'    => ['lat' => 36.20, 'lng' => 174.00],
        'NPAC_E'      => ['lat' => 35.50, 'lng' => -144.00],
        'USLAX_APP'   => ['lat' => 33.68, 'lng' => -118.40],
        'MEXICO_OFF'  => ['lat' => 17.50, 'lng' => -104.50],
        'PANAMA_W'    => ['lat' => 8.50,  'lng' => -79.60],
        'PANAMA_E'    => ['lat' => 9.40,  'lng' => -79.90],
        'CARIB'       => ['lat' => 18.50, 'lng' => -72.00],
        'NATL'        => ['lat' => 32.00, 'lng' => -45.00],
        'W_AFRICA'    => ['lat' => 14.50, 'lng' => -18.20],
        'CAPE_GOOD'   => ['lat' => -34.80, 'lng' => 18.40],
        'S_INDIAN'    => ['lat' => -25.00, 'lng' => 62.00],
    ];

    /**
     * Undirected adjacency list for navigable sea-lane edges.
     *
     * @var array<string, string[]>
     */
    private const SEA_EDGES = [
        'NLRTM_APP'   => ['DOVER', 'FRISIAN_SEA'],
        'FRISIAN_SEA' => ['NLRTM_APP', 'DEHAM_ELBE'],
        'DEHAM_ELBE'  => ['FRISIAN_SEA'],
        'DOVER'       => ['NLRTM_APP', 'CHANNEL_W'],
        'CHANNEL_W'   => ['DOVER', 'BISCAY', 'NATL'],
        'BISCAY'      => ['CHANNEL_W', 'FINISTERRE'],
        'FINISTERRE'  => ['BISCAY', 'ST_VINCENT'],
        'ST_VINCENT'  => ['FINISTERRE', 'GIBRALTAR_W', 'W_AFRICA'],
        'GIBRALTAR_W' => ['ST_VINCENT', 'GIBRALTAR_E'],
        'GIBRALTAR_E' => ['GIBRALTAR_W', 'MED_W'],
        'MED_W'       => ['GIBRALTAR_E', 'SICILY'],
        'SICILY'      => ['MED_W', 'MED_E'],
        'MED_E'       => ['SICILY', 'PORT_SAID'],
        'PORT_SAID'   => ['MED_E', 'SUEZ_S'],
        'SUEZ_S'      => ['PORT_SAID', 'RED_SEA_N'],
        'RED_SEA_N'   => ['SUEZ_S', 'RED_SEA_S'],
        'RED_SEA_S'   => ['RED_SEA_N', 'BAB_MANDAB'],
        'BAB_MANDAB'  => ['RED_SEA_S', 'ADEN'],
        'ADEN'        => ['BAB_MANDAB', 'SOCOTRA'],
        'SOCOTRA'     => ['ADEN', 'RAS_AL_HADD', 'ARABIAN_MID'],
        'RAS_AL_HADD' => ['SOCOTRA', 'HORMUZ', 'ARABIAN_MID'],
        'HORMUZ'      => ['RAS_AL_HADD', 'AEJEA_APP'],
        'AEJEA_APP'   => ['HORMUZ'],
        'ARABIAN_MID' => ['SOCOTRA', 'RAS_AL_HADD', 'SRI_LANKA_S', 'S_INDIAN'],
        'SRI_LANKA_S' => ['ARABIAN_MID', 'BENGAL_S', 'S_INDIAN'],
        'BENGAL_S'    => ['SRI_LANKA_S', 'MALACCA_N'],
        'MALACCA_N'   => ['BENGAL_S', 'MALACCA_MID', 'SUNDA'],
        'MALACCA_MID' => ['MALACCA_N', 'SG_WEST'],
        'SG_WEST'     => ['MALACCA_MID', 'SG_EAST'],
        'SG_EAST'     => ['SG_WEST', 'RIAU_SEA', 'SCS_S'],
        'RIAU_SEA'    => ['SG_EAST', 'BANGKA_N'],
        'BANGKA_N'    => ['RIAU_SEA', 'BANGKA_S'],
        'BANGKA_S'    => ['BANGKA_N', 'JAVA_SEA_W'],
        'JAVA_SEA_W'  => ['BANGKA_S', 'SUNDA', 'BANDA_JAVA'],
        'SUNDA'       => ['JAVA_SEA_W', 'MALACCA_N'],
        'BANDA_JAVA'  => ['JAVA_SEA_W', 'TORRES'],
        'TORRES'      => ['BANDA_JAVA', 'CORAL'],
        'CORAL'       => ['TORRES', 'SYDNEY_APP'],
        'SYDNEY_APP'  => ['CORAL'],
        'SCS_S'       => ['SG_EAST', 'SCS_N'],
        'SCS_N'       => ['SCS_S', 'TAIWAN_ST'],
        'TAIWAN_ST'   => ['SCS_N', 'ECS_S'],
        'ECS_S'       => ['TAIWAN_ST', 'CNSHA_APP'],
        'CNSHA_APP'   => ['ECS_S', 'ECS_E'],
        'ECS_E'       => ['CNSHA_APP', 'JP_SOUTH'],
        'JP_SOUTH'    => ['ECS_E', 'NPAC_W'],
        'NPAC_W'      => ['JP_SOUTH', 'NPAC_MID'],
        'NPAC_MID'    => ['NPAC_W', 'NPAC_E'],
        'NPAC_E'      => ['NPAC_MID', 'USLAX_APP'],
        'USLAX_APP'   => ['NPAC_E', 'MEXICO_OFF'],
        'MEXICO_OFF'  => ['USLAX_APP', 'PANAMA_W'],
        'PANAMA_W'    => ['MEXICO_OFF', 'PANAMA_E'],
        'PANAMA_E'    => ['PANAMA_W', 'CARIB'],
        'CARIB'       => ['PANAMA_E', 'NATL'],
        'NATL'        => ['CARIB', 'CHANNEL_W'],
        'W_AFRICA'    => ['ST_VINCENT', 'CAPE_GOOD'],
        'CAPE_GOOD'   => ['W_AFRICA', 'S_INDIAN'],
        'S_INDIAN'    => ['CAPE_GOOD', 'ARABIAN_MID', 'SRI_LANKA_S'],
    ];

    /**
     * Overland highway & rail freight corridor nodes (Europe & connected terminals).
     *
     * @var array<string, array{lat: float, lng: float}>
     */
    private const LAND_NODES = [
        'NLRTM'      => ['lat' => 51.9545, 'lng' => 4.1432],
        'UTRECHT'    => ['lat' => 52.0907, 'lng' => 5.1214],
        'ARNHEM'     => ['lat' => 51.9851, 'lng' => 5.8987],
        'VENLO'      => ['lat' => 51.3704, 'lng' => 6.1724],
        'OBERHAUSEN' => ['lat' => 51.4700, 'lng' => 6.8517],
        'DORTMUND'   => ['lat' => 51.5136, 'lng' => 7.4653],
        'BREMEN'     => ['lat' => 53.0793, 'lng' => 8.8017],
        'DEHAM'      => ['lat' => 53.5320, 'lng' => 9.9800],
        'HANOVER'    => ['lat' => 52.3759, 'lng' => 9.7320],
        'KASSEL'     => ['lat' => 51.3127, 'lng' => 9.4797],
        'GIESSEN'    => ['lat' => 50.5841, 'lng' => 8.6784],
        'COLOGNE'    => ['lat' => 50.9375, 'lng' => 6.9603],
        'LIMBURG'    => ['lat' => 50.3889, 'lng' => 8.0630],
        'FRA'        => ['lat' => 50.0379, 'lng' => 8.5622],
    ];

    /**
     * Overland road/rail corridor edges.
     *
     * @var array<string, string[]>
     */
    private const LAND_EDGES = [
        'NLRTM'      => ['UTRECHT', 'VENLO'],
        'UTRECHT'    => ['NLRTM', 'ARNHEM'],
        'ARNHEM'     => ['UTRECHT', 'OBERHAUSEN'],
        'VENLO'      => ['NLRTM', 'OBERHAUSEN', 'COLOGNE'],
        'OBERHAUSEN' => ['ARNHEM', 'VENLO', 'DORTMUND', 'COLOGNE'],
        'DORTMUND'   => ['OBERHAUSEN', 'BREMEN', 'HANOVER', 'KASSEL'],
        'BREMEN'     => ['DORTMUND', 'DEHAM'],
        'DEHAM'      => ['BREMEN', 'HANOVER'],
        'HANOVER'    => ['DEHAM', 'DORTMUND', 'KASSEL'],
        'KASSEL'     => ['HANOVER', 'DORTMUND', 'GIESSEN'],
        'GIESSEN'    => ['KASSEL', 'FRA'],
        'COLOGNE'    => ['OBERHAUSEN', 'VENLO', 'LIMBURG'],
        'LIMBURG'    => ['COLOGNE', 'FRA'],
        'FRA'        => ['LIMBURG', 'GIESSEN'],
    ];

    /**
     * Build a realistic geographic polyline across [origin, ...waypoints, destination]
     * tailored to the transport mode ('SEA', 'AIR', 'LAND').
     *
     * @param  array<int, array{lat: float, lng: float}>  $anchors
     * @return array<int, array{lat: float, lng: float}>
     */
    public function buildRoutePoints(array $anchors, string $mode = 'SEA', bool $unwrapLongitude = true): array
    {
        $cleanAnchors = array_values(array_filter($anchors, function ($pt) {
            return isset($pt['lat'], $pt['lng']) && is_numeric($pt['lat']) && is_numeric($pt['lng']);
        }));

        if (count($cleanAnchors) < 2) {
            return array_map(fn ($p) => ['lat' => (float) $p['lat'], 'lng' => (float) $p['lng']], $cleanAnchors);
        }

        $modeUpper = strtoupper($mode);
        $rawPath = [];

        for ($i = 0; $i < count($cleanAnchors) - 1; $i++) {
            $from = ['lat' => (float) $cleanAnchors[$i]['lat'], 'lng' => (float) $cleanAnchors[$i]['lng']];
            $to = ['lat' => (float) $cleanAnchors[$i + 1]['lat'], 'lng' => (float) $cleanAnchors[$i + 1]['lng']];

            $segment = match ($modeUpper) {
                'AIR' => $this->greatCircleSegment($from, $to, 22),
                'LAND' => $this->buildGraphSegment($from, $to, self::LAND_NODES, self::LAND_EDGES, 350.0),
                default => $this->buildGraphSegment($from, $to, self::SEA_NODES, self::SEA_EDGES, 900.0),
            };

            if ($i === 0) {
                $rawPath = $segment;
            } else {
                array_shift($segment);
                $rawPath = array_merge($rawPath, $segment);
            }
        }

        if (!$unwrapLongitude) {
            return $this->dedupeAdjacent($rawPath);
        }

        return $this->unwrapPathLongitudes($this->dedupeAdjacent($rawPath));
    }

    /**
     * Sample an interpolated [lat, lng] point along a polyline at progress ratio (0.0 .. 1.0).
     *
     * @param  array<int, array{lat: float, lng: float}>  $points
     * @return array{lat: float, lng: float}|null
     */
    public function samplePointAlongPath(array $points, float $ratio = 0.5): ?array
    {
        if (empty($points)) {
            return null;
        }
        if (count($points) === 1) {
            return $points[0];
        }

        $clamped = max(0.0, min(1.0, $ratio));
        $segLengths = [];
        $totalLength = 0.0;

        for ($i = 0; $i < count($points) - 1; $i++) {
            $dist = $this->haversineKm($points[$i], $points[$i + 1]);
            $segLengths[] = $dist;
            $totalLength += $dist;
        }

        if ($totalLength <= 0.0001) {
            return $points[0];
        }

        $targetDist = $totalLength * $clamped;
        $accumulated = 0.0;

        foreach ($segLengths as $idx => $len) {
            if ($accumulated + $len >= $targetDist || $idx === count($segLengths) - 1) {
                $fraction = $len > 0.0001 ? ($targetDist - $accumulated) / $len : 0.0;
                $fraction = max(0.0, min(1.0, $fraction));
                $a = $points[$idx];
                $b = $points[$idx + 1];

                $lng = $a['lng'] + ($b['lng'] - $a['lng']) * $fraction;
                while ($lng > 180.0) {
                    $lng -= 360.0;
                }
                while ($lng < -180.0) {
                    $lng += 360.0;
                }

                return [
                    'lat' => round($a['lat'] + ($b['lat'] - $a['lat']) * $fraction, 5),
                    'lng' => round($lng, 5),
                ];
            }
            $accumulated += $len;
        }

        return $points[count($points) - 1];
    }

    /**
     * Route a segment through a chokepoint graph using Dijkstra shortest path.
     *
     * @param  array{lat: float, lng: float}  $from
     * @param  array{lat: float, lng: float}  $to
     * @param  array<string, array{lat: float, lng: float}>  $nodes
     * @param  array<string, string[]>  $edges
     * @return array<int, array{lat: float, lng: float}>
     */
    private function buildGraphSegment(array $from, array $to, array $nodes, array $edges, float $maxSnapKm): array
    {
        $directKm = $this->haversineKm($from, $to);
        if ($directKm < 75.0) {
            return [$from, $to];
        }

        $entryCandidates = $this->nearestNodes($from, $nodes, 2, $maxSnapKm);
        $exitCandidates = $this->nearestNodes($to, $nodes, 2, $maxSnapKm);

        if (empty($entryCandidates) || empty($exitCandidates)) {
            return [$from, $to];
        }

        $bestPathKeys = null;
        $bestTotalKm = INF;

        foreach ($entryCandidates as $entryKey => $entryDist) {
            foreach ($exitCandidates as $exitKey => $exitDist) {
                $graphPath = $this->dijkstra($entryKey, $exitKey, $nodes, $edges);
                if ($graphPath === null) {
                    continue;
                }
                $totalKm = $entryDist + $graphPath['distance'] + $exitDist;
                if ($totalKm < $bestTotalKm) {
                    $bestTotalKm = $totalKm;
                    $bestPathKeys = $graphPath['keys'];
                }
            }
        }

        if ($bestPathKeys === null) {
            return [$from, $to];
        }

        $result = [$from];
        foreach ($bestPathKeys as $key) {
            $result[] = $nodes[$key];
        }
        $result[] = $to;

        return $result;
    }

    /**
     * Spherical great-circle interpolation between two coordinates for AIR flight arcs.
     *
     * @param  array{lat: float, lng: float}  $from
     * @param  array{lat: float, lng: float}  $to
     * @return array<int, array{lat: float, lng: float}>
     */
    private function greatCircleSegment(array $from, array $to, int $steps = 22): array
    {
        $lat1 = deg2rad($from['lat']);
        $lng1 = deg2rad($from['lng']);
        $lat2 = deg2rad($to['lat']);
        $lng2 = deg2rad($to['lng']);

        $d = 2.0 * asin(min(1.0, sqrt(
            pow(sin(($lat2 - $lat1) / 2.0), 2) +
            cos($lat1) * cos($lat2) * pow(sin(($lng2 - $lng1) / 2.0), 2)
        )));

        if ($d < 0.001) {
            return [$from, $to];
        }

        $points = [];
        for ($i = 0; $i <= $steps; $i++) {
            $f = $i / $steps;
            $a = sin((1.0 - $f) * $d) / sin($d);
            $b = sin($f * $d) / sin($d);

            $x = $a * cos($lat1) * cos($lng1) + $b * cos($lat2) * cos($lng2);
            $y = $a * cos($lat1) * sin($lng1) + $b * cos($lat2) * sin($lng2);
            $z = $a * sin($lat1) + $b * sin($lat2);

            $lat = rad2deg(atan2($z, sqrt($x * $x + $y * $y)));
            $lng = rad2deg(atan2($y, $x));

            $points[] = ['lat' => round($lat, 5), 'lng' => round($lng, 5)];
        }

        return $points;
    }

    /**
     * Find up to $limit closest graph nodes within $maxKm.
     *
     * @param  array{lat: float, lng: float}  $point
     * @param  array<string, array{lat: float, lng: float}>  $nodes
     * @return array<string, float>
     */
    private function nearestNodes(array $point, array $nodes, int $limit, float $maxKm): array
    {
        $distances = [];
        foreach ($nodes as $key => $node) {
            $d = $this->haversineKm($point, $node);
            if ($d <= $maxKm) {
                $distances[$key] = $d;
            }
        }
        asort($distances);

        return array_slice($distances, 0, $limit, true);
    }

    /**
     * Classic Dijkstra shortest path on chokepoint graph.
     *
     * @param  array<string, array{lat: float, lng: float}>  $nodes
     * @param  array<string, string[]>  $edges
     * @return array{distance: float, keys: string[]}|null
     */
    private function dijkstra(string $start, string $end, array $nodes, array $edges): ?array
    {
        $dist = [];
        $prev = [];
        $unvisited = [];

        foreach ($nodes as $key => $coord) {
            $dist[$key] = INF;
            $prev[$key] = null;
            $unvisited[$key] = true;
        }
        $dist[$start] = 0.0;

        while (!empty($unvisited)) {
            $u = null;
            $minD = INF;
            foreach ($unvisited as $key => $_) {
                if ($dist[$key] < $minD) {
                    $minD = $dist[$key];
                    $u = $key;
                }
            }

            if ($u === null || $minD === INF) {
                break;
            }

            if ($u === $end) {
                $keys = [];
                $curr = $end;
                while ($curr !== null) {
                    array_unshift($keys, $curr);
                    $curr = $prev[$curr];
                }

                return ['distance' => $dist[$end], 'keys' => $keys];
            }

            unset($unvisited[$u]);

            foreach ($edges[$u] ?? [] as $v) {
                if (!isset($unvisited[$v])) {
                    continue;
                }
                $alt = $dist[$u] + $this->haversineKm($nodes[$u], $nodes[$v]);
                if ($alt < $dist[$v]) {
                    $dist[$v] = $alt;
                    $prev[$v] = $u;
                }
            }
        }

        return null;
    }

    /**
     * Unwrap consecutive longitudes so Pacific crossings stay continuous on Leaflet.
     *
     * @param  array<int, array{lat: float, lng: float}>  $points
     * @return array<int, array{lat: float, lng: float}>
     */
    private function unwrapPathLongitudes(array $points): array
    {
        if (empty($points)) {
            return [];
        }

        $unwrapped = [$points[0]];
        $prevLng = $points[0]['lng'];

        for ($i = 1; $i < count($points); $i++) {
            $lng = $points[$i]['lng'];
            while ($lng - $prevLng > 180.0) {
                $lng -= 360.0;
            }
            while ($lng - $prevLng < -180.0) {
                $lng += 360.0;
            }
            $unwrapped[] = ['lat' => $points[$i]['lat'], 'lng' => round($lng, 5)];
            $prevLng = $lng;
        }

        return $unwrapped;
    }

    /**
     * Remove duplicate consecutive coordinates (< 15 km apart at chokepoint snaps).
     *
     * @param  array<int, array{lat: float, lng: float}>  $points
     * @return array<int, array{lat: float, lng: float}>
     */
    private function dedupeAdjacent(array $points): array
    {
        $clean = [];
        foreach ($points as $pt) {
            if (empty($clean)) {
                $clean[] = $pt;
                continue;
            }
            $last = $clean[count($clean) - 1];
            if ($this->haversineKm($last, $pt) >= 5.0) {
                $clean[] = $pt;
            }
        }

        if (count($points) > 1 && count($clean) >= 1) {
            $end = $points[count($points) - 1];
            if ($this->haversineKm($clean[count($clean) - 1], $end) > 0.1) {
                $clean[] = $end;
            }
        }

        return $clean;
    }

    /**
     * Haversine great-circle distance in kilometers.
     *
     * @param  array{lat: float, lng: float}  $a
     * @param  array{lat: float, lng: float}  $b
     */
    private function haversineKm(array $a, array $b): float
    {
        $earthRadius = 6371.0;
        $dLat = deg2rad($b['lat'] - $a['lat']);
        $dLng = deg2rad($b['lng'] - $a['lng']);
        $lat1 = deg2rad($a['lat']);
        $lat2 = deg2rad($b['lat']);

        $h = sin($dLat / 2.0) ** 2 + cos($lat1) * cos($lat2) * sin($dLng / 2.0) ** 2;

        return 2.0 * $earthRadius * asin(min(1.0, sqrt($h)));
    }
}
