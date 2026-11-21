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
        // Halaman induk hanya hero dan 4 kotak unit, lalu banner PPDB umum.
        $respon = $this->get('/unit-pendidikan')->assertOk()
            ->assertDontSee('Matriks Kontinum Kurikulum Antar Jenjang')
            ->assertSee('Bergabunglah Bersama Keluarga Besar Methodist Lubuk Pakam');

        foreach (['tk', 'sd', 'smp', 'sma'] as $kode) {
            $respon->assertSee('href="'.route('unit.home', $kode).'"', false)
                ->assertSee('Masuk ke Unit '.strtoupper($kode));
        }
    }

    public function test_halaman_unit_tanpa_banner_ppdb_khusus_unit_di_bawah(): void
    {
        foreach (['', '/profil', '/informasi'] as $halaman) {
            $this->get("/unit-pendidikan/sd{$halaman}")->assertOk()
                ->assertDontSee('Komponen PPDB Bawah Terpadu Khusus Unit', false)
                ->assertDontSee('PPDB Conversion Section Unit', false)
                ->assertDontSee('<!-- CTA PPDB Unit -->', false)
                ->assertSee('Bergabunglah Bersama Keluarga Besar Methodist Lubuk Pakam');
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

        // Jenjang dimanipulasi menjadi SMA, tetapi halaman SD mengunci ke SD.
        // Nomor HP diketik seperti di kotak "+62" (tanpa 0 di depan).
        $this->from('/unit-pendidikan/sd/ppdb')->post('/daftar/langkah-1', $this->isianLangkah1([
            'unit_terkunci' => 'sd', 'naik_ke_kelas' => 'sma', 'no_hp' => '812-3456-7890',
        ]))->assertRedirect('/daftar/langkah-2');

        $pendaftar = PpdbPendaftar::query()->sole();
        $this->assertSame('sd', $pendaftar->naik_ke_kelas);
        $this->assertSame('unit', $pendaftar->sumber);
        $this->assertSame('081234567890', $pendaftar->no_hp);
        $this->assertNull($pendaftar->jalur_id);
        $this->assertSame(PpdbPendaftar::DRAF, $pendaftar->status);

        // Langkah 3 belum bisa dibuka sebelum data orang tua diisi.
        $this->get('/daftar/langkah-3')->assertRedirect('/daftar/langkah-2');
        $this->get('/daftar/langkah-2')->assertOk()->assertSee('REG-2026-'.str_pad((string) $pendaftar->id, 5, '0', STR_PAD_LEFT))
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);

        $this->post('/daftar/langkah-2', $this->isianLangkah2())->assertRedirect('/daftar/langkah-3');
        $this->assertSame('Jl. Gereja No. 1', $pendaftar->orangTua()->where('hubungan', 'ayah')->value('alamat'));
        $this->assertSame('081298765432', $pendaftar->orangTua()->where('hubungan', 'ibu')->value('no_hp'));
        $this->assertFalse($pendaftar->orangTua()->where('hubungan', 'wali')->exists());

        // Satu pernyataan belum dicentang: ditolak.
        $this->from('/daftar/langkah-3')->post('/daftar/langkah-3', [
            'kk' => UploadedFile::fake()->create('kk.pdf', 300, 'application/pdf'),
            'akta' => UploadedFile::fake()->image('akta.jpg'),
            'setuju_data' => '1',
        ])->assertSessionHasErrors('setuju_tata_tertib');
        // Berkas yang valid tetap tersimpan, jadi tidak perlu dipilih ulang.
        $this->assertEqualsCanonicalizing(['kk', 'akta'], $pendaftar->dokumen()->pluck('jenis')->all());
        $this->get('/daftar/langkah-3')->assertSee('Sudah Diunggah')->assertSee('Lengkap (100%)');

        $this->post('/daftar/langkah-3', [
            'kk' => UploadedFile::fake()->create('kk.pdf', 4500, 'application/pdf'),
            'sertifikat' => UploadedFile::fake()->create('piagam.pdf', 200, 'application/pdf'),
            'setuju_data' => '1',
            'setuju_tata_tertib' => '1',
        ])->assertRedirect('/daftar/selesai');

        $pendaftar->refresh();
        $this->assertSame(PpdbPendaftar::TERKIRIM, $pendaftar->status);
        $this->assertSame('PPDB-2026-SD-0001', $pendaftar->no_pendaftaran);
        $this->assertNotNull($pendaftar->pernyataan_at);
        $this->assertEqualsCanonicalizing(['kk', 'akta', 'sertifikat'], $pendaftar->dokumen->pluck('jenis')->all());
        $this->assertSame(4500 * 1024, $pendaftar->dokumen->firstWhere('jenis', 'kk')->ukuran);
        Storage::disk('local')->assertExists($pendaftar->dokumen->first()->path);

        $this->get('/daftar/selesai')->assertOk()->assertSee('PPDB-2026-SD-0001')->assertSee('Selamat Datang di Keluarga Methodist!');
        // Sesi draf sudah ditutup.
        $this->get('/daftar/langkah-2')->assertRedirect('/daftar');
    }

    public function test_isian_ppdb_unit_sama_dengan_langkah1_umum(): void
    {
        $isian = ['email', 'nama_depan', 'nama_belakang', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'no_hp',
            'golongan_darah', 'tinggi_cm', 'berat_kg', 'tinggal_bersama', 'asal_sekolah'];

        $umum = $this->get('/daftar')->assertOk()->assertSee('Formulir Pendaftaran Siswa Baru')
            ->assertSee('name="naik_ke_kelas" required', false)->assertDontSee('name="jalur_id"', false);
        $unit = $this->get('/unit-pendidikan/smp/ppdb')->assertOk()
            ->assertSee('id="naik_ke_kelas"  disabled', false)
            ->assertSee('<input name="naik_ke_kelas" type="hidden" value="smp"/>', false);

        foreach ($isian as $nama) {
            $umum->assertSee('name="'.$nama.'"', false);
            $unit->assertSee('name="'.$nama.'"', false);
        }
    }

    public function test_langkah1_menolak_data_tidak_valid(): void
    {
        $this->from('/daftar')->post('/daftar/langkah-1', $this->isianLangkah1([
            'email' => 'bukan-email', 'no_hp' => '12345', 'tinggi_cm' => 300, 'nama_belakang' => '',
            'tanggal_lahir' => now()->addDay()->format('Y-m-d'), 'asal_sekolah' => '', 'naik_ke_kelas' => 'kuliah',
        ]))->assertRedirect('/daftar')
            ->assertSessionHasErrors(['email', 'no_hp', 'tinggi_cm', 'tanggal_lahir', 'nama_belakang', 'asal_sekolah', 'naik_ke_kelas']);

        $this->assertSame(0, PpdbPendaftar::query()->count());
    }

    public function test_wali_wajib_bila_tinggal_bersama_wali(): void
    {
        $this->post('/daftar/langkah-1', $this->isianLangkah1(['naik_ke_kelas' => 'tk', 'tinggal_bersama' => 'wali']));

        $this->get('/daftar/langkah-2')->assertSee('Bagian ini wajib karena di Langkah 1 dipilih tinggal bersama wali.');
        $this->from('/daftar/langkah-2')->post('/daftar/langkah-2', $this->isianLangkah2())
            ->assertSessionHasErrors(['wali.nama', 'wali.hubungan_keluarga', 'wali.no_hp'])
            ->assertSessionDoesntHaveErrors(['ayah.nama', 'ibu.pekerjaan']);

        $this->post('/daftar/langkah-2', $this->isianLangkah2([
            'wali' => ['nama' => 'Opung Doli', 'hubungan_keluarga' => 'kakek_nenek', 'no_hp' => '852-1234-5678'],
        ]))->assertRedirect('/daftar/langkah-3');
        $this->assertSame('kakek_nenek', PpdbPendaftar::query()->sole()->orangTua()->where('hubungan', 'wali')->value('hubungan_keluarga'));
    }

    public function test_pekerjaan_dan_penghasilan_harus_dari_pilihan_desain(): void
    {
        $this->post('/daftar/langkah-1', $this->isianLangkah1());

        $this->from('/daftar/langkah-2')->post('/daftar/langkah-2', $this->isianLangkah2([
            'ayah' => ['nama' => 'Budi', 'alamat' => 'Jl. A', 'pekerjaan' => 'Petani', 'rentang_penghasilan' => 'tidak_ada', 'no_hp' => '81234567890'],
        ]))->assertSessionHasErrors(['ayah.pekerjaan', 'ayah.rentang_penghasilan']);
    }

    public function test_draf_lebih_dari_tujuh_hari_dipangkas(): void
    {
        $this->post('/daftar/langkah-1', $this->isianLangkah1(['naik_ke_kelas' => 'sd']));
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
            'asal_sekolah' => 'TK Methodist',
        ];
    }

    private function isianLangkah2(array $ubah = []): array
    {
        return $ubah + [
            'ayah' => ['nama' => 'Budi Sinaga', 'alamat' => 'Jl. Gereja No. 1', 'pekerjaan' => 'Wiraswasta / Pemilik Usaha', 'rentang_penghasilan' => '3_7', 'no_hp' => '812-3456-7890'],
            'ibu' => ['nama' => 'Sari Tambunan', 'alamat' => 'Jl. Gereja No. 1', 'pekerjaan' => 'Ibu Rumah Tangga (IRT)', 'rentang_penghasilan' => 'tidak_ada', 'no_hp' => '+62 812-9876-5432'],
        ];
    }
}
