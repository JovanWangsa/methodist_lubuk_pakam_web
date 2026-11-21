<?php

namespace App\Models;

use App\Models\Concerns\MenghapusCacheKonten;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Jam masuk-pulang per kelompok kelas.
 */
class JadwalOperasional extends Model
{
    use MenghapusCacheKonten;

    protected $table = 'jadwal_operasional';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'waktu' => 'array',
            'poin' => 'array',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }
}
