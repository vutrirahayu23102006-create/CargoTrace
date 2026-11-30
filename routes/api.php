<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\CarrierApiController;
use App\Http\Controllers\Api\ExceptionApiController;
use App\Http\Controllers\Api\LocationApiController;
use App\Http\Controllers\Api\ShipmentApiController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login', [AuthApiController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthApiController::class, 'me']);
    Route::post('/logout', [AuthApiController::class, 'logout']);

    Route::get('/shipments', [ShipmentApiController::class, 'index']);
    Route::post('/shipments', [ShipmentApiController::class, 'store']);
    Route::get('/shipments/{shipment}', [ShipmentApiController::class, 'show']);
    Route::match(['put', 'patch'], '/shipments/{shipment}', [ShipmentApiController::class, 'update']);
    Route::delete('/shipments/{shipment}', [ShipmentApiController::class, 'destroy']);

    Route::get('/shipments/{shipment}/tracking', [ShipmentApiController::class, 'trackingIndex']);
    Route::post('/shipments/{shipment}/tracking', [ShipmentApiController::class, 'trackingStore']);

    Route::get('/shipments/{shipment}/exceptions', [ShipmentApiController::class, 'exceptionsIndex']);
    Route::post('/shipments/{shipment}/exceptions', [ShipmentApiController::class, 'exceptionsStore']);
    Route::patch('/exceptions/{exception}', [ExceptionApiController::class, 'update']);

    Route::get('/carriers', [CarrierApiController::class, 'index']);
    Route::post('/carriers', [CarrierApiController::class, 'store']);

    Route::get('/locations', [LocationApiController::class, 'index']);
    Route::post('/locations', [LocationApiController::class, 'store']);
});
