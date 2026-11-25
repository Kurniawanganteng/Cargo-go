<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Shipment Status Lifecycle
    |--------------------------------------------------------------------------
    | Defines the valid order of shipment status transitions.
    | Each status maps to the list of statuses it can transition TO.
    */
    'status_transitions' => [
        'CREATED'    => ['BOOKED'],
        'BOOKED'     => ['PICKED_UP'],
        'PICKED_UP'  => ['IN_TRANSIT'],
        'IN_TRANSIT'  => ['DELIVERED'],
        'DELIVERED'  => [],
    ],

    /*
    |--------------------------------------------------------------------------
    | Delay Severity Thresholds (in hours)
    |--------------------------------------------------------------------------
    | Used by EtaService to classify delay severity.
    | Configurable per team/group — do NOT hardcode elsewhere.
    */
    'delay_thresholds' => [
        'low'    => 6,    // 0–6 hours
        'medium' => 24,   // >6–24 hours
        // >24 hours = HIGH
    ],

    /*
    |--------------------------------------------------------------------------
    | External API Settings
    |--------------------------------------------------------------------------
    | 1. Weather API: Open-Meteo Forecast
    | 2. Geocoding API: Open-Meteo Geocoding (Free, no key required)
    */
    'weather_api' => [
        'base_url' => env('WEATHER_API_URL', 'https://api.open-meteo.com/v1/forecast'),
        'timeout'  => env('WEATHER_API_TIMEOUT', 5),
        'cache_ttl' => env('WEATHER_CACHE_TTL', 1800), // 30 minutes
    ],

    'geocoding_api' => [
        'base_url' => env('GEOCODING_API_URL', 'https://geocoding-api.open-meteo.com/v1/search'),
        'timeout'  => env('GEOCODING_API_TIMEOUT', 5),
        'cache_ttl' => env('GEOCODING_CACHE_TTL', 86400 * 7), // 7 days cache
    ],

    /*
    |--------------------------------------------------------------------------
    | Academic Group Scenario Presets (UAS Slide 23)
    |--------------------------------------------------------------------------
    */
    'scenario_presets' => [
        'default' => [
            'name' => 'Default / Standard',
            'low' => 6,
            'medium' => 24,
            'corridor' => 'Global Multi-lane',
            'main_exception' => 'PORT_CONGESTION',
        ],
        'group_a' => [
            'name' => 'Group A (SE Asia → Europe)',
            'low' => 4,
            'medium' => 12,
            'corridor' => 'Singapore / Tanjung Priok → Rotterdam',
            'main_exception' => 'CUSTOMS_HOLD',
        ],
        'group_b' => [
            'name' => 'Group B (Asia → North America)',
            'low' => 6,
            'medium' => 18,
            'corridor' => 'Shanghai → Los Angeles',
            'main_exception' => 'WEATHER_DELAY',
        ],
        'group_c' => [
            'name' => 'Group C (SE Asia → Australia / Global)',
            'low' => 8,
            'medium' => 24,
            'corridor' => 'Singapore / Dubai → Frankfurt / Sydney',
            'main_exception' => 'DOCUMENTATION_ISSUE',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Shipment Number Prefix
    |--------------------------------------------------------------------------
    */
    'shipment_prefix' => env('SHIPMENT_PREFIX', 'CT'),
];
