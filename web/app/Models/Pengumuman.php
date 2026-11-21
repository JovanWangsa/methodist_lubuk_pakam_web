<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Pengumuman dasbor untuk siswa dan/atau guru, untuk satu unit atau semua unit.
 */
class Pengumuman extends Model
{
    public const SASARAN = ['semua' => 'Semua', 'siswa' => 'Siswa', 'guru' => 'Guru'];

    protected $table = 'pengumuman';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['penting' => 'boolean', 'terbit_at' => 'datetime', 'berakhir_at' => 'datetime'];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Pengumuman yang sedang terbit untuk peran dan unit tertentu.
     */
    public function scopeUntuk(Builder $query, string $sasaran, ?int $unitId): Builder
    {
        return $query->whereIn('sasaran', ['semua', $sasaran])
            ->where(fn ($q) => $q->whereNull('unit_id')->when($unitId, fn ($q) => $q->orWhere('unit_id', $unitId)))
            ->whereNotNull('terbit_at')->where('terbit_at', '<=', now())
            ->where(fn ($q) => $q->whereNull('berakhir_at')->orWhere('berakhir_at', '>', now()))
            ->orderByDesc('penting')->orderByDesc('terbit_at');
    }
}
