<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AgenceController;
use App\Http\Controllers\AnnoncesController;
use App\Http\Controllers\LocataireController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\MaisonController;
use App\Http\Controllers\AuthController;


// ─── Routes publiques ─────────────────────────────────────────────

Route::get('/', [DashboardController::class, 'index'])
    ->name('home');

// Auth
Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegisterForm'])
    ->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


// ─── Routes protégées (utilisateur connecté) ──────────────────────

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/agences', [AgenceController::class, 'index'])
        ->name('agences.index');

    Route::get('/annonces', [AnnoncesController::class, 'index'])
        ->name('annonces.index');
    Route::get('/annonces/show', [AnnoncesController::class, 'show'])
        ->name('annonces.show');

    Route::get('/locataire', [LocataireController::class, 'index'])
        ->name('locataire');

    Route::get('/messages', [MessageController::class, 'index'])
        ->name('messages.index');

    Route::resource('maisons', MaisonController::class);

});