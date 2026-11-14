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
    */
    'weather_api' => [
        'base_url' => env('WEATHER_API_URL', 'https://api.open-meteo.com/v1/forecast'),
        'timeout'  => env('WEATHER_API_TIMEOUT', 5),
        'cache_ttl' => env('WEATHER_CACHE_TTL', 1800), // 30 minutes
    ],

    /*
    |--------------------------------------------------------------------------
    | Shipment Number Prefix
    |--------------------------------------------------------------------------
    */
    'shipment_prefix' => env('SHIPMENT_PREFIX', 'CT'),
];
