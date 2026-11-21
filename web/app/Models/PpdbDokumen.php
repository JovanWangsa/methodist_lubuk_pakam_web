<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PpdbDokumen extends Model
{
    protected $table = 'ppdb_dokumen';

    protected $guarded = ['id'];

    /** Jenis berkas Langkah 3 PPDB dan namanya. */
    public const NAMA_JENIS = [
        'kk' => 'Kartu Keluarga',
        'akta' => 'Akta Kelahiran',
        'ijazah' => 'Ijazah / SKL',
        'sertifikat' => 'Sertifikat Prestasi',
    ];

    public function pendaftar(): BelongsTo
    {
        return $this->belongsTo(PpdbPendaftar::class, 'pendaftar_id');
    }
}
