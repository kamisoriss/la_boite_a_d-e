<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GamesRessources;
use App\Models\Games;
use Illuminate\Http\Request;

class GamesApiController extends Controller
{
    public function index(Request $request)
    {
        // 1. Validation légère des paramètres de filtre reçus dans l'URL
        $request->validate([
            'search'       => ['nullable', 'string', 'max:100'],
            'category'     => ['nullable', 'string', 'max:100'],
            'players'      => ['nullable', 'integer', 'min:1'],
            'max_duration' => ['nullable', 'integer', 'min:5'],
            'difficulty'   => ['nullable', 'string', 'max:100'],
            'status'       => ['nullable', 'in:AVAILABLE,MAINTENANCE,LOST'],
        ]);

        // 2. Construction dynamique de la requête SQL
        $games = Games::query()
            // Recherche par titre (ILIKE = insensible à la casse sur PostgreSQL)
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('title', 'ilike', '%' . $request->search . '%');
            })
            // Filtre par catégorie exacte
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category', $request->category);
            })
            // Filtre par nombre de joueurs (le nombre choisi doit être compris entre min et max)
            ->when($request->filled('players'), function ($query) use ($request) {
                $players = (int) $request->players;
                $query->where('min_players', '<=', $players)
                    ->where('max_players', '>=', $players);
            })
            // Filtre par durée maximale (jeux dont la durée est inférieure ou égale)
            ->when($request->filled('max_duration'), function ($query) use ($request) {
                $query->where('duration_min', '<=', (int) $request->max_duration);
            })
            // Filtre par difficulté
            ->when($request->filled('difficulty'), function ($query) use ($request) {
                $query->where('difficulty', $request->difficulty);
            })
            // Filtre par disponibilité (ex: AVAILABLE)
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->orderBy('title', 'asc')
            ->get();

        // 3. Transformation via votre Resource
        return GamesRessources::collection($games);
    }
}
