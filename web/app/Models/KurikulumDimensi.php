<?php

namespace App\Models;

use App\Models\Concerns\MenghapusCacheKonten;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Baris matriks kontinum kurikulum.
 */
class KurikulumDimensi extends Model
{
    use MenghapusCacheKonten;

    protected $table = 'kurikulum_dimensi';

    protected $guarded = ['id'];

    public function capaian(): HasMany
    {
        return $this->hasMany(KurikulumCapaian::class, 'dimensi_id');
    }
}
