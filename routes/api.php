<?php

use App\Http\Controllers\Api\GamesApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route protégée → Accessible sur http://127.0.0
Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user()->load('role');
});

// 1. Groupe accessible à TOUS les utilisateurs connectés
Route::get('/games', [GamesApiController::class, 'index']);

Route::middleware(['auth:sanctum'])->group(function () {
    // Vos routes clients (réservations, tables, etc.) viendront ici
    // 2. Sous-groupe protégé uniquement pour les ADMIN
    Route::middleware(['admin'])->group(function () {
        // Vos routes admin (ajout/modification/suppression de jeux, dashboard, etc.) viendront ici
    });
});
