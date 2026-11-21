<?php

namespace App\Models;

use App\Models\Concerns\MenghapusCacheKonten;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Gelombang pendaftaran per unit dan tahun ajaran.
 */
class PpdbGelombang extends Model
{
    use MenghapusCacheKonten;

    protected $table = 'ppdb_gelombang';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'mulai' => 'date',
            'selesai' => 'date',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function sedangBerjalan(): bool
    {
        return now()->between($this->mulai->startOfDay(), $this->selesai->endOfDay());
    }
}
