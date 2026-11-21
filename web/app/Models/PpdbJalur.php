<?php

namespace App\Models;

use App\Models\Concerns\MenghapusCacheKonten;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Jalur pendaftaran PPDB per unit.
 */
class PpdbJalur extends Model
{
    use MenghapusCacheKonten;

    protected $table = 'ppdb_jalur';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'poin' => 'array',
            'aktif' => 'boolean',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function pendaftar(): HasMany
    {
        return $this->hasMany(PpdbPendaftar::class, 'jalur_id');
    }
}
