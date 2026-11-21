<?php

namespace App\Models;

use App\Models\Concerns\MenghapusCacheKonten;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Tahapan/fase kelas unit.
 */
class FasePembelajaran extends Model
{
    use MenghapusCacheKonten;

    protected $table = 'fase_pembelajaran';

    protected $guarded = ['id'];

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }
}
