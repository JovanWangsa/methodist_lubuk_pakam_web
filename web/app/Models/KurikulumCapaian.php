<?php

namespace App\Models;

use App\Models\Concerns\MenghapusCacheKonten;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Isi sel matriks: capaian satu dimensi di satu unit.
 */
class KurikulumCapaian extends Model
{
    use MenghapusCacheKonten;

    protected $table = 'kurikulum_capaian';

    protected $guarded = ['id'];

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function dimensi(): BelongsTo
    {
        return $this->belongsTo(KurikulumDimensi::class, 'dimensi_id');
    }
}
