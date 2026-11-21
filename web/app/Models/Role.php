<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Peran pengguna dasbor. Kode peran disimpan di users.role.
 */
class Role extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['terbatas_unit' => 'boolean'];
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role', 'kode');
    }
}
