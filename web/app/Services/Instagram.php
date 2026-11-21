<?php

namespace App\Services;

use App\Models\InstagramPost;
use App\Models\InstagramToken;
use App\Support\PengolahGambar;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Sinkron 5 unggahan terbaru akun Instagram sekolah lewat Instagram API with Instagram Login.
 *
 * - Token long-lived (60 hari) ditempel admin dari App Dashboard Meta ke menu Instagram di dasbor,
 *   disimpan terenkripsi (cast "encrypted" di InstagramToken).
 * - Sinkron tiap 30 menit (instagram:sinkron): gambar diunduh, diubah ke WebP, disimpan di
 *   public/unggahan/instagram karena alamat media dari Instagram tidak permanen.
 * - Perpanjangan mingguan (instagram:perpanjang-token): token harus berumur minimal 24 jam dan
 *   belum kedaluwarsa; hasil perpanjangan berlaku 60 hari lagi.
 */
class Instagram
{
    private const FIELD_MEDIA = 'id,caption,media_type,media_url,thumbnail_url,permalink,timestamp,like_count,comments_count';

    /**
     * Memeriksa token ke API dan mengembalikan username akun. Dipakai saat admin menyimpan token baru.
     *
     * @return array{username: ?string, user_id: ?string}
     */
    public function profil(string $token): array
    {
        $data = $this->minta('/me', ['fields' => 'user_id,username', 'access_token' => $token]);

        return ['username' => $data['username'] ?? null, 'user_id' => isset($data['user_id']) ? (string) $data['user_id'] : null];
    }

    /**
     * Mengambil unggahan terbaru, menyimpan gambar lokal, dan menghapus unggahan lama beserta gambarnya.
     * Mengembalikan jumlah unggahan yang tersimpan.
     */
    public function sinkron(): int
    {
        $token = $this->tokenAktif();

        try {
            $data = $this->minta('/me/media', [
                'fields' => self::FIELD_MEDIA,
                'limit' => config('services.instagram.jumlah', 5),
                'access_token' => $token->token,
            ]);

            $disimpan = [];
            foreach (array_slice($data['data'] ?? [], 0, (int) config('services.instagram.jumlah', 5)) as $media) {
                $disimpan[] = $this->simpanMedia($media);
            }

            DB::transaction(function () use ($disimpan) {
                InstagramPost::query()->whereNotIn('id', $disimpan)->get()->each(function (InstagramPost $lama) {
                    PengolahGambar::hapus($lama->gambar_lokal);
                    $lama->delete();
                });
            });

            $token->update(['sinkron_at' => now(), 'galat' => null, 'galat_at' => null]);

            return count($disimpan);
        } catch (RuntimeException $e) {
            $token->update(['galat' => $e->getMessage(), 'galat_at' => now()]);

            throw $e;
        }
    }

    /**
     * Memperpanjang token 60 hari lagi. Dilewati (null) bila token belum berumur 24 jam.
     */
    public function perpanjang(): ?InstagramToken
    {
        $token = $this->tokenAktif();
        if ($token->expires_at && $token->expires_at->isPast()) {
            $pesan = 'Token Instagram sudah kedaluwarsa. Buat token baru di App Dashboard Meta lalu simpan di menu Instagram.';
            $token->update(['galat' => $pesan, 'galat_at' => now()]);

            throw new RuntimeException($pesan);
        }
        if (($token->refreshed_at ?? $token->created_at)->gt(now()->subDay())) {
            return null;
        }

        try {
            $data = $this->minta('/refresh_access_token', ['grant_type' => 'ig_refresh_token', 'access_token' => $token->token], tanpaVersi: true);
            if (empty($data['access_token'])) {
                throw new RuntimeException('Jawaban Instagram tidak berisi token baru.');
            }
        } catch (RuntimeException $e) {
            $token->update(['galat' => 'Perpanjangan token gagal: '.$e->getMessage(), 'galat_at' => now()]);

            throw $e;
        }

        $token->update([
            'token' => $data['access_token'],
            'expires_at' => now()->addSeconds((int) ($data['expires_in'] ?? 60 * 86400)),
            'refreshed_at' => now(),
            'galat' => null,
            'galat_at' => null,
        ]);

        return $token;
    }

    private function tokenAktif(): InstagramToken
    {
        return InstagramToken::aktif() ?? throw new RuntimeException('Akun Instagram belum disambungkan. Simpan token di menu Instagram pada dasbor.');
    }

    /**
     * @param  array<string, mixed>  $media
     */
    private function simpanMedia(array $media): int
    {
        $sumber = ($media['media_type'] ?? '') === 'VIDEO' ? ($media['thumbnail_url'] ?? null) : ($media['media_url'] ?? null);
        $post = InstagramPost::query()->firstOrNew(['ig_media_id' => (string) $media['id']]);

        // Gambar hanya diunduh sekali per unggahan; sinkron berikutnya cukup memperbarui angka.
        if (! $post->gambar_lokal && $sumber) {
            try {
                $berkas = Http::timeout(20)->get($sumber);
                if ($berkas->successful()) {
                    $post->gambar_lokal = PengolahGambar::simpanBiner($berkas->body(), 'instagram', 'ig-'.$media['id']);
                }
            } catch (ConnectionException) {
                // Gambar dicoba lagi pada sinkron berikutnya; kartu sementara memakai kotak abu-abu.
            }
        }

        $post->fill([
            'caption' => $media['caption'] ?? null,
            'media_type' => $media['media_type'] ?? 'IMAGE',
            'permalink' => $media['permalink'] ?? 'https://www.instagram.com/',
            'suka' => $media['like_count'] ?? null,
            'komentar' => $media['comments_count'] ?? null,
            'posted_at' => isset($media['timestamp']) ? Carbon::parse($media['timestamp']) : now(),
        ])->save();

        return $post->id;
    }

    /**
     * @param  array<string, mixed>  $query
     * @return array<string, mixed>
     */
    private function minta(string $jalur, array $query, bool $tanpaVersi = false): array
    {
        $dasar = rtrim((string) config('services.instagram.api'), '/');
        $url = $dasar.($tanpaVersi ? '' : '/'.config('services.instagram.versi')).$jalur;

        try {
            $jawaban = Http::timeout(20)->acceptJson()->get($url, $query);
        } catch (ConnectionException $e) {
            throw new RuntimeException('Tidak bisa menghubungi Instagram: '.self::sensor($e->getMessage()));
        }

        if ($jawaban->failed()) {
            throw new RuntimeException($this->pesanGalat($jawaban));
        }

        return $jawaban->json() ?? [];
    }

    private function pesanGalat(Response $jawaban): string
    {
        $pesan = $jawaban->json('error.message') ?? $jawaban->json('error_message') ?? 'HTTP '.$jawaban->status();

        return 'Instagram menolak permintaan: '.self::sensor((string) $pesan);
    }

    /** Pesan galat bisa memuat URL lengkap; token tidak boleh ikut tersimpan di database atau log. */
    public static function sensor(string $pesan): string
    {
        return (string) preg_replace('/(access_token=)[^&\s"\']+/', '$1***', $pesan);
    }
}
