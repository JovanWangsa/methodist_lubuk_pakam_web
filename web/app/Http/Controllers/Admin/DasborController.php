<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Alumni;
use App\Models\InstagramToken;
use App\Models\Pengumuman;
use App\Models\PpdbPendaftar;
use App\Models\Slide;
use App\Models\Unit;
use App\Models\User;
use App\Support\SumberData;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Dasbor sesuai peran: admin (ringkasan PPDB, grafik, aktivitas), guru (data unitnya),
 * siswa (status pendaftaran dan pengumuman).
 */
class DasborController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return match ($user->role) {
            User::ROLE_SISWA => $this->siswa($user),
            User::ROLE_GURU => $this->guru($user),
            default => $this->admin($user),
        };
    }

    private function admin(User $user): View
    {
        $terkirim = PpdbPendaftar::query()->where('status', '!=', PpdbPendaftar::DRAF);
        $perUnitStatus = (clone $terkirim)->selectRaw('unit_id, status, count(*) as jumlah')->groupBy('unit_id', 'status')->get();

        // Grafik 30 hari terakhir: jumlah pendaftaran terkirim per hari.
        $mulai = now()->subDays(29)->startOfDay();
        $perHari = (clone $terkirim)->where('submitted_at', '>=', $mulai)->get(['submitted_at'])
            ->countBy(fn ($p) => $p->submitted_at->format('Y-m-d'));
        $grafik = collect(range(0, 29))->map(function ($i) use ($mulai, $perHari) {
            $tgl = $mulai->copy()->addDays($i);

            return ['tanggal' => $tgl, 'jumlah' => (int) ($perHari[$tgl->format('Y-m-d')] ?? 0)];
        });

        return view('admin.dasbor', [
            'units' => Unit::query()->orderBy('urutan')->get(),
            'perUnitStatus' => $perUnitStatus,
            'total' => (int) $perUnitStatus->sum('jumlah'),
            'perStatus' => $perUnitStatus->groupBy('status')->map->sum('jumlah'),
            'draf' => PpdbPendaftar::query()->where('status', PpdbPendaftar::DRAF)->count(),
            'grafik' => $grafik,
            'terbaru' => (clone $terkirim)->with('unit')->latest('submitted_at')->limit(6)->get(),
            'alumniMenunggu' => Alumni::query()->where('status', Alumni::MENUNGGU)->count(),
            'slideTanpaFoto' => Slide::query()->where('aktif', true)->whereNull('gambar')->count(),
            'penggunaPerPeran' => User::query()->where('is_active', true)->selectRaw('role, count(*) as n')->groupBy('role')->pluck('n', 'role'),
            'token' => InstagramToken::query()->latest('id')->first(),
            'aktivitas' => $user->bisa('aktivitas.lihat') ? ActivityLog::query()->with('user')->latest('id')->limit(8)->get() : collect(),
        ]);
    }

    private function guru(User $user): View
    {
        $sumber = SumberData::semua()->filter(fn (SumberData $s) => ($s->def['grup'] ?? null) === 'unit');

        return view('admin.dasbor-guru', [
            'unit' => $user->unit,
            'jumlah' => $sumber->map(fn (SumberData $s) => ['judul' => $s->judul(), 'ikon' => $s->def['ikon'], 'n' => $s->query($user)->count()]),
            'pengumuman' => Pengumuman::query()->untuk('guru', $user->unit_id)->limit(5)->get(),
            'aktivitas' => ActivityLog::query()->where('user_id', $user->id)->latest('id')->limit(6)->get(),
        ]);
    }

    private function siswa(User $user): View
    {
        return view('admin.dasbor-siswa', [
            'p' => $user->pendaftaran()->with(['unit', 'jalur'])->first(),
            'pengumuman' => Pengumuman::query()->untuk('siswa', $user->unit_id)->limit(5)->get(),
        ]);
    }
}
