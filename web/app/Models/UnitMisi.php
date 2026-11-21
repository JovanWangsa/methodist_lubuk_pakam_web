<?php

namespace App\Models;

use App\Models\Concerns\MenghapusCacheKonten;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Butir misi unit.
 */
class UnitMisi extends Model
{
    use MenghapusCacheKonten;

    protected $table = 'unit_misi';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'catatan' => 'array',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }
}
