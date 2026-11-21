<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KontenBlok;
use App\Models\Unit;
use App\Support\Aktivitas;
use App\Support\EditorBlok;
use App\Support\PengolahGambar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Modul Angka, Konten Sekolah, dan Partnership. Ketiganya mengubah blok konten JSON
 * (tabel konten_blok) dengan formulir yang sama; daftar bloknya ada di config/admin.php.
 */
class KontenController extends Controller
{
    public function index(Request $request, string $grup): View
    {
        abort_unless(config("admin.grup.{$grup}"), 404);

        $blok = collect(config('admin.blok'))->where('grup', $grup)
            ->filter(fn ($d, $kunci) => $this->boleh($request, $kunci, $d));
        abort_if($blok->isEmpty(), 403);

        return view('admin.konten.index', [
            'grup' => $grup,
            'infoGrup' => config("admin.grup.{$grup}"),
            'blok' => $blok,
            'diubah' => KontenBlok::query()->whereIn('kunci', $blok->keys())->pluck('updated_at', 'kunci'),
        ]);
    }

    public function edit(Request $request, string $kunci): View
    {
        $definisi = $this->definisi($kunci);
        abort_unless($this->boleh($request, $kunci, $definisi), 403);

        return view('admin.konten.edit', [
            'kunci' => $kunci,
            'definisi' => $definisi,
            'data' => KontenBlok::query()->where('kunci', $kunci)->value('data') ?? [],
            'editor' => EditorBlok::untuk($kunci),
        ]);
    }

    public function update(Request $request, string $kunci): RedirectResponse
    {
        $definisi = $this->definisi($kunci);
        abort_unless($this->boleh($request, $kunci, $definisi), 403);

        $request->validate([
            'data' => ['nullable', 'array'],
            'berkas' => ['nullable', 'array'],
            'berkas.*' => ['nullable'],
        ]);
        $this->validasiBerkas($request->file('berkas', []));

        $blok = KontenBlok::query()->firstOrNew(['kunci' => $kunci], ['data' => []]);
        $blok->data = EditorBlok::untuk($kunci)->gabung(
            $blok->data ?? [],
            $request->input('data', []),
            $request->file('berkas', []),
            $request->input('hapus', []),
        );
        $blok->save();

        Aktivitas::catat(Aktivitas::UBAH, 'Konten: '.$definisi['judul'], $blok->id);

        return redirect()->route('admin.konten.edit', $kunci)->with('status', $definisi['judul'].' tersimpan.');
    }

    /**
     * Blok halaman unit (unit.{kode}.*) boleh diubah pengelola semua unit, atau guru unit itu sendiri.
     * Blok lain butuh izin konten.kelola.
     *
     * @param  array<string, mixed>  $definisi
     */
    private function boleh(Request $request, string $kunci, array $definisi): bool
    {
        $user = $request->user();
        if (! isset($definisi['unit'])) {
            return $definisi['grup'] === 'unit' ? $user->bisa('unit.kelola') : $user->bisa('konten.kelola');
        }

        $unitId = Unit::query()->where('kode', $definisi['unit'])->value('id');

        return $user->bolehKelolaUnit($unitId);
    }

    /** @return array<string, mixed> */
    private function definisi(string $kunci): array
    {
        // Kunci blok berisi titik, jadi tidak bisa dibaca dengan config('admin.blok.'.$kunci).
        return config('admin.blok')[$kunci] ?? abort(404);
    }

    /** Semua file di formulir (bisa bersarang) harus gambar yang valid. */
    private function validasiBerkas(mixed $berkas, string $jalur = 'berkas'): void
    {
        foreach ((array) $berkas as $k => $isi) {
            if (is_array($isi)) {
                $this->validasiBerkas($isi, "{$jalur}.{$k}");

                continue;
            }

            validator(['gambar' => $isi], ['gambar' => ['nullable', ...PengolahGambar::ATURAN]], [], ['gambar' => 'foto'])->validate();
        }
    }
}
