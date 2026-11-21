<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstagramPost;
use App\Models\InstagramToken;
use App\Models\Setting;
use App\Services\Instagram;
use App\Support\Aktivitas;
use App\Support\PengolahGambar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

/**
 * Menyambungkan akun Instagram sekolah (Sprint 4). Admin menempel token long-lived (60 hari) dari
 * App Dashboard Meta; token diperiksa ke API, disimpan terenkripsi, lalu sinkron pertama dijalankan.
 * Sesudahnya sinkron dan perpanjangan token berjalan sendiri lewat scheduler.
 */
class InstagramController extends Controller
{
    public function edit(): View
    {
        return view('admin.instagram', [
            'token' => InstagramToken::aktif(),
            'posts' => InstagramPost::query()->latest('posted_at')->get(),
        ]);
    }

    public function update(Request $request, Instagram $instagram): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string', 'min:20', 'max:1000', 'regex:/^\S+$/'],
        ], ['token.regex' => 'Token tidak boleh berisi spasi.'], ['token' => 'token akses']);

        try {
            $profil = $instagram->profil($data['token']);
        } catch (RuntimeException $e) {
            return back()->withErrors(['token' => 'Token tidak bisa dipakai. '.$e->getMessage()]);
        }

        DB::transaction(function () use ($data, $profil) {
            InstagramToken::query()->delete();
            InstagramToken::query()->create([
                'token' => $data['token'],
                'username' => $profil['username'],
                // Token dari App Dashboard berlaku 60 hari sejak dibuat.
                'expires_at' => now()->addDays(60),
                'refreshed_at' => now(),
            ]);
            if ($profil['username']) {
                Setting::query()->updateOrCreate(['key' => 'instagram_username'], ['value' => $profil['username']]);
                Setting::query()->updateOrCreate(['key' => 'instagram_url'], ['value' => 'https://www.instagram.com/'.$profil['username'].'/']);
            }
        });
        Aktivitas::catat(Aktivitas::UBAH, 'Token Instagram @'.($profil['username'] ?? '?'));

        return $this->sinkron($instagram, 'Akun @'.($profil['username'] ?? 'Instagram').' tersambung. ');
    }

    public function sinkron(Instagram $instagram, string $awalan = ''): RedirectResponse
    {
        try {
            $jumlah = $instagram->sinkron();
        } catch (RuntimeException $e) {
            return redirect()->route('admin.instagram.edit')->with('status', $awalan.'Sinkron gagal: '.$e->getMessage());
        }

        return redirect()->route('admin.instagram.edit')->with('status', $awalan.$jumlah.' unggahan terbaru tersimpan.');
    }

    public function destroy(): RedirectResponse
    {
        DB::transaction(function () {
            InstagramToken::query()->delete();
            InstagramPost::query()->get()->each(function (InstagramPost $post) {
                PengolahGambar::hapus($post->gambar_lokal);
                $post->delete();
            });
        });
        Aktivitas::catat(Aktivitas::HAPUS, 'Sambungan Instagram');

        return redirect()->route('admin.instagram.edit')->with('status', 'Sambungan Instagram diputus. Homepage kembali menampilkan kartu contoh.');
    }
}
