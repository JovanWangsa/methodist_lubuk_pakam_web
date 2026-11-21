<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Fasilitas;
use App\Models\KurikulumDimensi;
use App\Models\PpdbPendaftar;
use App\Models\ProgramPembelajaran;
use App\Models\Unit;
use App\Support\KontenPublik;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Halaman Unit Pendidikan: halaman pengelompokan 4 unit, lalu Home, Profil, Informasi,
 * (Alumni khusus unit yang memilikinya), dan PPDB khusus tiap unit.
 *
 * Teks tiap halaman diambil dari blok konten unit.{kode}.{halaman}; daftar (guru, misi, fasilitas, dst.)
 * diambil dari tabelnya masing-masing sehingga bisa dikelola satu per satu dari dasbor.
 */
class UnitController extends Controller
{
    public function index(): View
    {
        $units = $this->unitAktif();

        return view('pages.unit.index', [
            'k' => KontenPublik::blok('unit.utama'),
            'units' => $units,
            'ringkasan' => $units->mapWithKeys(fn (Unit $u) => [$u->kode => KontenPublik::blok("unit.{$u->kode}.ringkasan")])->all(),
            'dimensi' => KurikulumDimensi::query()->with('capaian')->orderBy('urutan')->get(),
            'fasilitas' => Fasilitas::query()->whereNull('unit_id')->where('tampil', true)->orderBy('urutan')->get(),
        ]);
    }

    public function home(Unit $unit): View
    {
        $this->pastikanAktif($unit);

        return view('pages.unit.home', [
            'unit' => $unit,
            'k' => KontenPublik::blok("unit.{$unit->kode}.home"),
            'kepsek' => $unit->kepalaSekolah,
            'statistik' => $unit->statistik()->where('halaman', 'home')->get(),
            'sorotan' => $unit->program()->where('jenis', ProgramPembelajaran::SOROTAN)->get(),
            'galeri' => $unit->galeri()->where('tampil', true)->limit(4)->get(),
            'testimoni' => $unit->testimoni()->where('tampil', true)->limit(3)->get(),
        ]);
    }

    public function profil(Unit $unit): View
    {
        $this->pastikanAktif($unit);
        $unit->load(['misi', 'fase']);

        return view('pages.unit.profil', [
            'unit' => $unit,
            'k' => KontenPublik::blok("unit.{$unit->kode}.profil"),
            'kepsek' => $unit->kepalaSekolah,
            'statistik' => $unit->statistik()->where('halaman', 'profil')->get(),
            'kurikulum' => $unit->program()->where('jenis', ProgramPembelajaran::KURIKULUM)->get(),
            'guru' => $unit->guru()->where('tampil', true)->get(),
        ]);
    }

    public function informasi(Unit $unit): View
    {
        $this->pastikanAktif($unit);
        $unit->load(['jadwalOperasional', 'jadwalHarian']);

        return view('pages.unit.informasi', [
            'unit' => $unit,
            'k' => KontenPublik::blok("unit.{$unit->kode}.informasi"),
            'statistik' => $unit->statistik()->where('halaman', 'informasi')->get(),
            'fasilitas' => $unit->fasilitas()->where('tampil', true)->get(),
            'ekstrakurikuler' => $unit->ekstrakurikuler()->where('tampil', true)->get(),
            'agenda' => $unit->agenda()->where('tampil', true)->get(),
            'rekap' => $unit->rekapPrestasi()->get(),
            'prestasiTeranyar' => $unit->prestasi()->where('sorot', true)->latest('tanggal')->latest('id')->first(),
        ]);
    }

    public function ppdb(Request $request, Unit $unit): View
    {
        $this->pastikanAktif($unit);

        return view('pages.unit.ppdb', [
            'unit' => $unit,
            'k' => KontenPublik::blok("unit.{$unit->kode}.ppdb"),
            'statistik' => $unit->statistik()->where('halaman', 'ppdb')->get(),
            'jalur' => $unit->ppdbJalur()->where('aktif', true)->with('unit')->get(),
            'gelombang' => $unit->ppdbGelombang()->get(),
            'biaya' => $unit->ppdbBiaya()->get(),
            'syarat' => $unit->ppdbSyarat()->get(),
            // Isian Langkah 1
            'units' => $this->unitAktif(),
            'pendaftar' => $this->drafDariSesi($request, $unit),
        ]);
    }

    public function alumni(Unit $unit): View
    {
        $this->pastikanAktif($unit);
        abort_unless($unit->punya_halaman_alumni, 404);

        return view('pages.unit.alumni', [
            'unit' => $unit,
            'k' => KontenPublik::blok("unit.{$unit->kode}.alumni"),
            'sorotan' => $unit->alumni()->where('sorot', true)->where('status', Alumni::TERVERIFIKASI)->orderBy('urutan')->limit(4)->get(),
        ]);
    }

    /**
     * Formulir sensus alumni. Data masuk dengan status menunggu dan tidak tampil sebelum diverifikasi admin.
     */
    public function simpanAlumni(Request $request, Unit $unit): RedirectResponse
    {
        $this->pastikanAktif($unit);
        abort_unless($unit->punya_halaman_alumni, 404);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'angkatan' => ['required', 'integer', 'min:'.($unit->tahun_berdiri ?? 1958), 'max:'.now()->format('Y')],
            'kampus_pekerjaan' => ['required', 'string', 'max:255'],
            'kota' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'no_hp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,11}$/'],
            'bersedia_mentor' => ['nullable', 'boolean'],
            'langganan_buletin' => ['nullable', 'boolean'],
        ], [
            'no_hp.regex' => 'Nomor WhatsApp harus diawali 08 atau +62 dan berisi 10 sampai 13 angka.',
        ]);

        $unit->alumni()->create($data + [
            'bersedia_mentor' => $request->boolean('bersedia_mentor'),
            'langganan_buletin' => $request->boolean('langganan_buletin'),
            'status' => Alumni::MENUNGGU,
        ]);

        return redirect()->to(route('unit.alumni', $unit).'#form-sensus')->with('sensus_berhasil', true);
    }

    /**
     * Draf PPDB yang sedang diisi di sesi ini, hanya bila jenjangnya sama dengan unit halaman.
     */
    private function drafDariSesi(Request $request, Unit $unit): ?PpdbPendaftar
    {
        $token = $request->session()->get('ppdb_token');
        if (! $token) {
            return null;
        }

        return PpdbPendaftar::query()->where('token', $token)->where('status', PpdbPendaftar::DRAF)
            ->where('naik_ke_kelas', $unit->kode)->first();
    }

    private function unitAktif()
    {
        return KontenPublik::units()->where('aktif', true)->values();
    }

    private function pastikanAktif(Unit $unit): void
    {
        abort_unless($unit->aktif, 404);
    }
}
