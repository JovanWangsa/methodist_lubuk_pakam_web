<?php

namespace App\Models;

use App\Models\Concerns\MenghapusCacheKonten;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Dokumen persyaratan PPDB per unit.
 */
class PpdbSyaratDokumen extends Model
{
    use MenghapusCacheKonten;

    protected $table = 'ppdb_syarat_dokumen';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'wajib' => 'boolean',
            'khusus' => 'boolean',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }
}
