<?php

namespace App\Models;

use App\Models\Concerns\MenghapusCacheKonten;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Komponen biaya PPDB per unit.
 */
class PpdbBiaya extends Model
{
    use MenghapusCacheKonten;

    protected $table = 'ppdb_biaya';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'rincian' => 'array',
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

    public function nominalRupiah(): string
    {
        return $this->nominal === null ? '-' : 'Rp '.number_format($this->nominal, 0, ',', '.');
    }
}
