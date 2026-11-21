<?php

namespace App\Models;

use App\Models\Concerns\MenghapusCacheKonten;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Fasilitas unit atau kampus bersama (unit_id kosong).
 */
class Fasilitas extends Model
{
    use MenghapusCacheKonten;

    protected $table = 'fasilitas';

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
}
