<?php

namespace App\Support;

use App\Models\Setting;

class Tautan
{
    /**
     * Tautan WhatsApp. Tanpa argumen memakai nomor admin dari pengaturan no_admin_wa;
     * halaman unit mengirim nomor unitnya sendiri. Pesan pembuka opsional.
     */
    public static function whatsapp(?string $nomor = null, ?string $pesan = null): string
    {
        $tautan = 'https://wa.me/'.preg_replace('/\D/', '', $nomor ?? Setting::ambil('no_admin_wa', ''));

        return $pesan ? $tautan.'?text='.rawurlencode($pesan) : $tautan;
    }

    /** Nomor 62xxxxxxxxxx ditampilkan sebagai 0812-3456-7890. */
    public static function nomorTampil(?string $nomor = null): string
    {
        $angka = preg_replace('/\D/', '', $nomor ?? Setting::ambil('no_admin_wa', ''));
        if (str_starts_with($angka, '62')) {
            $angka = '0'.substr($angka, 2);
        }

        return implode('-', array_filter([substr($angka, 0, 4), substr($angka, 4, 4), substr($angka, 8)]));
    }

    /** Tautan unduh katalog/brosur PDF dari pengaturan katalog_url. */
    public static function katalog(): string
    {
        return self::alamat(Setting::ambil('katalog_url')) ?? '#';
    }

    /**
     * Tautan panduan pendaftaran online dari pengaturan panduan_daftar_url.
     * Selama belum diisi, tombol diarahkan ke halaman Daftar.
     */
    public static function panduan(): string
    {
        return self::alamat(Setting::ambil('panduan_daftar_url')) ?? route('ppdb.daftar');
    }

    /** File unggahan admin (unggahan/...) dijadikan alamat lengkap; tautan lain dipakai apa adanya. */
    private static function alamat(?string $nilai): ?string
    {
        if (! $nilai) {
            return null;
        }

        return str_starts_with($nilai, 'unggahan/') ? asset($nilai) : $nilai;
    }

    /**
     * Tujuan tombol menurut jenisnya di data konten: daftar, katalog, panduan, atau wa.
     */
    public static function untuk(string $jenis): string
    {
        return match ($jenis) {
            'daftar' => route('ppdb.daftar'),
            'katalog' => self::katalog(),
            'panduan' => self::panduan(),
            'wa' => self::whatsapp(),
            default => '#',
        };
    }
}
