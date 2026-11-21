@extends('admin.layouts.panel')

@section('judul', 'Instagram')
@section('subjudul', 'Lima unggahan terbaru akun sekolah tampil di Homepage. Sinkron berjalan tiap 30 menit dan token diperpanjang otomatis tiap minggu.')

@section('isi')
@php
    $sisa = $token?->sisaHari();
@endphp
<div class="grid grid-cols-1 lg:grid-cols-3 gap-space-lg">
    <div class="lg:col-span-2 space-y-space-lg">
        <section class="a-kartu">
            <h2 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm">Status sambungan</h2>
            @if ($token)
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-space-md font-body-sm text-body-sm">
                    <div><dt class="text-on-surface-variant">Akun</dt><dd class="font-semibold">{{ $token->username ? '@'.$token->username : 'Tersambung' }}</dd></div>
                    <div>
                        <dt class="text-on-surface-variant">Token berlaku sampai</dt>
                        <dd @class(['font-semibold', 'text-error' => $sisa !== null && $sisa < 7])>
                            {{ $token->expires_at?->locale('id')->translatedFormat('d F Y') ?? '–' }}
                            @if ($sisa !== null) ({{ $sisa < 0 ? 'sudah kedaluwarsa' : $sisa.' hari lagi' }}) @endif
                        </dd>
                    </div>
                    <div><dt class="text-on-surface-variant">Sinkron terakhir</dt><dd class="font-semibold">{{ $token->sinkron_at?->locale('id')->diffForHumans() ?? 'Belum pernah' }}</dd></div>
                    <div><dt class="text-on-surface-variant">Diperpanjang terakhir</dt><dd class="font-semibold">{{ $token->refreshed_at?->locale('id')->translatedFormat('d F Y, H.i') ?? '–' }}</dd></div>
                </dl>
                @if ($token->galat)
                    <p class="mt-space-md p-space-sm rounded-lg bg-error-container text-on-error-container font-body-sm text-body-sm" role="alert">
                        <strong>Galat {{ $token->galat_at?->locale('id')->diffForHumans() }}:</strong> {{ $token->galat }}
                    </p>
                @endif
                <div class="mt-space-md flex flex-wrap gap-space-sm">
                    <form action="{{ route('admin.instagram.sinkron') }}" method="POST">
                        @csrf
                        <button class="a-tombol-utama" type="submit"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">sync</span> Sinkron sekarang</button>
                    </form>
                    <form action="{{ route('admin.instagram.destroy') }}" method="POST" data-konfirmasi="Putuskan sambungan Instagram? Token dan gambar unggahan yang tersimpan akan dihapus.">
                        @csrf @method('DELETE')
                        <button class="a-tombol-kedua" type="submit"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">link_off</span> Putuskan</button>
                    </form>
                </div>
            @else
                <p class="font-body-sm text-body-sm text-on-surface-variant">Belum tersambung. Homepage menampilkan 5 kartu contoh dari desain sampai token disimpan.</p>
            @endif
        </section>

        <section class="a-kartu">
            <h2 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm">{{ $token ? 'Ganti token' : 'Sambungkan akun' }}</h2>
            <form action="{{ route('admin.instagram.update') }}" class="space-y-space-sm" method="POST">
                @csrf @method('PUT')
                <div>
                    <label class="a-label" for="token">Token akses long-lived (dari App Dashboard Meta)</label>
                    <textarea autocomplete="off" class="a-input font-mono" id="token" name="token" rows="3" spellcheck="false" required></textarea>
                    <p class="a-bantuan">Token diperiksa ke Instagram, lalu disimpan terenkripsi. Token tidak pernah ditampilkan lagi.</p>
                    @error('token')<p class="a-galat">{{ $message }}</p>@enderror
                </div>
                <button class="a-tombol-utama" type="submit"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">link</span> Simpan &amp; sinkron</button>
            </form>
        </section>

        <section class="a-kartu">
            <h2 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm">Unggahan tersimpan</h2>
            @if ($posts->isEmpty())
                <p class="font-body-sm text-body-sm text-on-surface-variant">Belum ada unggahan.</p>
            @else
                <ul class="grid grid-cols-2 sm:grid-cols-5 gap-space-sm">
                    @foreach ($posts as $p)
                        <li class="rounded-lg overflow-hidden bg-surface-container-low">
                            <a href="{{ $p->permalink }}" rel="noopener" target="_blank">
                                <x-foto class="w-full aspect-square object-cover" :src="$p->gambar_lokal" :alt="\Illuminate\Support\Str::limit((string) $p->caption, 60)" />
                                <span class="block p-2 font-label-sm text-label-sm text-on-surface-variant">{{ $p->posted_at->locale('id')->translatedFormat('d M Y') }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    <aside class="a-kartu h-fit font-body-sm text-body-sm space-y-space-sm">
        <h2 class="font-headline-sm text-headline-sm text-on-surface">Cara mendapatkan token</h2>
        <ol class="list-decimal pl-5 space-y-1 text-on-surface-variant">
            <li>Pastikan akun Instagram sekolah berjenis profesional (Business atau Creator).</li>
            <li>Buka developers.facebook.com, buat aplikasi, lalu tambahkan produk <strong>Instagram</strong> (API setup with Instagram login).</li>
            <li>Di bagian <strong>Generate access tokens</strong>, tambahkan akun sekolah lalu klik Generate token.</li>
            <li>Salin token, tempel di kotak sebelah, lalu Simpan.</li>
        </ol>
        <p class="text-on-surface-variant">Token berlaku 60 hari dan diperpanjang otomatis setiap Senin. Bila perpanjangan gagal, Super Admin menerima email.</p>
        <p class="text-on-surface-variant">Sinkron membutuhkan Cron Job <code>schedule:run</code> tiap menit di cPanel (lihat deploy/README.md).</p>
    </aside>
</div>
@endsection
