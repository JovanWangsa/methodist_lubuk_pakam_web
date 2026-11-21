<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PendaftaranController;
use App\Models\PpdbDokumen;
use App\Models\PpdbPendaftar;
use App\Models\Unit;
use App\Models\User;
use App\Support\Aktivitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Data pendaftar PPDB di dasbor: tabel dengan filter, detail, verifikasi/terima/tolak,
 * unduh dokumen (berkas tertutup), dan ekspor CSV. Pendaftar yang diterima otomatis
 * dibuatkan akun siswa dan dikirimi tautan untuk membuat password.
 */
class PendaftarController extends Controller
{
    private const KOLOM_URUT = ['submitted_at', 'no_pendaftaran', 'nama_depan', 'status', 'created_at'];

    public function index(Request $request): View
    {
        return view('admin.ppdb.index', [
            'pendaftar' => $this->query($request)->with(['unit', 'jalur'])->paginate(15)->withQueryString(),
            'units' => Unit::query()->orderBy('urutan')->get(['id', 'nama', 'kode']),
            'rekap' => PpdbPendaftar::query()->selectRaw('status, count(*) as jumlah')->groupBy('status')->pluck('jumlah', 'status'),
        ]);
    }

    public function show(PpdbPendaftar $pendaftar): View
    {
        return view('admin.ppdb.show', [
            'p' => $pendaftar->load(['unit', 'jalur', 'gelombang', 'tahunAjaran', 'orangTua', 'dokumen', 'user']),
            'penghasilan' => PendaftaranController::RENTANG_PENGHASILAN,
            'jalur' => $pendaftar->unit?->ppdbJalur()->orderBy('urutan')->get() ?? collect(),
        ]);
    }

    public function status(Request $request, PpdbPendaftar $pendaftar): RedirectResponse
    {
        abort_unless($request->user()->bisa('ppdb.verifikasi'), 403);
        abort_if($pendaftar->status === PpdbPendaftar::DRAF, 422, 'Draf belum dikirim pendaftar.');

        $data = $request->validate([
            'status' => ['required', Rule::in([PpdbPendaftar::TERKIRIM, PpdbPendaftar::DIVERIFIKASI, PpdbPendaftar::DITERIMA, PpdbPendaftar::DITOLAK])],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
            'jalur_id' => ['nullable', 'integer', Rule::exists('ppdb_jalur', 'id')->where('unit_id', $pendaftar->unit_id)],
        ], [], ['jalur_id' => 'jalur pendaftaran']);

        $akunBaru = false;
        DB::transaction(function () use ($pendaftar, $data, &$akunBaru) {
            $pendaftar->update($data + [
                'diverifikasi_at' => $data['status'] === PpdbPendaftar::TERKIRIM ? null : ($pendaftar->diverifikasi_at ?? now()),
            ]);

            if ($data['status'] === PpdbPendaftar::DITERIMA && ! $pendaftar->user_id) {
                $user = User::query()->firstOrCreate(['email' => $pendaftar->email], [
                    'name' => $pendaftar->namaLengkap(),
                    'password' => Str::password(16),
                    'role' => User::ROLE_SISWA,
                    'unit_id' => $pendaftar->unit_id,
                    'is_active' => true,
                ]);
                $pendaftar->update(['user_id' => $user->id]);
                $akunBaru = $user->wasRecentlyCreated;
            }
        });

        if ($akunBaru) {
            // Siswa membuat password sendiri lewat tautan di email (berlaku 60 menit, bisa diminta ulang).
            Password::broker()->sendResetLink(['email' => $pendaftar->email]);
        }

        Aktivitas::catat(Aktivitas::UBAH, 'Status PPDB '.$pendaftar->no_pendaftaran.': '.PpdbPendaftar::NAMA_STATUS[$data['status']], $pendaftar->id);

        return back()->with('status', 'Status '.$pendaftar->no_pendaftaran.' menjadi '.PpdbPendaftar::NAMA_STATUS[$data['status']].'.'
            .($akunBaru ? ' Akun siswa dibuat dan tautan membuat password dikirim ke '.$pendaftar->email.'.' : ''));
    }

    public function dokumen(PpdbPendaftar $pendaftar, PpdbDokumen $dokumen): StreamedResponse
    {
        abort_unless($dokumen->pendaftar_id === $pendaftar->id, 404);
        abort_unless(Storage::disk('local')->exists($dokumen->path), 404);

        $nama = $pendaftar->no_pendaftaran.'-'.$dokumen->jenis.'.'.pathinfo($dokumen->path, PATHINFO_EXTENSION);

        return Storage::disk('local')->response($dokumen->path, $nama, ['Cache-Control' => 'private, no-store']);
    }

    public function ekspor(Request $request): StreamedResponse
    {
        $baris = $this->query($request)->with(['unit', 'jalur', 'orangTua'])->get();
        Aktivitas::catat(Aktivitas::UBAH, 'Ekspor CSV pendaftar ('.$baris->count().' baris)');

        return response()->streamDownload(function () use ($baris) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM supaya Excel membaca UTF-8
            fputcsv($out, ['No. Pendaftaran', 'Status', 'Nama', 'Jenjang', 'Jalur', 'Tempat Lahir', 'Tanggal Lahir', 'Email', 'No. HP', 'Asal Sekolah', 'Ayah', 'Ibu', 'Dikirim'], ';');
            foreach ($baris as $p) {
                fputcsv($out, [
                    $p->no_pendaftaran, PpdbPendaftar::NAMA_STATUS[$p->status] ?? $p->status, $p->namaLengkap(), $p->unit?->nama,
                    $p->jalur?->nama, $p->tempat_lahir, $p->tanggal_lahir?->format('Y-m-d'), $p->email, $p->no_hp, $p->asal_sekolah,
                    $p->orangTua->firstWhere('hubungan', 'ayah')?->nama, $p->orangTua->firstWhere('hubungan', 'ibu')?->nama,
                    $p->submitted_at?->format('Y-m-d H:i'),
                ], ';');
            }
            fclose($out);
        }, 'pendaftar-ppdb-'.now()->format('Ymd-His').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function query(Request $request)
    {
        $urut = in_array($request->query('urut'), self::KOLOM_URUT, true) ? $request->query('urut') : 'submitted_at';
        $arah = $request->query('arah') === 'asc' ? 'asc' : 'desc';
        $status = $request->query('status');

        return PpdbPendaftar::query()
            // Draf yang belum dikirim tidak ditampilkan kecuali difilter khusus.
            ->when($status, fn ($q) => $q->where('status', $status), fn ($q) => $q->where('status', '!=', PpdbPendaftar::DRAF))
            ->when($request->query('unit'), fn ($q, $u) => $q->where('unit_id', $u))
            ->when($request->query('q'), fn ($q, $cari) => $q->where(fn ($q) => $q
                ->where('no_pendaftaran', 'like', "%{$cari}%")->orWhere('nama_depan', 'like', "%{$cari}%")
                ->orWhere('nama_belakang', 'like', "%{$cari}%")->orWhere('email', 'like', "%{$cari}%")))
            ->orderBy($urut, $arah)->orderByDesc('id');
    }
}
