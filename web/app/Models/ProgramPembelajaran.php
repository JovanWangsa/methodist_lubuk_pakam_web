<?php

namespace App\Models;

use App\Models\Concerns\MenghapusCacheKonten;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Sorotan pembelajaran (Home) dan pilar kurikulum (Profil).
 */
class ProgramPembelajaran extends Model
{
    use MenghapusCacheKonten;

    protected $table = 'program_pembelajaran';

    protected $guarded = ['id'];

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public const SOROTAN = 'sorotan';

    public const KURIKULUM = 'kurikulum';
}
