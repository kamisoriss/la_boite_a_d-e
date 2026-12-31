<?php

use App\Http\Controllers\Api\GamesApiController;
use App\Http\Controllers\Api\ReservationApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Routes publiques
Route::get('/games', [GamesApiController::class, 'index']);
Route::get('/tables/availability', [ReservationApiController::class, 'availability']);
Route::get('/tables', [ReservationApiController::class, 'tables']);

// Groupe protégé accessible à TOUS les utilisateurs connectés
Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user()->load('role');
    });
    Route::get('/mes-reservations', [ReservationApiController::class, 'mesreservations']);

    Route::post('/reservations', [ReservationApiController::class, 'store']);

    // Sous-groupe protégé uniquement pour les ADMIN
    Route::middleware(['admin'])->group(function () {
        //  routes admin (ajout/modification/suppression de jeux, dashboard, etc.) viendront ici
    });
});
