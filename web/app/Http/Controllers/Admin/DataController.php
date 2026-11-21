<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use App\Support\Aktivitas;
use App\Support\PengolahGambar;
use App\Support\SumberData;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Modul CRUD umum untuk semua sumber data di config/dasbor.php (guru, misi, fasilitas, agenda,
 * jalur PPDB, pengumuman, alumni, dst.): tabel dengan pencarian, filter, urutan, dan halaman,
 * lalu formulir tambah/ubah. Hak akses dan pembatasan unit diatur oleh App\Support\SumberData.
 */
class DataController extends Controller
{
    public function index(Request $request, string $sumber): View
    {
        $s = $this->sumber($request, $sumber);
        $user = $request->user();

        $kolomUrut = array_keys($s->def['kolom']);
        [$urut, $arah] = $s->def['urut'];
        if (in_array($request->query('urut'), $kolomUrut, true)) {
            $urut = $request->query('urut');
            $arah = $request->query('arah') === 'desc' ? 'desc' : 'asc';
        }

        $query = $s->query($user)->with($s->pakaiUnit() ? 'unit' : [])
            ->when($request->query('q'), function ($q, $cari) use ($s) {
                $q->where(function ($q) use ($s, $cari) {
                    foreach ($s->def['cari'] as $kolom) {
                        $q->orWhere($kolom, 'like', '%'.$cari.'%');
                    }
                });
            })
            ->when($s->pakaiUnit() && $request->query('unit'), fn ($q) => $q->where('unit_id', $request->query('unit')));

        foreach ($s->def['filter'] ?? [] as $kolom => $opsi) {
            $nilai = $request->query($kolom);
            if ($nilai !== null && isset($opsi[$nilai])) {
                $query->where($kolom, $nilai);
            }
        }

        return view('admin.data.index', [
            's' => $s,
            'baris' => $query->orderBy($urut, $arah)->orderBy('id')->paginate(15)->withQueryString(),
            'urut' => $urut,
            'arah' => $arah,
            'units' => $s->pakaiUnit() && ! $user->terbatasUnit() ? $s->unitTersedia($user) : collect(),
        ]);
    }

    public function create(Request $request, string $sumber): View
    {
        $s = $this->sumber($request, $sumber);
        $model = new $s->def['model'];
        $model->forceFill(collect($s->def['isian'])->filter(fn ($i) => $i['jenis'] === 'centang')->map(fn () => true)->all());
        if ($s->pakaiUnit()) {
            $model->unit_id = $request->user()->terbatasUnit() ? $request->user()->unit_id : ($request->integer('unit') ?: null);
        }

        return $this->formulir($request, $s, $model);
    }

    public function store(Request $request, string $sumber): RedirectResponse
    {
        $s = $this->sumber($request, $sumber);
        $data = $request->validate($s->aturan($request->user(), null), [], $this->namaAtribut($s));

        $baris = DB::transaction(function () use ($s, $request, $data) {
            $baris = $s->def['model']::query()->create($s->nilai($request, $data, null));
            $this->satuTahunAjaranAktif($baris);

            return $baris;
        });
        Aktivitas::catat(Aktivitas::TAMBAH, $s->judul().': '.$this->namaBaris($baris), $baris->id);

        return redirect()->route('admin.data.index', $this->parameterKembali($request, $sumber))->with('status', $s->judul().' ditambahkan.');
    }

    public function edit(Request $request, string $sumber, int $id): View
    {
        $s = $this->sumber($request, $sumber);

        return $this->formulir($request, $s, $s->query($request->user())->findOrFail($id));
    }

    public function update(Request $request, string $sumber, int $id): RedirectResponse
    {
        $s = $this->sumber($request, $sumber);
        $baris = $s->query($request->user())->findOrFail($id);
        $data = $request->validate($s->aturan($request->user(), $baris), [], $this->namaAtribut($s));

        DB::transaction(function () use ($s, $request, $data, $baris) {
            $baris->update($s->nilai($request, $data, $baris));
            $this->satuTahunAjaranAktif($baris);
        });
        Aktivitas::catat(Aktivitas::UBAH, $s->judul().': '.$this->namaBaris($baris), $baris->id);

        return redirect()->route('admin.data.index', $this->parameterKembali($request, $sumber))->with('status', $s->judul().' tersimpan.');
    }

    public function destroy(Request $request, string $sumber, int $id): RedirectResponse
    {
        $s = $this->sumber($request, $sumber);
        $baris = $s->query($request->user())->findOrFail($id);

        foreach ($s->def['isian'] as $kolom => $isian) {
            if ($isian['jenis'] === 'foto') {
                PengolahGambar::hapus($baris->{$kolom});
            }
        }
        $nama = $this->namaBaris($baris);
        $baris->delete();
        Aktivitas::catat(Aktivitas::HAPUS, $s->judul().': '.$nama, $id);

        return back()->with('status', $s->judul().' dihapus.');
    }

    private function formulir(Request $request, SumberData $s, $model): View
    {
        $user = $request->user();

        return view('admin.data.form', [
            's' => $s,
            'baris' => $model,
            'opsi' => collect($s->def['isian'])->filter(fn ($i) => $i['jenis'] === 'pilihan')->map(fn ($i, $k) => $s->opsi($k, $user)),
            'units' => $s->pakaiUnit() ? $s->unitTersedia($user) : collect(),
        ]);
    }

    private function sumber(Request $request, string $kunci): SumberData
    {
        $s = SumberData::untuk($kunci);
        abort_unless($s->bolehDibuka($request->user()), 403, 'Peran Anda tidak memiliki akses ke data ini.');
        abort_if($s->pakaiUnit() && $request->user()->terbatasUnit() && ! $request->user()->unit_id, 403, 'Akun Anda belum ditautkan ke unit. Hubungi Super Admin.');

        return $s;
    }

    /** Hanya satu tahun ajaran yang aktif. */
    private function satuTahunAjaranAktif($baris): void
    {
        if ($baris instanceof TahunAjaran && $baris->aktif) {
            TahunAjaran::query()->whereKeyNot($baris->id)->update(['aktif' => false]);
        }
    }

    /** @return array<string, string> */
    private function namaAtribut(SumberData $s): array
    {
        return collect($s->def['isian'])->map(fn ($i) => mb_strtolower($i['label']))->put('unit_id', 'unit')->all();
    }

    private function namaBaris($baris): string
    {
        return (string) ($baris->nama ?? $baris->judul ?? $baris->komponen ?? $baris->kategori ?? $baris->label ?? '#'.$baris->id);
    }

    /** @return array<string, mixed> */
    private function parameterKembali(Request $request, string $sumber): array
    {
        return ['sumber' => $sumber] + array_filter(['unit' => $request->input('kembali_unit')]);
    }
}
