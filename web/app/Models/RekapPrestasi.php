<?php

namespace App\Models;

use App\Models\Concerns\MenghapusCacheKonten;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Jumlah trofi/medali per kategori untuk diagram di halaman Informasi.
 */
class RekapPrestasi extends Model
{
    use MenghapusCacheKonten;

    protected $table = 'rekap_prestasi';

    protected $guarded = ['id'];

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }
}
