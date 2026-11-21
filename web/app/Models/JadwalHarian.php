<?php

namespace App\Models;

use App\Models\Concerns\MenghapusCacheKonten;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Alur kegiatan harian siswa.
 */
class JadwalHarian extends Model
{
    use MenghapusCacheKonten;

    protected $table = 'jadwal_harian';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'sorot' => 'boolean',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }
}
