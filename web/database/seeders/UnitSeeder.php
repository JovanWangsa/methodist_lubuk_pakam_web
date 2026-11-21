<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use App\Models\KontenBlok;
use App\Models\KurikulumDimensi;
use App\Models\TahunAjaran;
use App\Models\Unit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data awal empat unit dan halaman Unit Pendidikan dari database/data/unit/{tk,sd,smp,sma,utama}.json.
 * Semua teks disalin dari desain Stitch dan MENUNGGU VALIDASI pihak sekolah.
 *
 * Aman dijalankan ulang: identitas unit diperbarui, tetapi daftar (guru, misi, fasilitas, dst.) hanya diisi
 * bila tabelnya masih kosong untuk unit tersebut, sehingga isian dari dasbor tidak tertimpa.
 * Untuk mengulang dari awal gunakan: php artisan migrate:fresh --seed
 */
class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $tahunAjaran = TahunAjaran::query()->firstOrCreate(
            ['nama' => '2025/2026'],
            ['mulai' => '2025-07-01', 'selesai' => '2026-06-30', 'aktif' => true],
        );

        DB::transaction(function () use ($tahunAjaran) {
            foreach (['tk', 'sd', 'smp', 'sma'] as $kode) {
                $this->isiUnit($this->baca($kode), $tahunAjaran);
            }
            $this->isiUtama($this->baca('utama'));
        });
    }

    /**
     * @param  array<string, mixed>  $d
     */
    private function isiUnit(array $d, TahunAjaran $tahunAjaran): void
    {
        $unit = Unit::query()->updateOrCreate(['kode' => $d['unit']['kode']], $d['unit']);

        $this->isiBila($unit, 'guru', function () use ($unit, $d) {
            foreach ($d['guru'] as $i => $g) {
                $kepala = $g['kepala'] ?? false;
                unset($g['kepala']);
                $guru = $unit->guru()->create($g + ['urutan' => $i + 1]);
                if ($kepala) {
                    $unit->update(['kepala_guru_id' => $guru->id]);
                }
            }
        });

        $this->isiBila($unit, 'statistik', function () use ($unit, $d) {
            foreach ($d['statistik'] as $halaman => $daftar) {
                foreach ($daftar as $i => $s) {
                    $unit->statistik()->create($s + ['halaman' => $halaman, 'urutan' => $i + 1]);
                }
            }
        });

        $this->isiBila($unit, 'program', function () use ($unit, $d) {
            foreach ($d['program'] as $jenis => $daftar) {
                foreach ($daftar as $i => $p) {
                    $unit->program()->create($p + ['jenis' => $jenis, 'urutan' => $i + 1]);
                }
            }
        });

        foreach ([
            'misi' => 'misi', 'fase' => 'fase', 'jadwalOperasional' => 'jadwal_operasional', 'jadwalHarian' => 'jadwal_harian',
            'fasilitas' => 'fasilitas', 'ekstrakurikuler' => 'ekstrakurikuler', 'agenda' => 'agenda',
            'rekapPrestasi' => 'rekap_prestasi', 'prestasi' => 'prestasi', 'testimoni' => 'testimoni', 'galeri' => 'galeri',
            'alumni' => 'alumni',
        ] as $relasi => $kunci) {
            $this->isiBila($unit, $relasi, function () use ($unit, $relasi, $d, $kunci) {
                foreach ($d[$kunci] ?? [] as $i => $baris) {
                    $tambahan = in_array($relasi, ['agenda', 'prestasi'], true) ? [] : ['urutan' => $i + 1];
                    if ($relasi === 'alumni') {
                        $tambahan += ['status' => 'terverifikasi', 'sorot' => true];
                    }
                    $unit->{$relasi}()->create($baris + $tambahan);
                }
            });
        }

        $ppdb = $d['ppdb'] ?? [];
        foreach (['ppdbJalur' => 'jalur', 'ppdbGelombang' => 'gelombang', 'ppdbBiaya' => 'biaya', 'ppdbSyarat' => 'syarat'] as $relasi => $kunci) {
            $this->isiBila($unit, $relasi, function () use ($unit, $relasi, $ppdb, $kunci, $tahunAjaran) {
                foreach ($ppdb[$kunci] ?? [] as $i => $baris) {
                    $tambahan = ['urutan' => $i + 1];
                    if (in_array($kunci, ['gelombang', 'biaya'], true)) {
                        $tambahan['tahun_ajaran_id'] = $tahunAjaran->id;
                    }
                    $unit->{$relasi}()->create($baris + $tambahan);
                }
            });
        }

        foreach ($d['konten'] as $halaman => $data) {
            KontenBlok::query()->firstOrCreate(['kunci' => "unit.{$unit->kode}.{$halaman}"], ['data' => $data]);
        }
    }

    /**
     * @param  array<string, mixed>  $d
     */
    private function isiUtama(array $d): void
    {
        KontenBlok::query()->firstOrCreate(['kunci' => 'unit.utama'], ['data' => $d['konten']]);

        if (! KurikulumDimensi::query()->exists()) {
            $unit = Unit::query()->pluck('id', 'kode');
            foreach ($d['dimensi'] as $i => $baris) {
                $dimensi = KurikulumDimensi::query()->create(['nama' => $baris['nama'], 'urutan' => $i + 1]);
                foreach ($baris['capaian'] as $kode => $isi) {
                    $dimensi->capaian()->create(['unit_id' => $unit[$kode], 'isi' => $isi]);
                }
            }
        }

        if (! Fasilitas::query()->whereNull('unit_id')->exists()) {
            foreach ($d['fasilitas'] as $i => $f) {
                Fasilitas::query()->create($f + ['urutan' => $i + 1]);
            }
        }
    }

    private function isiBila(Unit $unit, string $relasi, \Closure $isi): void
    {
        if (! $unit->{$relasi}()->exists()) {
            $isi();
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function baca(string $nama): array
    {
        return json_decode(file_get_contents(database_path("data/unit/{$nama}.json")), true, flags: JSON_THROW_ON_ERROR);
    }
}
