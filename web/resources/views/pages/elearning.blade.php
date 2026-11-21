@extends('layouts.situs')

{{--
    Halaman 26: E-Learning. Atas permintaan tim, hanya kotak login dari desain Stitch "E-Learning Login"
    yang dipakai, diletakkan di tengah latar hero biru desain yang sama. Bagian lain desain (fitur,
    jadwal, papan informasi, helpdesk) tidak ditampilkan. Sesuai revisi tim: hanya tab Siswa dan Guru,
    masuk dengan username dan kata sandi dari sekolah; tidak ada akun orang tua maupun SSO Google/Microsoft. Header, banner PPDB, kotak PPDB mengambang,
    dan footer tetap tampil seperti halaman lain.

    Website tidak memeriksa sandi: formulir dikirim langsung ke LMS (lihat HalamanPublikController::elearning).
--}}
@section('judul', 'E-Learning')
@section('deskripsi', 'Masuk ke portal E-Learning Perguruan Methodist Lubuk Pakam untuk siswa, guru, dan orang tua')
@section('main_kelas', 'w-full pt-20 lg:pt-[102px] bg-surface min-h-[calc(100vh-80px)]')

@use('App\Support\Tautan')

@php
    $peran = $k['peran'] ?? [];
    $awal = $peran[0] ?? ['jenis' => 'siswa', 'identitas' => 'Username', 'contoh' => ''];
    $aktif = (bool) $loginUrl;
    $lupa = $lupaUrl ?? Tautan::whatsapp(null, 'Halo Admin, saya lupa kata sandi E-Learning.');
    $isianKelas = 'w-full pl-10 py-2.5 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus:bg-surface focus:ring-2 focus:ring-primary transition-all placeholder:text-outline disabled:cursor-not-allowed disabled:opacity-70';
@endphp

@section('konten')
<div class="flex flex-col w-full">
<section class="relative w-full overflow-hidden bg-primary text-on-primary py-space-xl px-gutter-mobile md:px-margin-tablet lg:px-margin min-h-[calc(100vh-102px)] flex items-center justify-center">
<div class="absolute inset-0 opacity-10 pointer-events-none">
<svg aria-hidden="true" class="w-full h-full" height="100%" width="100%" xmlns="http://www.w3.org/2000/svg">
<defs>
<pattern height="40" id="elearning-grid" patternUnits="userSpaceOnUse" width="40">
<path d="M 40 0 L 0 0 0 40" fill="none" stroke="currentColor" stroke-width="1"></path>
</pattern>
</defs>
<rect fill="url(#elearning-grid)" height="100%" width="100%"></rect>
</svg>
</div>
<div class="absolute -top-24 -right-24 w-96 h-96 rounded-full bg-secondary-container opacity-20 blur-3xl pointer-events-none"></div>
<div class="absolute bottom-0 left-1/3 w-80 h-80 rounded-full bg-tertiary-fixed opacity-15 blur-2xl pointer-events-none"></div>
<div class="relative z-10 w-full max-w-md">
<div class="bg-surface text-on-surface p-space-lg rounded-xl shadow-xl relative backdrop-blur-sm" data-login-elearning>
<div class="flex items-center justify-between pb-space-sm mb-space-md">
<div>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider block">{{ $k['label'] ?? '' }}</span>
<h1 class="font-headline-sm text-headline-sm text-primary font-bold">{{ $k['judul'] ?? 'Akses Portal Belajar' }}</h1>
</div>
<div class="w-10 h-10 rounded-full bg-primary-container text-on-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">lock</span>
</div>
</div>
<div aria-label="Masuk sebagai" class="grid grid-cols-2 gap-space-xs p-1 bg-surface-container-high rounded-lg mb-space-md" id="role-selector" role="tablist">
@foreach ($peran as $i => $r)
<button aria-selected="{{ $i === 0 ? 'true' : 'false' }}" @class(['py-space-xs text-center font-label-md text-label-md rounded-DEFAULT transition-all', 'bg-primary text-on-primary shadow-sm' => $i === 0, 'text-on-surface-variant hover:text-on-surface' => $i !== 0]) data-peran="{{ $r['jenis'] }}" data-label="{{ $r['identitas'] }}" data-contoh="{{ $r['contoh'] }}" id="tab-{{ $r['jenis'] }}" role="tab" type="button">
 {{ $r['label'] }}
 </button>
@endforeach
</div>
<form @if ($aktif) action="{{ $loginUrl }}" method="post" @else action="{{ $portalUrl ?? '#' }}" method="get" @endif class="space-y-space-md">
<input name="{{ $isian['peran'] }}" type="hidden" value="{{ $awal['jenis'] }}" data-isian-peran @disabled(! $aktif)/>
<div>
<label class="block font-label-md text-label-md text-on-surface font-semibold mb-1" for="identity-input" id="identity-label">
 {{ $awal['identitas'] }}
 </label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3 text-outline text-[20px]">person</span>
<input autocomplete="username" class="{{ $isianKelas }} pr-3" id="identity-input" name="{{ $isian['identitas'] }}" placeholder="{{ $awal['contoh'] }}" required type="text" @disabled(! $aktif)/>
</div>
</div>
<div>
<div class="flex items-center justify-between mb-1">
<label class="block font-label-md text-label-md text-on-surface font-semibold" for="password-input">{{ $k['sandi_label'] ?? 'Kata Sandi' }}</label>
<a class="font-label-sm text-label-sm text-secondary hover:underline" href="{{ $lupa }}" rel="noopener" target="_blank">{{ $k['lupa'] ?? 'Lupa Sandi?' }}</a>
</div>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-3 text-outline text-[20px]">key</span>
<input autocomplete="current-password" class="{{ $isianKelas }} pr-10" id="password-input" name="{{ $isian['sandi'] }}" placeholder="••••••••••••" required type="password" @disabled(! $aktif)/>
<button aria-label="Tampilkan kata sandi" class="absolute right-3 text-outline hover:text-on-surface" type="button" data-lihat-sandi @disabled(! $aktif)>
<span class="material-symbols-outlined text-[18px]" id="eye-icon">visibility</span>
</button>
</div>
</div>
<div class="flex items-center justify-between font-label-sm text-label-sm text-on-surface-variant">
<label class="flex items-center gap-space-xs cursor-pointer select-none">
<input class="w-4 h-4 rounded text-primary accent-primary" name="ingat" type="checkbox" value="1" @disabled(! $aktif)/>
<span>{{ $k['ingat'] ?? '' }}</span>
</label>
<span class="inline-flex items-center gap-0.5 text-tertiary-container font-semibold">
<span class="material-symbols-outlined text-[14px]">shield</span> {{ $k['keamanan'] ?? '' }}
 </span>
</div>
@if ($aktif)
<button class="w-full py-3 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg shadow-md hover:brightness-110 active:scale-[0.99] transition-all flex items-center justify-center gap-space-xs" type="submit">
<span>{{ $k['tombol'] ?? 'Masuk Portal Belajar' }}</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
@elseif ($portalUrl)
<p class="font-label-sm text-label-sm text-on-surface-variant">{{ $k['hanya_portal'] ?? '' }}</p>
<a class="w-full py-3 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg shadow-md hover:brightness-110 active:scale-[0.99] transition-all flex items-center justify-center gap-space-xs" href="{{ $portalUrl }}">
<span>{{ $k['tombol'] ?? 'Masuk Portal Belajar' }}</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
@else
<p class="p-space-sm rounded-lg bg-surface-container-low font-label-sm text-label-sm text-on-surface-variant flex items-start gap-space-xs" role="status">
<span class="material-symbols-outlined text-[16px] text-secondary">info</span>
<span>{{ $k['belum_tersambung'] ?? '' }}</span>
</p>
<button aria-disabled="true" class="w-full py-3 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg shadow-md opacity-60 cursor-not-allowed flex items-center justify-center gap-space-xs" disabled type="button">
<span>{{ $k['tombol'] ?? 'Masuk Portal Belajar' }}</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
@endif
</form>
<p class="mt-space-md p-space-sm rounded-lg bg-surface-container-low font-label-sm text-label-sm text-on-surface-variant flex items-start gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-primary">school</span>
<span>{{ $k['catatan'] ?? '' }}</span>
</p>
</div>
</div>
</section>
</div>
<x-banner-ppdb />
@endsection

@push('scripts')
    <script src="{{ \App\Support\Aset::url('js/elearning.js') }}" defer></script>
@endpush
