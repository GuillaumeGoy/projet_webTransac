<?php

use App\Http\Controllers\Api\PlayerController;
use Illuminate\Support\Facades\Route;


Route::apiResource('players', PlayerController::class)
    ->names('api.players')
    ->only(['index', 'show',]);
Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::apiResource('players', PlayerController::class)
        ->names('api.players')
        ->only(['store', 'update', 'destroy']);
});
