<?php

use App\Http\Controllers\FavorietController;
use App\Http\Controllers\KentekenController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KentekenController::class, 'home'])->name('home');
Route::post('/zoeken', [KentekenController::class, 'zoek'])->name('kenteken.zoek');
Route::get('/kenteken/{kenteken}', [KentekenController::class, 'toon'])->name('kenteken.toon');
Route::get('/hoe-wij-rekenen', [KentekenController::class, 'uitleg'])->name('uitleg');

Route::get('/favorieten', [FavorietController::class, 'index'])->name('favorieten');
Route::post('/favorieten/{kenteken}', [FavorietController::class, 'opslaan'])->name('favorieten.opslaan');
Route::delete('/favorieten/{kenteken}', [FavorietController::class, 'verwijderen'])->name('favorieten.verwijderen');
