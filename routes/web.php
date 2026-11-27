<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\ShipmentExceptionController;
use App\Http\Controllers\DelayRuleController;

// Halaman utama
Route::get('/', function () {
    return redirect('/login');
});

// Authentication
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Routes yang membutuhkan login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Daftar shipment
    Route::get('/shipments', [ShipmentController::class, 'index'])
        ->name('shipments.index');

    // Form tambah shipment
    Route::get('/shipments/create', [ShipmentController::class, 'create'])
        ->name('shipments.create');

    // Simpan shipment baru
    Route::post('/shipments', [ShipmentController::class, 'store'])
        ->name('shipments.store');

    // Update Estimated Arrival Time (ETA)
    Route::patch('/shipments/{shipment}/eta', [ShipmentController::class, 'updateEta'])
        ->name('shipments.eta.update');

    // Tambah tracking event
    Route::post('/shipments/{shipment}/tracking', [TrackingController::class, 'store'])
        ->name('shipments.tracking.store');

    // Laporkan shipment exception
    Route::post('/shipments/{shipment}/exceptions', [ShipmentExceptionController::class, 'store'])
        ->name('shipments.exceptions.store');

    // Update status shipment exception
    Route::patch('/shipment-exceptions/{exception}', [ShipmentExceptionController::class, 'update'])
        ->name('shipments.exceptions.update');

    // Pengaturan Delay Rules - Admin
    Route::get('/settings/delay-rules', [DelayRuleController::class, 'index'])
        ->name('settings.delay-rules');

    Route::patch('/settings/delay-rules', [DelayRuleController::class, 'update'])
        ->name('settings.delay-rules.update');

    // Detail shipment
    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])
        ->name('shipments.show');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});