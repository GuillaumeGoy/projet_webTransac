<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TournoiController;

Route::resource("tournois", TournoiController::class);

Route::get('/', function () {
    return view('welcome');
});
