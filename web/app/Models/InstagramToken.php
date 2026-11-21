<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Token akses Instagram (Sprint 4). Disimpan terenkripsi dengan APP_KEY Laravel lewat cast
 * 'encrypted', jadi isi kolom token di database tidak bisa dibaca langsung.
 */
class InstagramToken extends Model
{
    protected $table = 'instagram_token';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'token' => 'encrypted',
            'expires_at' => 'datetime',
            'refreshed_at' => 'datetime',
        ];
    }
}
