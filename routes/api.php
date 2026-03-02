<?php

use Illuminate\Http\Request;
use App\Http\Controllers\StripeController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/connection-token', [StripeController::class, 'connectionToken']);
Route::post('/create-payment-intent', [StripeController::class, 'createPaymentIntent']);

Route::get('/connection-token', [StripeController::class, 'connectionToken']);
Route::post('/create-payment-intent', [StripeController::class, 'createPaymentIntent']);
