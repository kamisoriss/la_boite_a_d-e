<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GamesRessources;
use App\Models\Games;
use Illuminate\Http\Request;

class GamesApiController extends Controller
{
    public function index()
    {
        return GamesRessources::collection(
            Games::orderBy('title', 'asc')->get()
        );
    }
}
