<?php

namespace App\Http\Controllers;

use App\Models\PpdbGelombang;
use App\Models\PpdbJalur;
use App\Models\PpdbPendaftar;
use App\Models\TahunAjaran;
use App\Models\Unit;
use App\Support\KontenPublik;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Pendaftaran PPDB online tiga langkah:
 *   1. Data calon siswa (dari /daftar dengan jenjang bebas, atau dari PPDB khusus unit dengan jenjang terkunci)
 *   2. Data orang tua / wali
 *   3. Unggah KK & akta kelahiran, persetujuan, lalu kirim (nomor pendaftaran terbit)
 *
 * Draf dikenali lewat token di sesi. Draf yang tidak dilanjutkan dihapus otomatis setelah 7 hari
 * (lihat PpdbPendaftar::prunable dan jadwal model:prune di routes/console.php).
 */
class PendaftaranController extends Controller
{
    public const RENTANG_PENGHASILAN = [
        'lt_2' => '< Rp 2 juta',
        '2_5' => 'Rp 2 – 5 juta',
        '5_10' => 'Rp 5 – 10 juta',
        '10_20' => 'Rp 10 – 20 juta',
        'gt_20' => '> Rp 20 juta',
        'tidak_ada' => 'Tidak berpenghasilan',
    ];

    public function langkah1(Request $request): View
    {
        return view('pages.ppdb.langkah1', [
            'units' => $this->unitAktif(),
            'jalur' => PpdbJalur::query()->where('aktif', true)->with('unit')->orderBy('unit_id')->orderBy('urutan')->get(),
            'pendaftar' => $this->draf($request),
            'unitTerkunci' => null,
        ]);
    }

    public function simpanLangkah1(Request $request): RedirectResponse
    {
        $kodeUnit = $this->unitAktif()->pluck('kode')->all();
        $terkunci = $request->input('unit_terkunci');
        if ($terkunci !== null) {
            abort_unless(in_array($terkunci, $kodeUnit, true), 404);
            // Jenjang dari halaman unit tidak boleh diubah meskipun isian dimanipulasi.
            $request->merge(['naik_ke_kelas' => $terkunci]);
        }

        $data = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'nama_depan' => ['required', 'string', 'max:100'],
            'nama_belakang' => ['nullable', 'string', 'max:100'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before:today', 'after:'.now()->subYears(25)->format('Y-m-d')],
            'alamat' => ['required', 'string', 'max:500'],
            'no_hp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,11}$/'],
            'golongan_darah' => ['nullable', Rule::in(['A', 'B', 'AB', 'O'])],
            'tinggi_cm' => ['nullable', 'integer', 'between:50,220'],
            'berat_kg' => ['nullable', 'integer', 'between:10,150'],
            'tinggal_bersama' => ['required', Rule::in(['orang_tua', 'wali', 'lainnya'])],
            'tinggal_bersama_ket' => ['nullable', 'required_if:tinggal_bersama,lainnya', 'string', 'max:150'],
            'naik_ke_kelas' => ['required', Rule::in($kodeUnit)],
            'jalur_id' => ['required', 'integer'],
            'asal_sekolah' => ['nullable', 'string', 'max:150'],
        ], [
            'no_hp.regex' => 'Nomor HP harus diawali 08 atau +62 dan berisi 10 sampai 13 angka.',
            'tanggal_lahir.after' => 'Tanggal lahir tidak wajar. Periksa kembali tahunnya.',
            'tinggal_bersama_ket.required_if' => 'Keterangan wajib diisi bila tinggal bersama pihak lain.',
        ]);

        $unit = Unit::query()->where('kode', $data['naik_ke_kelas'])->firstOrFail();
        $jalur = $unit->ppdbJalur()->where('aktif', true)->find($data['jalur_id']);
        if (! $jalur) {
            return back()->withInput()->withErrors(['jalur_id' => 'Pilih jalur pendaftaran milik jenjang '.$unit->nama.'.']);
        }

        $tahunAjaran = TahunAjaran::aktif();
        $gelombang = PpdbGelombang::query()->where('unit_id', $unit->id)
            ->whereDate('mulai', '<=', today())->whereDate('selesai', '>=', today())->orderBy('urutan')->first();

        $isian = collect($data)->except('naik_ke_kelas', 'jalur_id')->all() + [
            'unit_id' => $unit->id,
            'naik_ke_kelas' => $unit->kode,
            'jalur_id' => $jalur->id,
            'tahun_ajaran_id' => $tahunAjaran?->id,
            'gelombang_id' => $gelombang?->id,
            'sumber' => $terkunci ? 'unit' : 'utama',
            'tinggal_bersama_ket' => $data['tinggal_bersama'] === 'lainnya' ? $data['tinggal_bersama_ket'] : null,
        ];

        $pendaftar = $this->draf($request);
        if ($pendaftar) {
            $pendaftar->update($isian + ['langkah' => max(1, $pendaftar->langkah)]);
        } else {
            $pendaftar = PpdbPendaftar::query()->create($isian + [
                'token' => (string) Str::uuid(),
                'status' => PpdbPendaftar::DRAF,
                'langkah' => 1,
            ]);
            $request->session()->put('ppdb_token', $pendaftar->token);
        }

        return redirect()->route('ppdb.langkah2');
    }

    public function langkah2(Request $request): View|RedirectResponse
    {
        $pendaftar = $this->draf($request);
        if (! $pendaftar) {
            return $this->kembaliKeAwal();
        }

        return view('pages.ppdb.langkah2', [
            'pendaftar' => $pendaftar->load('orangTua', 'unit'),
            'penghasilan' => self::RENTANG_PENGHASILAN,
        ]);
    }

    public function simpanLangkah2(Request $request): RedirectResponse
    {
        $pendaftar = $this->draf($request);
        if (! $pendaftar) {
            return $this->kembaliKeAwal();
        }

        // Data wali wajib hanya bila calon siswa tinggal bersama wali.
        $wajibWali = $pendaftar->tinggal_bersama === 'wali';
        $aturan = [];
        foreach (['ayah' => true, 'ibu' => true, 'wali' => $wajibWali] as $hubungan => $wajib) {
            $syarat = $wajib ? 'required' : 'nullable';
            $aturan += [
                "{$hubungan}.nama" => [$syarat, 'string', 'max:150'],
                "{$hubungan}.alamat" => ['nullable', 'string', 'max:500'],
                "{$hubungan}.pekerjaan" => [$syarat, 'string', 'max:100'],
                "{$hubungan}.rentang_penghasilan" => [$syarat, Rule::in(array_keys(self::RENTANG_PENGHASILAN))],
                "{$hubungan}.no_hp" => [$syarat, 'regex:/^(\+62|62|0)8[0-9]{7,11}$/'],
            ];
        }
        $data = $request->validate($aturan + ['alamat_sama' => ['nullable', 'boolean']], [
            '*.no_hp.regex' => 'Nomor HP harus diawali 08 atau +62 dan berisi 10 sampai 13 angka.',
        ], [
            'ayah.nama' => 'nama ayah', 'ibu.nama' => 'nama ibu', 'wali.nama' => 'nama wali',
            'ayah.pekerjaan' => 'pekerjaan ayah', 'ibu.pekerjaan' => 'pekerjaan ibu', 'wali.pekerjaan' => 'pekerjaan wali',
            'ayah.rentang_penghasilan' => 'penghasilan ayah', 'ibu.rentang_penghasilan' => 'penghasilan ibu', 'wali.rentang_penghasilan' => 'penghasilan wali',
            'ayah.no_hp' => 'nomor HP ayah', 'ibu.no_hp' => 'nomor HP ibu', 'wali.no_hp' => 'nomor HP wali',
        ]);

        DB::transaction(function () use ($pendaftar, $data, $request) {
            foreach (['ayah', 'ibu', 'wali'] as $hubungan) {
                $isian = $data[$hubungan] ?? [];
                if (empty($isian['nama'])) {
                    $pendaftar->orangTua()->where('hubungan', $hubungan)->delete();

                    continue;
                }
                if ($request->boolean('alamat_sama')) {
                    $isian['alamat'] = $pendaftar->alamat;
                }
                $pendaftar->orangTua()->updateOrCreate(['hubungan' => $hubungan], $isian);
            }
            $pendaftar->update(['langkah' => max(2, $pendaftar->langkah)]);
        });

        return redirect()->route('ppdb.langkah3');
    }

    public function langkah3(Request $request): View|RedirectResponse
    {
        $pendaftar = $this->draf($request);
        if (! $pendaftar) {
            return $this->kembaliKeAwal();
        }
        if ($pendaftar->langkah < 2) {
            return redirect()->route('ppdb.langkah2');
        }

        return view('pages.ppdb.langkah3', ['pendaftar' => $pendaftar->load('dokumen', 'unit', 'jalur')]);
    }

    public function kirim(Request $request): RedirectResponse
    {
        $pendaftar = $this->draf($request);
        if (! $pendaftar) {
            return $this->kembaliKeAwal();
        }
        if ($pendaftar->langkah < 2) {
            return redirect()->route('ppdb.langkah2');
        }

        $sudah = $pendaftar->dokumen()->pluck('jenis')->all();
        $berkas = ['file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'];
        $request->validate([
            'kk' => [in_array('kk', $sudah, true) ? 'nullable' : 'required', ...$berkas],
            'akta' => [in_array('akta', $sudah, true) ? 'nullable' : 'required', ...$berkas],
            'setuju' => ['accepted'],
        ], [
            'kk.required' => 'Unggah Kartu Keluarga (KK).',
            'akta.required' => 'Unggah akta kelahiran.',
            'setuju.accepted' => 'Centang pernyataan kebenaran data untuk mengirim pendaftaran.',
        ], ['kk' => 'Kartu Keluarga', 'akta' => 'akta kelahiran']);

        foreach (['kk', 'akta'] as $jenis) {
            $file = $request->file($jenis);
            if (! $file) {
                continue;
            }
            $lama = $pendaftar->dokumen()->where('jenis', $jenis)->first();
            $path = $file->storeAs("ppdb/{$pendaftar->token}", $jenis.'-'.Str::random(8).'.'.$file->extension(), 'local');
            if ($lama) {
                Storage::disk('local')->delete($lama->path);
            }
            $pendaftar->dokumen()->updateOrCreate(['jenis' => $jenis], [
                'path' => $path,
                'mime' => $file->getMimeType(),
                'ukuran' => $file->getSize(),
            ]);
        }

        DB::transaction(function () use ($pendaftar) {
            $pendaftar->refresh();
            $pendaftar->update([
                'no_pendaftaran' => $this->nomorBaru($pendaftar),
                'status' => PpdbPendaftar::TERKIRIM,
                'langkah' => 3,
                'submitted_at' => now(),
            ]);
        });

        $request->session()->forget('ppdb_token');
        $request->session()->put('ppdb_selesai', $pendaftar->no_pendaftaran);

        return redirect()->route('ppdb.selesai');
    }

    public function selesai(Request $request): View|RedirectResponse
    {
        $nomor = $request->session()->get('ppdb_selesai');
        $pendaftar = $nomor ? PpdbPendaftar::query()->with('unit')->where('no_pendaftaran', $nomor)->first() : null;
        if (! $pendaftar) {
            return redirect()->route('ppdb.daftar');
        }

        return view('pages.ppdb.selesai', ['pendaftar' => $pendaftar]);
    }

    /**
     * PPDB-{tahun}-{JENJANG}-{urut 4 digit}, misalnya PPDB-2026-SD-0001.
     * Tahun diambil dari tahun kedua tahun ajaran (2025/2026 menjadi 2026).
     */
    private function nomorBaru(PpdbPendaftar $pendaftar): string
    {
        $tahun = $pendaftar->tahunAjaran ? substr($pendaftar->tahunAjaran->nama, -4) : now()->format('Y');
        $awalan = 'PPDB-'.$tahun.'-'.strtoupper($pendaftar->naik_ke_kelas).'-';
        $terakhir = PpdbPendaftar::withTrashed()->where('no_pendaftaran', 'like', $awalan.'%')->lockForUpdate()
            ->orderByDesc('no_pendaftaran')->value('no_pendaftaran');
        $urut = $terakhir ? ((int) substr($terakhir, -4)) + 1 : 1;

        return $awalan.str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }

    private function draf(Request $request): ?PpdbPendaftar
    {
        $token = $request->session()->get('ppdb_token');

        return $token ? PpdbPendaftar::query()->where('token', $token)->where('status', PpdbPendaftar::DRAF)->first() : null;
    }

    private function kembaliKeAwal(): RedirectResponse
    {
        return redirect()->route('ppdb.daftar')->with('pesan', 'Sesi pendaftaran berakhir. Silakan isi Langkah 1 kembali.');
    }

    private function unitAktif()
    {
        return KontenPublik::units()->where('aktif', true)->values();
    }
}
