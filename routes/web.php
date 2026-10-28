<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\TournoiController;
use App\Http\Controllers\RechercheTournoiController;

Route::get('/recherche/tournois', RechercheTournoiController::class)
    ->name('recherche.tournois');

Route::delete('/tournois/{tournoi}/image', [TournoiController::class, 'imageRemove'])
    ->name('tournois.imageRemove');
Route::resource("tournois", TournoiController::class);

Route::post('/langue', function (Request $request) {
    $data = $request->validate([
        'locale' => ['required', Rule::in(['fr', 'en'])],
    ]);

    $request->session()->put('locale', $data['locale']);

    return back();
})->name('locale.update');


Route::get('/', function () {
    return view('welcome');
});
