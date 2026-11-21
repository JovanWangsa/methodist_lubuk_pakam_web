<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Support\Aktivitas;
use App\Support\PengolahGambar;
use App\Support\SumberData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Pusat "Data Unit": kartu tiap unit (jumlah data per modul) dan formulir identitas unit
 * (NPSN, akreditasi, visi, kepala sekolah, kontak). Guru hanya melihat unitnya sendiri.
 */
class UnitAdminController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $units = Unit::query()->orderBy('urutan')
            ->when($user->terbatasUnit(), fn ($q) => $q->whereKey($user->unit_id ?? 0))
            ->get();

        $sumber = SumberData::semua()->filter(fn (SumberData $s) => ($s->def['grup'] ?? null) === 'unit');
        $jumlah = [];
        foreach ($sumber as $kunci => $s) {
            $jumlah[$kunci] = $s->query($user)->selectRaw('unit_id, count(*) as n')->groupBy('unit_id')->pluck('n', 'unit_id');
        }

        return view('admin.unit.index', compact('units', 'sumber', 'jumlah'));
    }

    public function edit(Request $request, Unit $unit): View
    {
        abort_unless($request->user()->bolehKelolaUnit($unit->id), 403);

        return view('admin.unit.identitas', ['unit' => $unit, 'guru' => $unit->guru()->orderBy('nama')->get(['id', 'nama'])]);
    }

    public function update(Request $request, Unit $unit): RedirectResponse
    {
        abort_unless($request->user()->bolehKelolaUnit($unit->id), 403);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'nama_singkat' => ['required', 'string', 'max:30'],
            'label_jenjang' => ['nullable', 'string', 'max:60'],
            'rentang_usia' => ['nullable', 'string', 'max:40'],
            'deskripsi_singkat' => ['nullable', 'string', 'max:500'],
            'npsn' => ['nullable', 'digits_between:8,10'],
            'akreditasi' => ['nullable', 'string', 'max:20'],
            'nilai_akreditasi' => ['nullable', 'string', 'max:10'],
            'tahun_berdiri' => ['nullable', 'integer', 'between:1900,'.now()->format('Y')],
            'alamat' => ['nullable', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'whatsapp' => ['nullable', 'regex:/^62[0-9]{8,13}$/'],
            'email' => ['nullable', 'email', 'max:120'],
            'jam_operasional' => ['nullable', 'string', 'max:120'],
            'kuota_per_kelas' => ['nullable', 'integer', 'between:1,60'],
            'visi' => ['nullable', 'string', 'max:1000'],
            'kepala_guru_id' => ['nullable', Rule::exists('guru', 'id')->where('unit_id', $unit->id)],
            'gambar' => ['nullable', ...PengolahGambar::ATURAN],
        ], ['whatsapp.regex' => 'Nomor WhatsApp unit diawali 62 tanpa spasi, misalnya 6281234567890.']);

        if ($request->hasFile('gambar')) {
            PengolahGambar::hapus($unit->gambar);
            $data['gambar'] = PengolahGambar::simpan($request->file('gambar'), 'unit');
        } else {
            unset($data['gambar']);
        }

        // Status aktif dan halaman alumni hanya diatur pengelola semua unit.
        if ($request->user()->bisa('unit.kelola')) {
            $data['aktif'] = $request->boolean('aktif');
            $data['punya_halaman_alumni'] = $request->boolean('punya_halaman_alumni');
        }

        $unit->update($data);
        Aktivitas::catat(Aktivitas::UBAH, 'Identitas unit: '.$unit->nama, $unit->id);

        return redirect()->route('admin.unit.edit', $unit)->with('status', 'Identitas '.$unit->nama.' tersimpan.');
    }
}
