<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

// Health check route
Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
});

// All API routes with logging
Route::middleware(['log.api'])->group(function () {
    // Authentication routes
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);

        // Invoice routes
        Route::apiResource('invoices', InvoiceController::class);

        // Vendor routes
        Route::get('vendors/search', [VendorController::class, 'search']);
        Route::apiResource('vendors', VendorController::class);
    });
});
