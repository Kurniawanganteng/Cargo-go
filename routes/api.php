<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CarrierController;
use App\Http\Controllers\Api\LocationController;
use App\Http\Controllers\Api\ShipmentController;
use App\Http\Controllers\Api\ShipmentExceptionController;
use App\Http\Controllers\Api\TrackingEventController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| REST API Routes (Sanctum Authenticated)
|--------------------------------------------------------------------------
*/

// Public Authentication Endpoints
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected Endpoints
Route::middleware('auth:sanctum')->group(function () {
    // Current User & Logout
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Shipments CRUD
    Route::get('/shipments', [ShipmentController::class, 'index']);
    Route::post('/shipments', [ShipmentController::class, 'store']);
    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show']);
    Route::match(['put', 'patch'], '/shipments/{shipment}', [ShipmentController::class, 'update']);
    Route::delete('/shipments/{shipment}', [ShipmentController::class, 'destroy']);

    // Tracking Events
    Route::get('/shipments/{shipment}/tracking', [TrackingEventController::class, 'index']);
    Route::post('/shipments/{shipment}/tracking', [TrackingEventController::class, 'store']);

    // Exceptions
    Route::get('/shipments/{shipment}/exceptions', [ShipmentExceptionController::class, 'index']);
    Route::post('/shipments/{shipment}/exceptions', [ShipmentExceptionController::class, 'store']);
    Route::patch('/exceptions/{exception}', [ShipmentExceptionController::class, 'update']);

    // Carriers
    Route::get('/carriers', [CarrierController::class, 'index']);
    Route::post('/carriers', [CarrierController::class, 'store']);

    // Locations
    Route::get('/locations', [LocationController::class, 'index']);
    Route::post('/locations', [LocationController::class, 'store']);

    // External Geocoding Telemetry API (Slide 09)
    Route::get('/geocoding/search', function (\Illuminate\Http\Request $request, \App\Services\GeocodingService $geocoding) {
        $query = $request->query('q', '');
        return response()->json([
            'query' => $query,
            'results' => $geocoding->search($query, 5),
        ]);
    });
});
