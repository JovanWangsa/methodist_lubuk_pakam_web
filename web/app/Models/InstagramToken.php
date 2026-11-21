<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Token akses Instagram (Sprint 4). Disimpan terenkripsi dengan APP_KEY Laravel lewat cast
 * 'encrypted', jadi isi kolom token di database tidak bisa dibaca langsung.
 */
class InstagramToken extends Model
{
    /** Token terbaru (hanya satu akun sekolah yang disambungkan). */
    public static function aktif(): ?self
    {
        return static::query()->latest('id')->first();
    }

    /** Sisa hari sebelum token kedaluwarsa, atau null bila tanggalnya tidak diketahui. */
    public function sisaHari(): ?int
    {
        return $this->expires_at ? (int) floor(now()->diffInDays($this->expires_at, false)) : null;
    }

    protected $table = 'instagram_token';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'token' => 'encrypted',
            'expires_at' => 'datetime',
            'refreshed_at' => 'datetime',
            'sinkron_at' => 'datetime',
            'galat_at' => 'datetime',
        ];
    }
}
