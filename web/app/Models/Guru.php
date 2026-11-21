<?php

namespace App\Models;

use App\Models\Concerns\MenghapusCacheKonten;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Tenaga pendidik. Bila user_id terisi, guru bisa masuk ke dasbor dengan peran "guru"
 * dan hanya mengelola konten unitnya sendiri.
 */
class Guru extends Model
{
    use MenghapusCacheKonten;

    protected $table = 'guru';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'tampil' => 'boolean',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ekstrakurikuler(): HasMany
    {
        return $this->hasMany(Ekstrakurikuler::class, 'pembina_guru_id');
    }
}
