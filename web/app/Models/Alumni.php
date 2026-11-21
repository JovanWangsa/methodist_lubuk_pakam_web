<?php

namespace App\Models;

use App\Models\Concerns\MenghapusCacheKonten;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Data alumni. Baris dari formulir sensus masuk dengan status "menunggu" dan baru
 * tampil di halaman publik setelah diverifikasi dan ditandai sorot oleh admin.
 */
class Alumni extends Model
{
    use MenghapusCacheKonten;

    public const MENUNGGU = 'menunggu';

    public const TERVERIFIKASI = 'terverifikasi';

    public const DITOLAK = 'ditolak';

    protected $table = 'alumni';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'bersedia_mentor' => 'boolean',
            'langganan_buletin' => 'boolean',
            'sorot' => 'boolean',
        ];
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }
}
