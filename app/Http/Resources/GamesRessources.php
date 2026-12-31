<?php

namespace App\Http\Resources;

use App\Models\Games;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
/**
 * @mixin Games
 */
class GamesRessources extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */

    public function toArray(Request $request): array
    {
        return [
            'id_games' => $this->id_games,
            'image_url' => $this->image_url ? asset('assets/' . $this->image_url) : null,
            'title' => $this->title,
            'description' => $this->description,
            'category' => $this->category,
            'min_players' => $this->min_players,
            'max_players' => $this->max_players,
            'duration_min' => $this->duration_min,
            'difficulty' => $this->difficulty,
            'status' => $this->status,
            'rule_summary' => $this->rule_summary
        ];
    }
}
