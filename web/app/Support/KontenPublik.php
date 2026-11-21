<?php

namespace App\Support;

use App\Models\KontenBlok;
use App\Models\Slide;
use App\Models\Unit;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Pintu tunggal untuk konten halaman publik. Semua hasil disimpan di cache dan
 * otomatis dikosongkan setiap kali admin mengubah slide, unit, atau blok konten.
 */
class KontenPublik
{
    /** Lama cache dalam detik (1 jam). */
    public const TTL = 3600;

    public static function slides(string $lokasi): Collection
    {
        return Slide::hydrate(self::ingat("slides.$lokasi", fn () => self::baris(Slide::query()->tampil($lokasi)->get())));
    }

    /**
     * Isi satu blok konten, misalnya blok('beranda.kemitraan').
     *
     * @return array<string, mixed>
     */
    public static function blok(string $kunci): array
    {
        return self::ingat("blok.$kunci", fn () => KontenBlok::query()->where('kunci', $kunci)->value('data') ?? []);
    }

    public static function units(): Collection
    {
        return Unit::hydrate(self::ingat('units', fn () => self::baris(Unit::query()->orderBy('urutan')->get())));
    }

    /**
     * Model disimpan di cache sebagai array biasa, lalu dibentuk ulang dengan hydrate().
     * Laravel 13 menolak membuka objek PHP dari cache (cache.serializable_classes = false)
     * demi keamanan, jadi menyimpan objek model langsung akan gagal saat dibaca ulang.
     *
     * @return list<array<string, mixed>>
     */
    private static function baris(Collection $model): array
    {
        return $model->map(fn ($m) => $m->getAttributes())->values()->all();
    }

    /**
     * Mengosongkan seluruh cache konten dengan menaikkan nomor versinya.
     */
    public static function lupakan(): void
    {
        Cache::forever('konten.versi', self::versi() + 1);
    }

    private static function versi(): int
    {
        return (int) Cache::get('konten.versi', 1);
    }

    /**
     * Hasil kosong tidak disimpan. Bila halaman dibuka saat tabel belum di-seed,
     * isi kosong itu tidak menempel di cache selama satu jam setelah data diisi.
     */
    private static function ingat(string $kunci, \Closure $ambil): mixed
    {
        $kunci = 'konten.v'.self::versi().'.'.$kunci;
        $nilai = Cache::get($kunci);
        if ($nilai !== null) {
            return $nilai;
        }

        $nilai = $ambil();
        if ($nilai !== []) {
            Cache::put($kunci, $nilai, self::TTL);
        }

        return $nilai;
    }
}
