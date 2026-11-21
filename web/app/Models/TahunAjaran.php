<?php

namespace App\Models;

use App\Models\Concerns\MenghapusCacheKonten;
use Illuminate\Database\Eloquent\Model;

/**
 * Tahun ajaran. Gunakan TahunAjaran::aktif() untuk yang sedang berjalan.
 */
class TahunAjaran extends Model
{
    use MenghapusCacheKonten;

    protected $table = 'tahun_ajaran';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'mulai' => 'date',
            'selesai' => 'date',
            'aktif' => 'boolean',
        ];
    }

    public static function aktif(): ?self
    {
        return static::query()->where('aktif', true)->first();
    }
}
