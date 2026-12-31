<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
/**
 * @property string $title
 * @property string|null $description
 * @property string $category
 * @property int $min_players
 * @property int $max_players
 * @property int $duration_min
 * @property string $difficulty
 * @property string $status
 * @property int $id_games
 * @property string|null $image_url
 * @property string|null $rule_summary
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Games newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Games newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Games query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Games whereCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Games whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Games whereDifficulty($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Games whereDurationMin($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Games whereIdGames($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Games whereImageUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Games whereMaxPlayers($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Games whereMinPlayers($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Games whereRuleSummary($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Games whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Games whereTitle($value)
 * @mixin \Eloquent
 */
class Games extends Model
{
    protected $connection = 'pgsql';
    protected $table = 'games';
    protected $primaryKey = 'id_games';
    public $timestamps = false;
    public function games(): Collection
    {
        return $this->select([
            'id_games',
            'image_url',
            'title',
            'description',
            'category',
            'min_players','max_players',
            'duration_min','difficulty',
            'status',
            'rule_summary'])->get();
    }
}
