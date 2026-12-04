<?php

use App\Http\Controllers\Api\PlayerController;
use App\Http\Controllers\Api\SessionTokenController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/me', function (Request $request) {
    $user = $request->user();

    return response()->json([
        'user' => [
            'name' => $user->name,
        ],
    ]);
})->middleware('auth:sanctum');
Route::post('login', [SessionTokenController::class, 'store'])
    ->middleware('throttle:6,1');

Route::post('logout', [SessionTokenController::class, 'destroy'])
    ->middleware('auth:sanctum');
Route::apiResource('players', PlayerController::class)
    ->names('api.players')
    ->only(['index', 'show',]);
Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::apiResource('players', PlayerController::class)
        ->names('api.players')
        ->only(['store', 'update', 'destroy']);
});
