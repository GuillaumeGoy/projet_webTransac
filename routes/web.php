<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TournoiController;
use App\Http\Controllers\RechercheTournoiController;

Route::get('/recherche/tournois', RechercheTournoiController::class)
    ->name('recherche.tournois');
Route::resource("tournois", TournoiController::class);

Route::get('/', function () {
    return view('welcome');
});
