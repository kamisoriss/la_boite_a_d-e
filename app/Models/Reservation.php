<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin Builder
 */
class Reservation extends Model
{
    protected $connection = 'pgsql';
    protected $table = 'reservation';
    protected $primaryKey = 'id_reservation';
    public $timestamps = false;

    protected $fillable = [
        'reservation_date',
        'time_slot_start_at',
        'time_slot_end_at',
        'participants',
        'status',
        'id_tables',
        'id_users',
    ];

    // Relations pratiques pour la suite
    public function table(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Tables::class, 'id_tables', 'id_tables');
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'id_users', 'id_users');
    }
}
