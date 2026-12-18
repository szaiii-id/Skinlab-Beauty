<?php

use App\Http\Controllers\Api\InstantSearchController;
use App\Http\Controllers\PaymentCallbackController;
use App\Http\Controllers\ShippingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Route di sini tidak memiliki session bawaan Laravel. Sanctum dipasang
| sebagai stateful guard sehingga route yang butuh login tetap bisa memakai
| session dari aplikasi web.
*/

// Public Routes (No Auth Required)
Route::get('/instant-search', [InstantSearchController::class, 'index'])
    ->middleware('throttle:60,1');

// Authenticated customer routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/shipping/check-rates', [ShippingController::class, 'checkRates'])
        ->middleware('throttle:60,1');
});

// Callbacks / Webhooks (Dari Pihak Ketiga)
Route::post('/midtrans-callback', [PaymentCallbackController::class, 'handle'])
    ->middleware('throttle:120,1');
Route::post('/webhook/komerce', [ShippingController::class, 'handleWebhook'])
    ->middleware('throttle:120,1');
