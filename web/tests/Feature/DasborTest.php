<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\JadwalOperasional;
use App\Models\Pengumuman;
use App\Models\PpdbPendaftar;
use App\Models\Unit;
use App\Models\User;
use App\Notifications\AturUlangPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Dasbor berperan: admin, guru (terbatas unitnya), siswa (status PPDB), modul data umum, dan PPDB admin.
 */
class DasborTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function akun(string $peran, ?string $unit = null): User
    {
        return User::factory()->create([
            'role' => $peran, 'is_active' => true,
            'unit_id' => $unit ? Unit::query()->where('kode', $unit)->value('id') : null,
        ]);
    }

    private function pendaftarTerkirim(string $unit = 'sd', array $atribut = []): PpdbPendaftar
    {
        $u = Unit::query()->where('kode', $unit)->first();

        return PpdbPendaftar::query()->create($atribut + [
            'token' => (string) Str::uuid(), 'unit_id' => $u->id, 'naik_ke_kelas' => $unit, 'jalur_id' => $u->ppdbJalur()->value('id'),
            'email' => 'calon@contoh.id', 'nama_depan' => 'Samuel', 'nama_belakang' => 'Sinaga', 'tempat_lahir' => 'Lubuk Pakam',
            'tanggal_lahir' => '2018-05-01', 'alamat' => 'Jl. Gereja', 'no_hp' => '081234567890', 'tinggal_bersama' => 'orang_tua',
            'status' => PpdbPendaftar::TERKIRIM, 'no_pendaftaran' => 'PPDB-2026-'.strtoupper($unit).'-0001', 'submitted_at' => now(), 'langkah' => 3,
        ]);
    }

    public function test_dasbor_berbeda_per_peran_dan_menu_disaring_izin(): void
    {
        $this->actingAs($this->akun(User::ROLE_SUPER_ADMIN))->get('/admin')->assertOk()
            ->assertSee('Pendaftaran 30 hari terakhir')->assertSee('Peran &amp; Izin', false)->assertDontSee('Status Pendaftaran');

        $this->actingAs($this->akun(User::ROLE_ADMIN_PPDB))->get('/admin')->assertOk()
            ->assertSee('Pendaftar')->assertDontSee('Konten Sekolah')->assertDontSee('Data Unit');

        $this->actingAs($this->akun(User::ROLE_GURU, 'sd'))->get('/admin')->assertOk()
            ->assertSee('Dasbor Guru')->assertSee('SD Methodist Lubuk Pakam')->assertDontSee('Pendaftar PPDB');

        $this->actingAs($this->akun(User::ROLE_SISWA, 'sd'))->get('/admin')->assertOk()
            ->assertSee('Dasbor Siswa')->assertSee('Status Pendaftaran')->assertDontSee('Data Unit');
    }

    public function test_pembatasan_akses_rute(): void
    {
        $guru = $this->akun(User::ROLE_GURU, 'sd');
        $this->actingAs($guru)->get('/admin/ppdb')->assertForbidden();
        $this->actingAs($guru)->get('/admin/pengguna')->assertForbidden();
        $this->actingAs($guru)->get('/admin/slide')->assertForbidden();
        $this->actingAs($guru)->get('/admin/data/ppdb_jalur')->assertForbidden();
        $this->actingAs($guru)->get('/admin/data/guru')->assertOk();

        $siswa = $this->akun(User::ROLE_SISWA, 'sd');
        $this->actingAs($siswa)->get('/admin/data/guru')->assertForbidden();
        $this->actingAs($siswa)->get('/admin/unit')->assertForbidden();
        $this->actingAs($siswa)->get('/admin/status-pendaftaran')->assertOk();

        $this->actingAs($this->akun(User::ROLE_ADMIN_KONTEN))->get('/admin/status-pendaftaran')->assertForbidden();
        $this->actingAs($this->akun(User::ROLE_ADMIN_KONTEN))->get('/admin/ppdb')->assertForbidden();
    }

    public function test_guru_hanya_melihat_dan_mengubah_data_unitnya(): void
    {
        $guru = $this->akun(User::ROLE_GURU, 'sd');
        $guruTk = Guru::query()->whereHas('unit', fn ($q) => $q->where('kode', 'tk'))->first();
        $guruSd = Guru::query()->whereHas('unit', fn ($q) => $q->where('kode', 'sd'))->first();

        $this->actingAs($guru)->get('/admin/data/guru')->assertOk()->assertSee($guruSd->nama)->assertDontSee($guruTk->nama);
        $this->actingAs($guru)->get("/admin/data/guru/{$guruTk->id}/ubah")->assertNotFound();
        $this->actingAs($guru)->put("/admin/data/guru/{$guruTk->id}", ['nama' => 'X', 'jabatan' => 'Y'])->assertNotFound();
        $this->actingAs($guru)->delete("/admin/data/guru/{$guruTk->id}")->assertNotFound();

        // Unit dikunci ke unit guru walau isian dimanipulasi ke unit lain.
        $tk = Unit::query()->where('kode', 'tk')->value('id');
        $this->actingAs($guru)->post('/admin/data/misi', ['unit_id' => $tk, 'judul' => 'Misi Baru', 'deskripsi' => 'Isi'])
            ->assertSessionHasErrors('unit_id');
        $this->actingAs($guru)->post('/admin/data/misi', ['unit_id' => $guru->unit_id, 'judul' => 'Misi Baru', 'deskripsi' => 'Isi', 'catatan' => '[{"ikon":"favorite","teks":"Catatan"}]'])
            ->assertRedirect();
        $this->assertSame([['ikon' => 'favorite', 'teks' => 'Catatan']], $guruSd->unit->misi()->where('judul', 'Misi Baru')->value('catatan') ? json_decode($guruSd->unit->misi()->where('judul', 'Misi Baru')->first()->getRawOriginal('catatan'), true) : null);
        $this->get('/unit-pendidikan/sd/profil')->assertSee('Misi Baru');

        // Identitas & teks halaman: hanya unit sendiri.
        $this->actingAs($guru)->get('/admin/unit/sd/identitas')->assertOk();
        $this->actingAs($guru)->get('/admin/unit/tk/identitas')->assertForbidden();
        $this->actingAs($guru)->get('/admin/konten/unit.sd.home')->assertOk();
        $this->actingAs($guru)->get('/admin/konten/unit.tk.home')->assertForbidden();
        $this->actingAs($guru)->get('/admin/konten/beranda.angka')->assertForbidden();
        $this->actingAs($guru)->get('/admin/konten/grup/unit')->assertOk()->assertSee('SD: Home')->assertDontSee('TK: Home');
    }

    public function test_modul_data_mencari_mengurutkan_dan_validasi(): void
    {
        $admin = $this->akun(User::ROLE_ADMIN_KONTEN);
        $this->actingAs($admin)->get('/admin/data/ekstrakurikuler?q=Robotika')->assertOk()
            ->assertSee('Robotika &amp; Coding Dasar', false)->assertDontSee('Pramuka Siaga');
        $this->actingAs($admin)->get('/admin/data/agenda?urut=tanggal&arah=asc')->assertOk()->assertSee('aria-sort="ascending"', false);
        $this->actingAs($admin)->get('/admin/data/tidak-ada')->assertNotFound();

        $this->actingAs($admin)->post('/admin/data/jadwal_operasional', ['unit_id' => 1, 'kode' => 'A', 'judul' => 'X', 'hari' => 'Senin', 'waktu' => 'bukan json'])
            ->assertSessionHasErrors('waktu');

        $this->actingAs($admin)->post('/admin/data/jadwal_operasional', [
            'unit_id' => 1, 'kode' => 'A', 'judul' => 'Kelas Baru', 'hari' => 'Senin', 'waktu' => '[{"label":"Masuk","jam":"07.00 – 12.00"}]',
            'poin' => "Poin satu\n\nPoin dua",
        ])->assertRedirect();
        $this->assertSame(['Poin satu', 'Poin dua'], JadwalOperasional::query()->where('judul', 'Kelas Baru')->first()->poin);
    }

    public function test_pengumuman_tampil_sesuai_sasaran_dan_unit(): void
    {
        $guru = $this->akun(User::ROLE_GURU, 'sd');
        $this->actingAs($guru)->post('/admin/data/pengumuman', [
            'unit_id' => $guru->unit_id, 'judul' => 'Ujian Tengah Semester', 'isi' => 'Mulai Senin.', 'sasaran' => 'siswa', 'terbit_at' => now()->subHour()->format('Y-m-d\TH:i'),
        ])->assertRedirect();
        $this->assertSame($guru->id, Pengumuman::query()->value('user_id'));

        Pengumuman::query()->create(['judul' => 'Draf Rahasia', 'isi' => '-', 'sasaran' => 'semua']);

        $this->actingAs($this->akun(User::ROLE_SISWA, 'sd'))->get('/admin')->assertSee('Ujian Tengah Semester')->assertDontSee('Draf Rahasia');
        $this->actingAs($this->akun(User::ROLE_SISWA, 'tk'))->get('/admin')->assertDontSee('Ujian Tengah Semester');
    }

    public function test_admin_ppdb_menerima_pendaftar_membuat_akun_siswa(): void
    {
        Notification::fake();
        $p = $this->pendaftarTerkirim();
        $admin = $this->akun(User::ROLE_ADMIN_PPDB);

        $this->actingAs($admin)->get('/admin/ppdb?status=terkirim')->assertOk()->assertSee('PPDB-2026-SD-0001');
        $this->actingAs($admin)->get("/admin/ppdb/{$p->id}")->assertOk()->assertSee('Samuel Sinaga');

        $this->actingAs($admin)->put("/admin/ppdb/{$p->id}/status", ['status' => 'diterima', 'catatan_admin' => 'Selamat bergabung'])
            ->assertRedirect()->assertSessionHas('status');

        $siswa = User::query()->where('email', 'calon@contoh.id')->sole();
        $this->assertSame(User::ROLE_SISWA, $siswa->role);
        $this->assertSame($p->unit_id, $siswa->unit_id);
        $this->assertSame($siswa->id, $p->refresh()->user_id);
        Notification::assertSentTo($siswa, AturUlangPassword::class);

        $this->actingAs($siswa)->get('/admin/status-pendaftaran')->assertOk()
            ->assertSee('PPDB-2026-SD-0001')->assertSee('Selamat bergabung')->assertSee('Diterima');
    }

    public function test_hanya_izin_verifikasi_yang_bisa_mengubah_status_dan_dokumen_tertutup(): void
    {
        Storage::fake('local');
        $p = $this->pendaftarTerkirim();
        Storage::disk('local')->put("ppdb/{$p->token}/kk.pdf", '%PDF-1.4');
        $dok = $p->dokumen()->create(['jenis' => 'kk', 'path' => "ppdb/{$p->token}/kk.pdf", 'mime' => 'application/pdf', 'ukuran' => 8]);

        $this->get("/admin/ppdb/{$p->id}/dokumen/{$dok->id}")->assertRedirect(route('admin.login'));
        $this->actingAs($this->akun(User::ROLE_GURU, 'sd'))->get("/admin/ppdb/{$p->id}/dokumen/{$dok->id}")->assertForbidden();
        $this->actingAs($this->akun(User::ROLE_ADMIN_PPDB))->get("/admin/ppdb/{$p->id}/dokumen/{$dok->id}")->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $lain = $this->pendaftarTerkirim('tk', ['email' => 'lain@contoh.id', 'no_pendaftaran' => 'PPDB-2026-TK-0001']);
        $this->actingAs($this->akun(User::ROLE_ADMIN_PPDB))->get("/admin/ppdb/{$lain->id}/dokumen/{$dok->id}")->assertNotFound();

        $this->actingAs($this->akun(User::ROLE_ADMIN_KONTEN))->put("/admin/ppdb/{$p->id}/status", ['status' => 'ditolak'])->assertForbidden();
    }

    public function test_ekspor_csv_dan_matriks_peran(): void
    {
        $this->pendaftarTerkirim();
        $super = $this->akun(User::ROLE_SUPER_ADMIN);

        $csv = $this->actingAs($super)->get('/admin/ppdb/ekspor')->assertOk()->streamedContent();
        $this->assertStringContainsString('PPDB-2026-SD-0001;Terkirim;"Samuel Sinaga"', $csv);

        $this->actingAs($super)->get('/admin/peran')->assertOk()->assertSee('ppdb.verifikasi')->assertSee('Guru')->assertSee('Siswa');
    }

    public function test_pengguna_guru_wajib_punya_unit(): void
    {
        $super = $this->akun(User::ROLE_SUPER_ADMIN);
        $this->actingAs($super)->post('/admin/pengguna', [
            'name' => 'Guru Baru', 'email' => 'guru@methodistpakam.sch.id', 'role' => User::ROLE_GURU, 'is_active' => 1,
            'password' => 'Guru2026a', 'password_confirmation' => 'Guru2026a',
        ])->assertSessionHasErrors('unit_id');
    }
}
