@extends('admin.layouts.kerangka')

{{--
    Kerangka dasbor (pola shadcn-admin): sidebar berkelompok yang bisa diciutkan, topbar dengan remah roti,
    palet perintah Ctrl+K, tema terang/gelap, dan notifikasi toast. Menu disaring per izin (config/admin.php).
--}}
@php
    $user = auth()->user();
    $grupAktif = request()->route('grup') ?? (config('admin.blok')[request()->route('kunci')] ?? [])['grup'] ?? null;
    $sumberAktif = request()->route('sumber');

    // Saring menu per izin, lalu kelompokkan di bawah judulnya. Judul tanpa item tidak ditampilkan.
    $kelompok = [];
    $judul = null;
    foreach (config('admin.menu') as $m) {
        if (isset($m['judul'])) {
            $judul = $m['judul'];
            continue;
        }
        if (! $user->bisa(...$m['izin']) || (isset($m['hanya']) && ! in_array($user->role, $m['hanya'], true))) {
            continue;
        }
        $m['aktif_kah'] = isset($m['sumber'])
            ? request()->routeIs('admin.data.*') && $sumberAktif === $m['sumber']
            : request()->routeIs($m['aktif']) && (! isset($m['grup']) || $m['grup'] === $grupAktif);
        $kelompok[$judul ?? 'Umum'][] = $m;
    }
    $inisial = collect(explode(' ', $user->name))->filter()->take(2)->map(fn ($k) => mb_substr($k, 0, 1))->implode('');
@endphp

@section('kerangka')
<a class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 a-tombol-utama" href="#isi-utama">Lewati ke isi</a>
<div class="min-h-screen lg:flex">
    <aside aria-label="Navigasi dasbor" class="a-sidebar hidden lg:flex lg:flex-col lg:shrink-0 bg-surface-container-lowest border-r border-surface-container lg:sticky lg:top-0 lg:h-screen" data-admin-menu id="admin-menu">
        <div class="flex items-center gap-space-sm px-space-md h-16 border-b border-surface-container shrink-0">
            <div class="w-9 h-9 rounded-lg bg-primary text-on-primary flex items-center justify-center shrink-0">
                <span aria-hidden="true" class="material-symbols-outlined text-[22px]">school</span>
            </div>
            <div class="a-sembunyi-ciut flex flex-col leading-tight min-w-0">
                <span class="font-label-lg text-label-lg font-bold text-on-surface truncate">Dasbor Sekolah</span>
                <span class="font-label-sm text-label-sm text-on-surface-variant truncate">{{ $pengaturan['nama_singkat'] ?? '' }}</span>
            </div>
            <button aria-controls="admin-menu" class="lg:hidden ml-auto w-9 h-9 rounded-lg flex items-center justify-center hover:bg-surface-container" data-admin-menu-toggle type="button">
                <span class="sr-only">Tutup menu</span><span aria-hidden="true" class="material-symbols-outlined">close</span>
            </button>
        </div>
        <nav aria-label="Menu dasbor" class="flex-1 overflow-y-auto px-space-sm py-space-sm">
            @foreach ($kelompok as $namaKelompok => $item)
                <div class="mb-space-sm">
                    @if ($namaKelompok !== 'Umum')
                        <p class="a-sembunyi-ciut px-space-sm pt-space-sm pb-1 font-label-sm text-label-sm font-semibold text-on-surface-variant">{{ $namaKelompok }}</p>
                    @endif
                    @foreach ($item as $m)
                        <a @if ($m['aktif_kah']) aria-current="page" @endif title="{{ $m['label'] }}"
                           class="a-menu {{ $m['aktif_kah'] ? 'bg-surface-container-high text-primary font-semibold' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
                           href="{{ route($m['route'], $m['param'] ?? []) }}">
                            <span aria-hidden="true" class="material-symbols-outlined text-[20px] shrink-0">{{ $m['ikon'] }}</span>
                            <span class="a-sembunyi-ciut truncate">{{ $m['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>
        <div class="border-t border-surface-container p-space-sm shrink-0">
            <a class="a-menu text-on-surface-variant hover:bg-surface-container" href="{{ route('admin.profil') }}" title="Profil saya">
                <span class="w-8 h-8 rounded-full bg-primary-fixed text-on-primary-fixed-variant flex items-center justify-center font-label-md text-label-md font-bold shrink-0">{{ $inisial }}</span>
                <span class="a-sembunyi-ciut flex flex-col leading-tight min-w-0">
                    <span class="font-label-md text-label-md text-on-surface truncate">{{ $user->name }}</span>
                    <span class="font-label-sm text-label-sm truncate">{{ $user->namaPeran() }}{{ $user->unit ? ' • '.$user->unit->nama_singkat : '' }}</span>
                </span>
            </a>
        </div>
    </aside>

    <div class="flex-1 min-w-0 flex flex-col">
        <header class="sticky top-0 z-30 h-16 bg-surface-container-lowest/95 backdrop-blur border-b border-surface-container flex items-center justify-between gap-space-sm px-gutter-mobile md:px-space-lg">
            <div class="flex items-center gap-space-sm min-w-0">
                <button aria-controls="admin-menu" aria-expanded="false" class="lg:hidden w-10 h-10 rounded-lg flex items-center justify-center text-on-surface hover:bg-surface-container" data-admin-menu-toggle type="button">
                    <span class="sr-only">Buka menu</span><span aria-hidden="true" class="material-symbols-outlined">menu</span>
                </button>
                <button class="hidden lg:flex w-9 h-9 rounded-lg items-center justify-center text-on-surface-variant hover:bg-surface-container" data-ciutkan type="button" title="Ciutkan / lebarkan menu">
                    <span class="sr-only">Ciutkan menu</span><span aria-hidden="true" class="material-symbols-outlined">dock_to_right</span>
                </button>
                <nav aria-label="Remah roti" class="hidden md:flex items-center gap-1 font-label-md text-label-md text-on-surface-variant min-w-0">
                    <a class="hover:text-on-surface" href="{{ route('admin.dasbor') }}">Dasbor</a>
                    @hasSection('remah')
                        <span aria-hidden="true" class="material-symbols-outlined text-[16px]">chevron_right</span>@yield('remah')
                    @endif
                    @unless (request()->routeIs('admin.dasbor'))
                        <span aria-hidden="true" class="material-symbols-outlined text-[16px]">chevron_right</span>
                        <span class="text-on-surface truncate" aria-current="page">@yield('judul')</span>
                    @endunless
                </nav>
            </div>
            <div class="flex items-center gap-1 sm:gap-space-xs">
                <button class="hidden sm:flex items-center gap-space-sm h-9 w-56 rounded-lg border border-outline-variant bg-surface-container-low px-space-sm font-body-sm text-body-sm text-on-surface-variant hover:bg-surface-container" data-buka-palet type="button">
                    <span aria-hidden="true" class="material-symbols-outlined text-[18px]">search</span><span class="flex-1 text-left">Cari menu…</span>
                    <kbd class="rounded border border-outline-variant px-1.5 text-[11px] font-semibold">Ctrl K</kbd>
                </button>
                <button class="sm:hidden w-9 h-9 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container" data-buka-palet type="button">
                    <span class="sr-only">Cari menu</span><span aria-hidden="true" class="material-symbols-outlined">search</span>
                </button>
                <button class="w-9 h-9 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container" data-ganti-tema type="button" title="Tema terang / gelap">
                    <span class="sr-only">Ganti tema</span><span aria-hidden="true" class="material-symbols-outlined a-ikon-terang">dark_mode</span><span aria-hidden="true" class="material-symbols-outlined a-ikon-gelap">light_mode</span>
                </button>
                <a class="w-9 h-9 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container" href="{{ route('beranda') }}" rel="noopener" target="_blank" title="Lihat website">
                    <span class="sr-only">Lihat website</span><span aria-hidden="true" class="material-symbols-outlined">open_in_new</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="w-9 h-9 rounded-lg flex items-center justify-center text-on-surface-variant hover:bg-surface-container" title="Keluar" type="submit">
                        <span class="sr-only">Keluar</span><span aria-hidden="true" class="material-symbols-outlined">logout</span>
                    </button>
                </form>
            </div>
        </header>

        <main class="flex-1 w-full max-w-7xl mx-auto px-gutter-mobile md:px-space-lg py-space-lg" id="isi-utama">
            <div class="mb-space-lg flex flex-wrap items-end justify-between gap-space-md">
                <div class="min-w-0">
                    <h1 class="font-headline-md text-headline-md text-on-surface font-bold tracking-tight">@yield('judul')</h1>
                    @hasSection('subjudul')<p class="mt-1 font-body-sm text-body-sm text-on-surface-variant max-w-3xl">@yield('subjudul')</p>@endif
                </div>
                @hasSection('aksi')<div class="flex flex-wrap items-center gap-space-sm">@yield('aksi')</div>@endif
            </div>
            @if ($errors->any())
                <div class="mb-space-md rounded-lg bg-error-container text-on-error-container px-space-md py-2 font-body-sm text-body-sm" role="alert">
                    <p class="font-semibold flex items-center gap-1"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">error</span>Ada isian yang perlu diperbaiki:</p>
                    <ul class="list-disc pl-space-lg mt-1">
                        @foreach ($errors->all() as $galat)<li>{{ $galat }}</li>@endforeach
                    </ul>
                </div>
            @endif
            @yield('isi')
        </main>
    </div>
</div>

@if (session('status'))
    <div class="a-toast" data-toast role="status">
        <span aria-hidden="true" class="material-symbols-outlined text-[20px] text-tertiary">check_circle</span>
        <p class="flex-1">{{ session('status') }}</p>
        <button class="text-on-surface-variant hover:text-on-surface" data-tutup-toast type="button"><span class="sr-only">Tutup</span><span aria-hidden="true" class="material-symbols-outlined text-[18px]">close</span></button>
    </div>
@endif

{{-- Palet perintah (Ctrl+K / Cmd+K) --}}
<dialog aria-label="Cari menu" class="a-palet" data-palet>
    <div class="flex items-center gap-space-sm border-b border-surface-container px-space-md">
        <span aria-hidden="true" class="material-symbols-outlined text-on-surface-variant">search</span>
        <input aria-label="Ketik nama menu" class="flex-1 h-12 bg-transparent outline-none font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant" data-palet-cari placeholder="Ketik nama menu atau tindakan…" type="text">
        <kbd class="rounded border border-outline-variant px-1.5 text-[11px] font-semibold text-on-surface-variant">Esc</kbd>
    </div>
    <ul class="max-h-80 overflow-y-auto p-space-xs" data-palet-daftar role="listbox">
        @foreach ($kelompok as $namaKelompok => $item)
            @foreach ($item as $m)
                <li><a class="a-palet-item" data-kata="{{ mb_strtolower($m['label'].' '.$namaKelompok) }}" href="{{ route($m['route'], $m['param'] ?? []) }}" role="option">
                    <span aria-hidden="true" class="material-symbols-outlined text-[20px] text-on-surface-variant">{{ $m['ikon'] }}</span>
                    <span class="flex-1">{{ $m['label'] }}</span><span class="font-label-sm text-label-sm text-on-surface-variant">{{ $namaKelompok }}</span>
                </a></li>
            @endforeach
        @endforeach
        <li><a class="a-palet-item" data-kata="profil password akun saya" href="{{ route('admin.profil') }}" role="option">
            <span aria-hidden="true" class="material-symbols-outlined text-[20px] text-on-surface-variant">manage_accounts</span><span class="flex-1">Profil & password saya</span><span class="font-label-sm text-label-sm text-on-surface-variant">Akun</span>
        </a></li>
    </ul>
    <p class="hidden px-space-md py-space-md font-body-sm text-body-sm text-on-surface-variant" data-palet-kosong>Tidak ada menu yang cocok.</p>
</dialog>
@endsection
