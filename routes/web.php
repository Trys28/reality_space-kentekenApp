<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FavorietController;
use App\Http\Controllers\KentekenController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KentekenController::class, 'home'])->name('home');
Route::post('/zoeken', [KentekenController::class, 'zoek'])->name('kenteken.zoek');
Route::get('/kenteken/{kenteken}', [KentekenController::class, 'toon'])->name('kenteken.toon');
Route::get('/hoe-wij-rekenen', [KentekenController::class, 'uitleg'])->name('uitleg');

// Alleen voor bezoekers die niet zijn ingelogd.
Route::middleware('guest')->group(function () {
    Route::get('/registreren', [AuthController::class, 'toonRegistreren'])->name('register');
    Route::post('/registreren', [AuthController::class, 'registreren']);
    Route::get('/inloggen', [AuthController::class, 'toonInloggen'])->name('login');
    Route::post('/inloggen', [AuthController::class, 'inloggen'])->middleware('throttle:5,1');
});

// Alles wat gegevens bewaart, vraagt een account.
Route::middleware('auth')->group(function () {
    Route::post('/uitloggen', [AuthController::class, 'uitloggen'])->name('logout');

    Route::get('/favorieten', [FavorietController::class, 'index'])->name('favorieten');
    Route::post('/favorieten/{kenteken}', [FavorietController::class, 'opslaan'])->name('favorieten.opslaan');
    Route::delete('/favorieten/{kenteken}', [FavorietController::class, 'verwijderen'])->name('favorieten.verwijderen');
});
