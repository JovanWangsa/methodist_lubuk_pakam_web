<?php

namespace Tests\Feature;

use App\Models\Alumni;
use App\Models\PpdbPendaftar;
use App\Models\Unit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UnitPendidikanTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_halaman_unit_pendidikan_mengelompokkan_empat_unit_menuju_home_unit(): void
    {
        $respon = $this->get('/unit-pendidikan')->assertOk()
            ->assertSee('Matriks Kontinum Kurikulum Antar Jenjang')
            ->assertSee('English Phonics, Kosakata Tematik, Percakapan Dasar');

        foreach (['tk', 'sd', 'smp', 'sma'] as $kode) {
            $respon->assertSee('href="'.route('unit.home', $kode).'"', false)
                ->assertSee('Masuk ke Unit '.strtoupper($kode));
        }
    }

    public function test_empat_halaman_tiap_unit_terbuka_dengan_tombol_kembali(): void
    {
        foreach (['tk', 'sd', 'smp', 'sma'] as $kode) {
            foreach (['', '/profil', '/informasi', '/ppdb'] as $halaman) {
                $this->get("/unit-pendidikan/{$kode}{$halaman}")->assertOk()
                    ->assertSee('href="'.route('unit.index').'"', false)
                    ->assertSee('PPDB Khusus '.strtoupper($kode));
            }
        }
    }

    public function test_alumni_hanya_untuk_sma_dan_terletak_setelah_informasi(): void
    {
        $html = $this->get('/unit-pendidikan/sma')->assertOk()->getContent();
        $this->assertLessThan(strpos($html, 'PPDB Khusus SMA'), strpos($html, 'Alumni SMA'));
        $this->assertLessThan(strpos($html, 'Alumni SMA'), strpos($html, 'Informasi SMA'));

        $this->get('/unit-pendidikan/sd')->assertDontSee('Alumni SD');
        $this->get('/unit-pendidikan/tk/alumni')->assertNotFound();
        $this->get('/unit-pendidikan/sma/alumni')->assertOk()->assertSee('dr. Kevin Jonathan, Sp.JP');
    }

    public function test_profil_memuat_identitas_visi_misi_sambutan_guru_dan_kurikulum(): void
    {
        $this->get('/unit-pendidikan/sd/profil')->assertOk()
            ->assertSee('NPSN 10200845')
            ->assertSee('Visi &amp; 5 Misi Strategis SD', false)
            ->assertSee('Misi 05')
            ->assertSee('Kurikulum Merdeka Plus SD Methodist')
            ->assertSee('Jajaran Guru &amp; Pendidik Berdedikasi', false)
            ->assertSee('Jonathan Siregar, M.Pd.');
    }

    public function test_informasi_menghitung_diagram_prestasi_dari_rekap(): void
    {
        $this->get('/unit-pendidikan/sd/informasi')->assertOk()
            ->assertSee('>142<', false)
            ->assertSee('45%')->assertSee('30%')->assertSee('25%')
            ->assertSee('stroke-dasharray="107.4 238.7"', false);

        // TK belum punya ekstrakurikuler & rekap prestasi: bagiannya disembunyikan, bukan kosong.
        $this->get('/unit-pendidikan/tk/informasi')->assertOk()
            ->assertDontSee('Trofi &amp; Medali', false)
            ->assertDontSee('id="ekskul-jadwal"', false);
    }

    public function test_halaman_ppdb_tanpa_banner_dan_kotak_mengambang(): void
    {
        foreach (['/unit-pendidikan/sd/ppdb', '/daftar'] as $url) {
            $this->get($url)->assertOk()
                ->assertDontSee('aria-label="Informasi PPDB"', false)
                ->assertDontSee('Bergabunglah Bersama Keluarga Besar Methodist Lubuk Pakam');
        }

        $this->get('/unit-pendidikan/sd/informasi')->assertSee('aria-label="Informasi PPDB"', false);
    }

    public function test_ppdb_unit_mengunci_jenjang_dan_utama_membebaskan(): void
    {
        $this->get('/unit-pendidikan/smp/ppdb')
            ->assertSee('name="unit_terkunci" type="hidden" value="smp"', false)
            ->assertSee('disabled aria-describedby="jenjang-terkunci"', false);

        $this->get('/daftar')
            ->assertDontSee('unit_terkunci')
            ->assertSee('name="naik_ke_kelas" required', false);
    }

    public function test_alur_pendaftaran_tiga_langkah_dari_halaman_unit(): void
    {
        Storage::fake('local');
        $sd = Unit::query()->where('kode', 'sd')->first();
        $jalur = $sd->ppdbJalur()->first();

        // Jenjang dimanipulasi menjadi SMA, tetapi halaman SD mengunci ke SD.
        $this->from('/unit-pendidikan/sd/ppdb')->post('/daftar/langkah-1', $this->isianLangkah1([
            'unit_terkunci' => 'sd', 'naik_ke_kelas' => 'sma', 'jalur_id' => $jalur->id,
        ]))->assertRedirect('/daftar/langkah-2');

        $pendaftar = PpdbPendaftar::query()->sole();
        $this->assertSame('sd', $pendaftar->naik_ke_kelas);
        $this->assertSame('unit', $pendaftar->sumber);
        $this->assertSame(PpdbPendaftar::DRAF, $pendaftar->status);

        // Langkah 3 belum bisa dibuka sebelum data orang tua diisi.
        $this->get('/daftar/langkah-3')->assertRedirect('/daftar/langkah-2');

        $this->post('/daftar/langkah-2', [
            'ayah' => ['nama' => 'Budi', 'pekerjaan' => 'Wiraswasta', 'rentang_penghasilan' => '5_10', 'no_hp' => '081234567890'],
            'ibu' => ['nama' => 'Sari', 'pekerjaan' => 'Guru', 'rentang_penghasilan' => '2_5', 'no_hp' => '081234567891'],
            'alamat_sama' => '1',
        ])->assertRedirect('/daftar/langkah-3');
        $this->assertSame('Jl. Gereja No. 1', $pendaftar->orangTua()->where('hubungan', 'ayah')->value('alamat'));

        $this->post('/daftar/langkah-3', [
            'kk' => UploadedFile::fake()->create('kk.pdf', 300, 'application/pdf'),
            'akta' => UploadedFile::fake()->image('akta.jpg'),
            'setuju' => '1',
        ])->assertRedirect('/daftar/selesai');

        $pendaftar->refresh();
        $this->assertSame(PpdbPendaftar::TERKIRIM, $pendaftar->status);
        $this->assertSame('PPDB-2026-SD-0001', $pendaftar->no_pendaftaran);
        $this->assertCount(2, $pendaftar->dokumen);
        Storage::disk('local')->assertExists($pendaftar->dokumen->first()->path);

        $this->get('/daftar/selesai')->assertOk()->assertSee('PPDB-2026-SD-0001');
        // Sesi draf sudah ditutup.
        $this->get('/daftar/langkah-2')->assertRedirect('/daftar');
    }

    public function test_langkah1_menolak_data_tidak_valid_dan_jalur_jenjang_lain(): void
    {
        $this->from('/daftar')->post('/daftar/langkah-1', $this->isianLangkah1([
            'email' => 'bukan-email', 'no_hp' => '12345', 'tinggi_cm' => 300,
            'tanggal_lahir' => now()->addDay()->format('Y-m-d'), 'tinggal_bersama' => 'lainnya',
        ]))->assertRedirect('/daftar')
            ->assertSessionHasErrors(['email', 'no_hp', 'tinggi_cm', 'tanggal_lahir', 'tinggal_bersama_ket']);

        $jalurSma = Unit::query()->where('kode', 'sma')->first()->ppdbJalur()->first();
        $this->from('/daftar')->post('/daftar/langkah-1', $this->isianLangkah1(['naik_ke_kelas' => 'tk', 'jalur_id' => $jalurSma->id]))
            ->assertSessionHasErrors('jalur_id');

        $this->assertSame(0, PpdbPendaftar::query()->count());
    }

    public function test_wali_wajib_bila_tinggal_bersama_wali(): void
    {
        $jalur = Unit::query()->where('kode', 'tk')->first()->ppdbJalur()->first();
        $this->post('/daftar/langkah-1', $this->isianLangkah1(['naik_ke_kelas' => 'tk', 'jalur_id' => $jalur->id, 'tinggal_bersama' => 'wali']));

        $this->from('/daftar/langkah-2')->post('/daftar/langkah-2', [
            'ayah' => ['nama' => 'Budi', 'pekerjaan' => 'Petani', 'rentang_penghasilan' => 'lt_2', 'no_hp' => '081234567890'],
            'ibu' => ['nama' => 'Sari', 'pekerjaan' => 'IRT', 'rentang_penghasilan' => 'tidak_ada', 'no_hp' => '081234567891'],
        ])->assertSessionHasErrors(['wali.nama', 'wali.no_hp']);
    }

    public function test_draf_lebih_dari_tujuh_hari_dipangkas(): void
    {
        $jalur = Unit::query()->where('kode', 'sd')->first()->ppdbJalur()->first();
        $this->post('/daftar/langkah-1', $this->isianLangkah1(['naik_ke_kelas' => 'sd', 'jalur_id' => $jalur->id]));
        PpdbPendaftar::query()->update(['updated_at' => now()->subDays(8)]);

        $this->artisan('model:prune', ['--model' => [PpdbPendaftar::class]])->assertSuccessful();

        $this->assertSame(0, PpdbPendaftar::withTrashed()->count());
    }

    public function test_sensus_alumni_tersimpan_menunggu_verifikasi(): void
    {
        $this->post('/unit-pendidikan/sma/alumni', [
            'nama' => 'Andi Lubis, S.T.', 'angkatan' => 2015, 'kampus_pekerjaan' => 'Insinyur - PT PLN',
            'kota' => 'Medan', 'email' => 'andi@contoh.id', 'no_hp' => '081298765432', 'bersedia_mentor' => '1',
        ])->assertRedirect(route('unit.alumni', 'sma').'#form-sensus')->assertSessionHas('sensus_berhasil');

        $alumni = Alumni::query()->where('nama', 'Andi Lubis, S.T.')->sole();
        $this->assertSame(Alumni::MENUNGGU, $alumni->status);
        $this->assertTrue($alumni->bersedia_mentor);
        $this->assertFalse($alumni->langganan_buletin);

        // Belum diverifikasi admin: tidak tampil di halaman publik.
        $this->get('/unit-pendidikan/sma/alumni')->assertDontSee('Andi Lubis');
    }

    /**
     * @param  array<string, mixed>  $ubah
     * @return array<string, mixed>
     */
    private function isianLangkah1(array $ubah = []): array
    {
        return $ubah + [
            'email' => 'ortu@contoh.id',
            'nama_depan' => 'Samuel',
            'nama_belakang' => 'Sinaga',
            'tempat_lahir' => 'Lubuk Pakam',
            'tanggal_lahir' => now()->subYears(7)->format('Y-m-d'),
            'alamat' => 'Jl. Gereja No. 1',
            'no_hp' => '081234567890',
            'golongan_darah' => 'O',
            'tinggi_cm' => 120,
            'berat_kg' => 25,
            'tinggal_bersama' => 'orang_tua',
            'naik_ke_kelas' => 'sd',
            'jalur_id' => 1,
            'asal_sekolah' => 'TK Methodist',
        ];
    }
}
