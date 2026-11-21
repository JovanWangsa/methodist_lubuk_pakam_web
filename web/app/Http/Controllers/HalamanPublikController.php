<?php

namespace App\Http\Controllers;

use App\Models\InstagramPost;
use App\Models\Setting;
use App\Models\Slide;
use App\Support\KontenPublik;
use Illuminate\Contracts\View\View;

class HalamanPublikController extends Controller
{
    /**
     * Halaman 1: Home pembuka.
     */
    public function pembuka(): View
    {
        return view('pages.pembuka', [
            'slides' => KontenPublik::slides(Slide::LOKASI_PEMBUKA),
            'hero' => KontenPublik::blok('pembuka.hero'),
        ]);
    }

    /**
     * Halaman 2: Homepage (6 bagian + banner PPDB).
     */
    public function beranda(): View
    {
        $instagramBlok = KontenPublik::blok('beranda.instagram');

        return view('pages.beranda', [
            'slides' => KontenPublik::slides(Slide::LOKASI_BERANDA),
            'tombolSlide' => KontenPublik::blok('beranda.tombol_slide')['tombol'] ?? [],
            'angka' => KontenPublik::blok('beranda.angka'),
            'instagramBlok' => $instagramBlok,
            'postInstagram' => $this->postInstagram($instagramBlok),
            'angkaSekolah' => KontenPublik::blok('beranda.angka_sekolah'),
            'visiMisi' => KontenPublik::blok('beranda.visi_misi'),
            'kemitraan' => KontenPublik::blok('beranda.kemitraan'),
        ]);
    }

    /**
     * Halaman 3: Sejarah.
     */
    public function sejarah(): View
    {
        return view('pages.sejarah', [
            'hero' => KontenPublik::blok('sejarah.hero'),
            'biografi' => KontenPublik::blok('sejarah.biografi'),
            'linimasa' => KontenPublik::blok('sejarah.linimasa'),
            'visiMisi' => KontenPublik::blok('sejarah.visi_misi'),
            'galeri' => KontenPublik::blok('sejarah.galeri'),
            'foto' => KontenPublik::blok('sejarah.foto'),
        ]);
    }

    /**
     * Halaman 26: kotak login E-Learning (desain Stitch "E-Learning Login", hanya kotak loginnya).
     * Hanya siswa dan guru, masuk dengan username dan kata sandi yang diberikan sekolah (tanpa
     * akun orang tua dan tanpa SSO Google/Microsoft). LMS dibuat pengembang lain, jadi website ini
     * tidak memeriksa sandi: formulir dikirim (POST) langsung ke alamat login LMS. Tiga keadaan:
     *   - lms_login_url terisi: formulir aktif dan dikirim ke LMS;
     *   - hanya lms_url terisi: tombol membuka portal LMS (login di sana);
     *   - keduanya kosong: kotak tampil, tombol nonaktif dengan keterangan.
     */
    public function elearning(): View
    {
        $alamat = fn (string $kunci) => ($nilai = trim((string) Setting::ambil($kunci, ''))) !== '' && $nilai !== '#' ? $nilai : null;

        return view('pages.elearning', [
            'k' => KontenPublik::blok('elearning.login'),
            'loginUrl' => $alamat('lms_login_url'),
            'portalUrl' => $alamat('lms_url'),
            'lupaUrl' => $alamat('lms_lupa_url'),
            'isian' => [
                'identitas' => Setting::ambil('lms_isian_identitas') ?: 'username',
                'sandi' => Setting::ambil('lms_isian_sandi') ?: 'password',
                'peran' => Setting::ambil('lms_isian_peran') ?: 'peran',
            ],
        ]);
    }

    /**
     * Lima unggahan Instagram terbaru hasil sinkron (instagram:sinkron). Selama akun belum
     * disambungkan, yang tampil adalah lima kartu contoh dari desain dengan foto kotak abu-abu.
     *
     * @param  array<string, mixed>  $blok
     * @return list<array<string, mixed>>
     */
    private function postInstagram(array $blok): array
    {
        $posts = InstagramPost::query()->latest('posted_at')->limit(5)->get();

        if ($posts->isEmpty()) {
            return array_map(fn (array $c) => $c + ['gambar' => null, 'url' => null], $blok['contoh'] ?? []);
        }

        return $posts->map(fn (InstagramPost $p) => [
            'gambar' => $p->gambar_lokal,
            'url' => $p->permalink,
            'caption' => $p->caption,
            'tag' => null,
            'tag_ikon' => null,
            'tag_warna' => null,
            'suka' => $p->suka,
            'komentar' => $p->komentar,
            'waktu' => $p->posted_at->locale('id')->diffForHumans(),
        ])->all();
    }
}
