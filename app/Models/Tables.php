<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin Builder
 */
class Tables extends Model
{
    protected $connection = 'pgsql';
    protected $table = 'tables';
    protected $primaryKey = 'id_tables';
    public $timestamps = false;

    protected $fillable = [
        'name',
        'capacity',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
