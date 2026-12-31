<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @mixin Builder
 */
class Role extends Model
{
    protected $connection = 'pgsql';
    protected $table = 'role'; // Mettez 'role' au singulier si votre table PostgreSQL s'appelle 'role'
    protected $primaryKey = 'id_role';
    public $timestamps = false;

    protected $fillable = [
        'role_name',
    ];

    // un rôle est dans plusieurs utilisateurs.
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'id_role', 'id_role');
    }
}
