<?php

namespace App\Models;

use App\Models\Concerns\MenghapusCacheKonten;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Ekstrakurikuler dengan jadwal dan guru pembina.
 */
class Ekstrakurikuler extends Model
{
    use MenghapusCacheKonten;

    protected $table = 'ekstrakurikuler';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'wajib' => 'boolean',
            'tampil' => 'boolean',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function pembina(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'pembina_guru_id');
    }
}
