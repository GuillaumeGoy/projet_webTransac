<?php

use App\Http\Controllers\Api\PlayerController;
use Illuminate\Support\Facades\Route;

Route::apiResource('players', PlayerController::class)
    ->names('api.players')
    ->only(['index', 'show']);
