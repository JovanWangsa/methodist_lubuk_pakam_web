<?php

namespace App\Http\Controllers;

use App\Models\PpdbGelombang;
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
    /** Pilihan penghasilan per bulan, sama dengan desain Stitch Hal. 27. "tidak_ada" hanya untuk ibu. */
    public const RENTANG_PENGHASILAN = [
        'tidak_ada' => 'Tidak Berpenghasilan / IRT',
        'lt_3' => '< Rp 3.000.000',
        '3_7' => 'Rp 3.000.000 – Rp 7.000.000',
        '7_15' => 'Rp 7.000.000 – Rp 15.000.000',
        'gt_15' => '> Rp 15.000.000',
    ];

    /** Kelompok pekerjaan ayah dan ibu (disimpan sebagai teks labelnya). */
    public const PEKERJAAN = [
        'ayah' => [
            'Wiraswasta / Pemilik Usaha', 'Karyawan Swasta', 'Pegawai Negeri Sipil (PNS / ASN)', 'Pegawai BUMN / BUMD',
            'Profesional (Dokter, Pengacara, Notaris, dll.)', 'TNI / POLRI', 'Pendidik / Guru / Dosen', 'Lainnya',
        ],
        'ibu' => [
            'Ibu Rumah Tangga (IRT)', 'Karyawan Swasta', 'Wiraswasta / Usaha Mandiri', 'Pegawai Negeri Sipil (PNS / ASN)',
            'Profesional (Dokter, Notaris, dll.)', 'Pendidik / Dosen / Guru', 'Lainnya',
        ],
    ];

    /** Hubungan wali dengan calon siswa. */
    public const HUBUNGAN_WALI = [
        'kakek_nenek' => 'Kakek / Nenek',
        'paman_bibi' => 'Paman / Bibi',
        'kakak_kandung' => 'Kakak Kandung',
        'kerabat' => 'Kerabat Keluarga',
        'lainnya' => 'Wali Hukum / Lainnya',
    ];

    /** Berkas Langkah 3. Ijazah/SKL dan sertifikat prestasi tidak wajib. */
    /** Nomor HP Indonesia setelah dinormalisasi: 08 lalu 8 sampai 11 angka. */
    public const POLA_HP = '/^08[0-9]{8,11}$/';

    public const BERKAS = ['kk' => true, 'akta' => true, 'ijazah' => false, 'sertifikat' => false];

    /** Batas ukuran tiap berkas dalam KB (5 MB, sesuai desain). */
    public const MAKS_BERKAS_KB = 5120;

    public function langkah1(Request $request): View
    {
        return view('pages.ppdb.langkah1', $this->dataBersama() + [
            'units' => $this->unitAktif(),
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

        $request->merge(['no_hp' => self::nomorHp($request->input('no_hp'))]);

        // Isian sama persis dengan desain Stitch Hal. 26 (semua bertanda * wajib).
        $data = $request->validate([
            'email' => ['required', 'email', 'max:150'],
            'nama_depan' => ['required', 'string', 'max:100'],
            'nama_belakang' => ['required', 'string', 'max:100'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before:today', 'after:'.now()->subYears(25)->format('Y-m-d')],
            'alamat' => ['required', 'string', 'max:500'],
            'no_hp' => ['required', 'regex:'.self::POLA_HP],
            'golongan_darah' => ['nullable', Rule::in(['A', 'B', 'AB', 'O'])],
            'tinggi_cm' => ['nullable', 'integer', 'between:50,230'],
            'berat_kg' => ['nullable', 'integer', 'between:10,180'],
            'tinggal_bersama' => ['required', Rule::in(['orang_tua', 'wali', 'lainnya'])],
            'naik_ke_kelas' => ['required', Rule::in($kodeUnit)],
            'asal_sekolah' => ['required', 'string', 'max:150'],
        ], [
            'no_hp.regex' => 'Nomor HP diawali 8 (setelah +62) dan berisi 9 sampai 12 angka, contoh 812-3456-7890.',
            'tanggal_lahir.after' => 'Tanggal lahir tidak wajar. Periksa kembali tahunnya.',
            'asal_sekolah.required' => 'Isi sekolah asal, atau ketik "Belum Pernah Sekolah".',
        ], [
            'naik_ke_kelas' => 'jenjang / kelas', 'asal_sekolah' => 'sekolah asal', 'no_hp' => 'nomor HP / WhatsApp',
        ]);

        $unit = Unit::query()->where('kode', $data['naik_ke_kelas'])->firstOrFail();

        $tahunAjaran = TahunAjaran::aktif();
        $gelombang = PpdbGelombang::query()->where('unit_id', $unit->id)
            ->whereDate('mulai', '<=', today())->whereDate('selesai', '>=', today())->orderBy('urutan')->first();

        // Jalur tidak dipilih di formulir (desain Stitch tidak memuatnya); panitia menetapkannya saat verifikasi.
        $isian = collect($data)->except('naik_ke_kelas')->all() + [
            'unit_id' => $unit->id,
            'naik_ke_kelas' => $unit->kode,
            'tahun_ajaran_id' => $tahunAjaran?->id,
            'gelombang_id' => $gelombang?->id,
            'sumber' => $terkunci ? 'unit' : 'utama',
            'tinggal_bersama_ket' => null,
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

        return view('pages.ppdb.langkah2', $this->dataBersama() + [
            'pendaftar' => $pendaftar->load('orangTua', 'unit', 'tahunAjaran'),
            'penghasilan' => self::RENTANG_PENGHASILAN,
            'pekerjaan' => self::PEKERJAAN,
            'hubunganWali' => self::HUBUNGAN_WALI,
        ]);
    }

    public function simpanLangkah2(Request $request): RedirectResponse
    {
        $pendaftar = $this->draf($request);
        if (! $pendaftar) {
            return $this->kembaliKeAwal();
        }

        foreach (['ayah', 'ibu', 'wali'] as $hubungan) {
            if (is_array($request->input($hubungan))) {
                $request->merge([$hubungan => ['no_hp' => self::nomorHp($request->input("{$hubungan}.no_hp"))] + $request->input($hubungan)]);
            }
        }

        // Ayah dan ibu wajib lengkap. Wali diisi bila sakelar "Tinggal bersama wali" aktif
        // (otomatis aktif bila di Langkah 1 memilih tinggal bersama wali).
        $adaWali = $request->boolean('ada_wali') || $pendaftar->tinggal_bersama === 'wali';
        $aturan = [];
        foreach (['ayah', 'ibu'] as $hubungan) {
            $penghasilan = array_keys(self::RENTANG_PENGHASILAN);
            if ($hubungan === 'ayah') {
                $penghasilan = array_values(array_diff($penghasilan, ['tidak_ada']));
            }
            $aturan += [
                "{$hubungan}.nama" => ['required', 'string', 'max:150'],
                "{$hubungan}.alamat" => ['required', 'string', 'max:500'],
                "{$hubungan}.pekerjaan" => ['required', Rule::in(self::PEKERJAAN[$hubungan])],
                "{$hubungan}.rentang_penghasilan" => ['required', Rule::in($penghasilan)],
                "{$hubungan}.no_hp" => ['required', 'regex:'.self::POLA_HP],
            ];
        }
        $wajibWali = $adaWali ? 'required' : 'nullable';
        $aturan += [
            'wali.nama' => [$wajibWali, 'string', 'max:150'],
            'wali.hubungan_keluarga' => [$wajibWali, Rule::in(array_keys(self::HUBUNGAN_WALI))],
            'wali.pekerjaan' => ['nullable', 'string', 'max:100'],
            'wali.alamat' => ['nullable', 'string', 'max:500'],
            'wali.rentang_penghasilan' => ['nullable', Rule::in(array_keys(self::RENTANG_PENGHASILAN))],
            'wali.no_hp' => [$wajibWali, 'regex:'.self::POLA_HP],
        ];

        $nama = [];
        foreach (['ayah', 'ibu', 'wali'] as $h) {
            $nama += ["{$h}.nama" => "nama {$h}", "{$h}.alamat" => "alamat {$h}", "{$h}.pekerjaan" => "pekerjaan {$h}",
                "{$h}.rentang_penghasilan" => "penghasilan {$h}", "{$h}.no_hp" => "nomor HP {$h}"];
        }
        $data = $request->validate($aturan, [
            '*.no_hp.regex' => 'Nomor HP diawali 8 (setelah +62) dan berisi 9 sampai 12 angka.',
        ], $nama + ['wali.hubungan_keluarga' => 'hubungan wali']);

        DB::transaction(function () use ($pendaftar, $data, $adaWali) {
            foreach (['ayah', 'ibu', 'wali'] as $hubungan) {
                $isian = $data[$hubungan] ?? [];
                if (($hubungan === 'wali' && ! $adaWali) || empty($isian['nama'])) {
                    $pendaftar->orangTua()->where('hubungan', $hubungan)->delete();

                    continue;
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

        return view('pages.ppdb.langkah3', $this->dataBersama() + [
            'pendaftar' => $pendaftar->load('dokumen', 'unit', 'orangTua'),
            'berkas' => self::BERKAS,
            'maksKb' => self::MAKS_BERKAS_KB,
        ]);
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

        // 1. Berkas diperiksa dan disimpan lebih dulu. Dengan begitu, bila pernyataan belum dicentang,
        //    berkas yang sudah dipilih tidak perlu diunggah ulang (statusnya "Sudah Diunggah").
        $aturanBerkas = ['file', 'mimes:pdf,jpg,jpeg,png', 'max:'.self::MAKS_BERKAS_KB];
        $request->validate(array_fill_keys(array_keys(self::BERKAS), ['nullable', ...$aturanBerkas]), [
            '*.max' => 'Ukuran berkas maksimal 5 MB.',
            '*.mimes' => 'Format berkas harus PDF, JPG, JPEG, atau PNG.',
        ], ['kk' => 'Kartu Keluarga', 'akta' => 'akta kelahiran', 'ijazah' => 'ijazah / SKL', 'sertifikat' => 'sertifikat prestasi']);

        foreach (array_keys(self::BERKAS) as $jenis) {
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

        // 2. KK dan akta wajib ada (baru diunggah atau dari kiriman sebelumnya), lalu dua pernyataan.
        $sudah = $pendaftar->dokumen()->pluck('jenis')->all();
        $galat = [];
        foreach (self::BERKAS as $jenis => $wajib) {
            if ($wajib && ! in_array($jenis, $sudah, true)) {
                $galat[$jenis] = $jenis === 'kk'
                    ? 'Mohon unggah dokumen Kartu Keluarga (KK) terlebih dahulu.'
                    : 'Mohon unggah dokumen Akta Kelahiran Siswa terlebih dahulu.';
            }
        }
        if (! $request->boolean('setuju_data')) {
            $galat['setuju_data'] = 'Centang pernyataan bahwa data dan dokumen asli, benar, dan sah.';
        }
        if (! $request->boolean('setuju_tata_tertib')) {
            $galat['setuju_tata_tertib'] = 'Centang kesediaan mendukung tata tertib dan pembinaan karakter Kristiani.';
        }
        if ($galat) {
            return back()->withErrors($galat)->withInput($request->only('setuju_data', 'setuju_tata_tertib'));
        }

        DB::transaction(function () use ($pendaftar) {
            $pendaftar->refresh();
            $pendaftar->update([
                'no_pendaftaran' => $this->nomorBaru($pendaftar),
                'status' => PpdbPendaftar::TERKIRIM,
                'langkah' => 3,
                'submitted_at' => now(),
                'pernyataan_at' => now(),
            ]);
        });

        $request->session()->forget('ppdb_token');
        $request->session()->put('ppdb_selesai', $pendaftar->no_pendaftaran);

        return redirect()->route('ppdb.selesai');
    }

    public function selesai(Request $request): View|RedirectResponse
    {
        $nomor = $request->session()->get('ppdb_selesai');
        $pendaftar = $nomor ? PpdbPendaftar::query()->with('unit', 'gelombang')->where('no_pendaftaran', $nomor)->first() : null;
        if (! $pendaftar) {
            return redirect()->route('ppdb.daftar');
        }

        return view('pages.ppdb.selesai', $this->dataBersama() + [
            'pendaftar' => $pendaftar,
            'k' => KontenPublik::blok('ppdb.selesai'),
        ]);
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

    /**
     * Isi kotak "+62" di formulir: 812-3456-7890, 0812..., 62812..., atau +62812... semuanya disimpan
     * sebagai 0812xxxxxxx. Isian kosong tetap kosong supaya pesan "wajib diisi" yang muncul.
     */
    public static function nomorHp(mixed $nilai): ?string
    {
        $angka = preg_replace('/\D/', '', (string) $nilai);
        if ($angka === '') {
            return null;
        }
        if (str_starts_with($angka, '62')) {
            $angka = substr($angka, 2);
        }

        return '0'.ltrim($angka, '0');
    }

    /** Nomor HP tersimpan (0812...) tanpa angka 0 depan, untuk diisi kembali ke kotak "+62". */
    public static function tanpaKodeNegara(?string $nomor): string
    {
        return $nomor ? ltrim($nomor, '0') : '';
    }

    /**
     * Teks dan data yang sama di semua langkah: tahun ajaran aktif, gelombang yang sedang dibuka,
     * dan kartu layanan (biaya, gelombang, bantuan, foto kampus, unduhan) dari blok konten.
     *
     * @return array<string, mixed>
     */
    private function dataBersama(): array
    {
        $layanan = KontenPublik::blok('ppdb.layanan');
        $gelombangAktif = collect($layanan['gelombang']['daftar'] ?? [])->firstWhere('status', 'aktif');

        return [
            'layanan' => $layanan,
            'tahunAjaran' => TahunAjaran::aktif()?->nama,
            'gelombangAktif' => $gelombangAktif['singkat'] ?? null,
            'k1' => KontenPublik::blok('ppdb.langkah1'),
            'k2' => KontenPublik::blok('ppdb.langkah2'),
            'k3' => KontenPublik::blok('ppdb.langkah3'),
        ];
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
