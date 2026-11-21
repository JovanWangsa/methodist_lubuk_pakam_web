<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class PpdbPendaftar extends Model
{
    use Prunable, SoftDeletes;

    protected $table = 'ppdb_pendaftar';

    protected $guarded = ['id'];

    public const DRAF = 'draf';

    public const TERKIRIM = 'terkirim';

    public const DIVERIFIKASI = 'diverifikasi';

    public const DITERIMA = 'diterima';

    public const DITOLAK = 'ditolak';

    /** Label status untuk tampilan dasbor. */
    public const NAMA_STATUS = [
        self::DRAF => 'Draf',
        self::TERKIRIM => 'Terkirim',
        self::DIVERIFIKASI => 'Diverifikasi',
        self::DITERIMA => 'Diterima',
        self::DITOLAK => 'Ditolak',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'submitted_at' => 'datetime',
            'diverifikasi_at' => 'datetime',
        ];
    }

    /**
     * Draf yang tidak dilanjutkan selama 7 hari dihapus permanen (php artisan model:prune, dijadwalkan harian).
     */
    public function prunable(): Builder
    {
        return static::withTrashed()->where('status', self::DRAF)->where('updated_at', '<', now()->subDays(7));
    }

    /** Berkas dokumen ikut dihapus bersama draf. */
    protected function pruning(): void
    {
        Storage::disk('local')->deleteDirectory('ppdb/'.$this->token);
    }

    public function namaLengkap(): string
    {
        return trim($this->nama_depan.' '.$this->nama_belakang);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function gelombang(): BelongsTo
    {
        return $this->belongsTo(PpdbGelombang::class, 'gelombang_id');
    }

    public function jalur(): BelongsTo
    {
        return $this->belongsTo(PpdbJalur::class, 'jalur_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orangTua(): HasMany
    {
        return $this->hasMany(PpdbOrangTua::class, 'pendaftar_id');
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(PpdbDokumen::class, 'pendaftar_id');
    }
}
