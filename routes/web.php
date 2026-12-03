<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\TournoiController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\RechercheTournoiController;
use App\Http\Controllers\InscriptionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompteController;
use App\Http\Middleware\EnsureManager;


Route::get('/', [TournoiController::class, 'index'])->name("home");

//User Routes
Route::get('/compte', [CompteController::class, 'show'])
    ->middleware('auth')->name('account.show');

Route::get("/inscription", [InscriptionController::class, 'create'])
    ->middleware('guest')->name("register");

Route::post('/inscription', [InscriptionController::class, 'store'])
    ->middleware('guest')->name('register.store');


Route::get('/connexion', [AuthController::class, 'create'])
    ->middleware('guest')->name('login');
Route::post('/connexion', [AuthController::class, 'login'])
    ->middleware(['guest', 'throttle:6,1'])->name('login.store');
Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');
Route::middleware(['auth', EnsureManager::class])->group(function () {
    Route::get('/administration', fn() => 'Administration')
        ->name('admin.index');
});

//Tournois Routes

Route::get('/recherche/tournois', RechercheTournoiController::class)
    ->name('recherche.tournois');

Route::delete('/tournois/{tournoi}/image', [TournoiController::class, 'imageRemove'])
    ->name('tournois.imageRemove');
Route::resource("tournois", TournoiController::class)
    ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'auth');

//Joueurs Routes
Route::resource("players", PlayerController::class)
    ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'auth');

//Language MiddleWare
Route::post('/langue', function (Request $request) {
    $data = $request->validate([
        'locale' => ['required', Rule::in(['fr', 'en'])],
    ]);

    $request->session()->put('locale', $data['locale']);

    return back();
})->name('locale.update');
