@extends('layouts.situs')

{{--
    Home unit (TK, SD, SMP, SMA). Satu model untuk keempat unit: markup persis desain Stitch
    "Hal 10: Home Utama Unit SD" (dipilih sebagai desain Home terlengkap), dengan navigasi unit
    model TK. Teks diambil dari blok konten unit.{kode}.home, daftar diambil dari tabelnya masing-masing.
--}}
@section('judul', 'Home '.$unit->nama)
@section('deskripsi', $unit->deskripsi_singkat ?? $unit->nama)
@section('main_kelas', 'w-full pt-20 lg:pt-[102px] bg-background min-h-screen')

@use('App\Support\TeksFormat')
@use('App\Support\Tautan')

@php
    $h = $k['hero'] ?? [];
    $sb = $k['sambutan'] ?? [];
    $cta = $k['cta'] ?? [];
    $wa = Tautan::whatsapp($unit->nomorWhatsapp());

    $warnaStat = [
        'primary' => ['label' => 'text-on-surface-variant', 'ikon' => 'bg-surface-container text-primary', 'nilai' => 'text-primary'],
        'secondary' => ['label' => 'text-secondary', 'ikon' => 'bg-secondary-fixed text-on-secondary-fixed', 'nilai' => 'text-secondary'],
        'tertiary' => ['label' => 'text-on-surface-variant', 'ikon' => 'bg-surface-container text-tertiary-container text-on-tertiary-container', 'nilai' => 'text-primary'],
    ];
    $warnaSorotan = [
        'secondary' => ['ikon' => 'bg-secondary-fixed text-on-secondary-fixed', 'label' => 'text-secondary', 'catatan' => 'text-secondary'],
        'primary' => ['ikon' => 'bg-surface-container-high text-primary', 'label' => 'text-primary', 'catatan' => 'text-primary'],
        'primary-fixed' => ['ikon' => 'bg-primary-fixed text-on-primary-fixed-variant', 'label' => 'text-on-primary-fixed-variant', 'catatan' => 'text-primary'],
        'tertiary' => ['ikon' => 'bg-tertiary-fixed text-on-tertiary-fixed', 'label' => 'text-tertiary', 'catatan' => 'text-tertiary'],
    ];
    $warnaLabel = ['primary' => 'text-primary', 'secondary' => 'text-secondary', 'tertiary' => 'text-tertiary', 'primary-fixed' => 'text-on-primary-fixed-variant'];
    $warnaAvatar = ['bg-primary-container text-on-primary', 'bg-secondary-container text-on-secondary-container', 'bg-surface-tint text-on-primary'];
@endphp

@section('konten')
<div class="flex flex-col w-full">
<x-unit.subnav :unit="$unit" aktif="home" />
<!-- Hero Section -->
<section class="w-full relative overflow-hidden py-space-xl lg:py-24">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
<!-- Hero Copy -->
<div class="lg:col-span-7 flex flex-col z-10">
<div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md font-bold w-fit mb-space-md shadow-sm">
<span class="material-symbols-outlined text-[18px]">verified</span>
 {{ $h['lencana'] ?? '' }}
 </div>
<h1 class="font-display-hero-mobile text-display-hero-mobile md:font-display-hero md:text-display-hero text-primary tracking-tight leading-tight">
 {{ $h['judul_1'] ?? '' }}<span class="text-secondary">{{ $h['judul_aksen'] ?? '' }}</span>{{ $h['judul_2'] ?? '' }}
 </h1>
<p class="font-body-lg text-body-lg text-on-surface-variant mt-space-md max-w-2xl leading-relaxed">
 {{ TeksFormat::inline($h['deskripsi'] ?? '') }}
 </p>
<div class="flex flex-wrap items-center gap-space-md mt-space-xl">
<a class="inline-flex items-center justify-center gap-2 px-space-lg py-3.5 rounded-lg bg-secondary-container text-on-secondary-container font-label-lg text-label-lg font-bold shadow-md hover:brightness-105 active:scale-95 transition-all" href="{{ route('unit.ppdb', $unit) }}">
<span class="material-symbols-outlined text-[20px]">how_to_reg</span>
 {{ $h['tombol_daftar'] ?? '' }}
 </a>
<a class="inline-flex items-center justify-center gap-2 px-space-lg py-3.5 rounded-lg bg-surface-container-high text-primary font-label-lg text-label-lg font-bold hover:bg-surface-variant transition-all" href="#kurikulum-{{ $unit->kode }}">
<span class="material-symbols-outlined text-[20px]">menu_book</span>
 {{ $h['tombol_kurikulum'] ?? '' }}
 </a>
</div>
<!-- Mini trust badge -->
<div class="flex items-center gap-space-lg mt-space-xl pt-space-lg">
<div class="flex -space-x-3">
@foreach ($h['avatar'] ?? [] as $i => $teks)
<div class="w-10 h-10 rounded-full {{ $warnaAvatar[$i % 3] }} flex items-center justify-center text-label-sm font-bold shadow-sm">{{ $teks }}</div>
@endforeach
</div>
<div>
<p class="font-label-lg text-label-lg font-bold text-on-surface">{{ $h['bukti_judul'] ?? '' }}</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">{{ $h['bukti_isi'] ?? '' }}</p>
</div>
</div>
</div>
<!-- Hero Mosaic Grid -->
<div class="lg:col-span-5 relative">
<div class="grid grid-cols-2 gap-space-md">
@foreach ($h['foto'] ?? [] as $i => $foto)
<div @class(['flex flex-col gap-space-xs transform hover:-translate-y-1 transition-transform', 'mt-8' => $i % 2 === 1])>
<div class="rounded-xl overflow-hidden shadow-md aspect-[4/5] bg-surface-container-high">
<x-foto class="w-full h-full object-cover" :src="$foto['foto'] ?? null" :alt="$foto['label'] ?? ''" />
</div>
<div class="p-space-sm bg-surface-container-lowest rounded-lg shadow-sm">
<span class="font-label-sm text-label-sm font-bold text-primary flex items-center gap-1">
<span class="material-symbols-outlined text-[16px] text-secondary">{{ $foto['ikon'] ?? 'photo_camera' }}</span> {{ $foto['label'] ?? '' }}
 </span>
</div>
</div>
@endforeach
</div>
<!-- Floating Accent -->
<div class="absolute -bottom-6 -left-6 max-w-xs p-space-md bg-surface-container-lowest rounded-xl shadow-xl flex items-center gap-space-md">
<div class="w-12 h-12 rounded-lg bg-surface-container-high flex-shrink-0 flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-2xl">{{ $h['kartu']['ikon'] ?? 'local_library' }}</span>
</div>
<div>
<p class="font-label-md text-label-md font-bold text-primary">{{ $h['kartu']['judul'] ?? '' }}</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">{{ $h['kartu']['isi'] ?? '' }}</p>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Metrics / Key Institutional Facts -->
<section class="w-full bg-surface-container-low py-space-xl">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="grid grid-cols-2 lg:grid-cols-4 gap-space-md">
@foreach ($statistik as $s)
@php $w = $warnaStat[$s->warna] ?? $warnaStat['primary']; @endphp
<div class="p-space-lg bg-surface-container-lowest rounded-xl shadow-sm flex flex-col justify-between">
<div class="flex items-center justify-between mb-space-sm">
<span class="font-label-sm text-label-sm font-bold uppercase {{ $w['label'] }} tracking-wider">{{ $s->label }}</span>
<span class="w-8 h-8 rounded-full {{ $w['ikon'] }} flex items-center justify-center">
<span class="material-symbols-outlined text-[18px]">{{ $s->ikon }}</span>
</span>
</div>
<div>
<div class="font-headline-md text-headline-md font-extrabold {{ $w['nilai'] }}">{{ $s->nilai }}</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">{{ $s->keterangan }}</p>
</div>
</div>
@endforeach
</div>
</div>
</section>
<!-- Sambutan Kepala Sekolah -->
<section class="w-full py-space-xl">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="p-space-lg md:p-space-xl bg-surface-container-lowest rounded-2xl shadow-md">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
<div class="lg:col-span-4 flex flex-col items-center text-center">
<div class="relative w-56 h-56 md:w-64 md:h-64 rounded-2xl overflow-hidden shadow-lg bg-surface-container-high">
<x-foto class="w-full h-full object-cover" :src="$kepsek?->foto" :alt="$kepsek?->nama ?? ''" />
</div>
<div class="mt-space-md">
<h3 class="font-headline-sm text-headline-sm text-primary font-bold">{{ $kepsek?->nama }}</h3>
<p class="font-label-md text-label-md text-secondary font-semibold uppercase tracking-wider">Kepala Sekolah {{ $unit->nama }}</p>
<p class="font-label-sm text-label-sm text-on-surface-variant mt-0.5">{{ $sb['masa_bakti'] ?? '' }}</p>
</div>
</div>
<div class="lg:col-span-8 flex flex-col">
<div class="inline-flex items-center gap-2 text-secondary font-label-md text-label-md font-bold uppercase tracking-wider mb-space-xs">
<span class="material-symbols-outlined text-[18px]">format_quote</span>
 {{ $sb['label'] ?? '' }}
 </div>
<h2 class="font-headline-md text-headline-md text-primary leading-snug">
 {{ $sb['judul'] ?? '' }}
 </h2>
<div class="font-body-md text-body-md text-on-surface-variant space-y-space-md mt-space-md leading-relaxed">
@foreach ($sb['paragraf'] ?? [] as $paragraf)
<p>
 {{ TeksFormat::inline($paragraf) }}
 </p>
@endforeach
</div>
<div class="mt-space-lg pt-space-md flex flex-wrap items-center justify-between gap-space-md bg-surface-container-low p-space-md rounded-xl">
<div class="flex items-center gap-space-md">
<span class="material-symbols-outlined text-secondary text-3xl">{{ $sb['program_ikon'] ?? 'auto_stories' }}</span>
<div>
<p class="font-label-md text-label-md font-bold text-on-surface">{{ $sb['program_judul'] ?? '' }}</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">{{ $sb['program_isi'] ?? '' }}</p>
</div>
</div>
<a class="inline-flex items-center gap-1 font-label-md text-label-md text-primary font-bold hover:text-secondary transition-colors" href="{{ route('unit.profil', $unit) }}">
 {{ $sb['tautan'] ?? 'Baca Profil Lengkap' }} <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
</a>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Sorotan Pembelajaran -->
<section class="w-full bg-surface-container py-space-xl" id="kurikulum-{{ $unit->kode }}">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="text-center max-w-3xl mx-auto mb-space-xl">
<span class="font-label-md text-label-md font-bold uppercase tracking-wider text-secondary">{{ $k['sorotan']['label'] ?? '' }}</span>
<h2 class="font-headline-lg text-headline-lg text-primary mt-space-xs">{{ $k['sorotan']['judul'] ?? '' }}</h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-xs">
 {{ $k['sorotan']['deskripsi'] ?? '' }}
 </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-md">
@foreach ($sorotan as $p)
@php $w = $warnaSorotan[$p->warna] ?? $warnaSorotan['primary']; @endphp
<div class="p-space-lg bg-surface-container-lowest rounded-xl shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow group">
<div>
<div class="w-14 h-14 rounded-xl {{ $w['ikon'] }} flex items-center justify-center mb-space-md group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-3xl">{{ $p->ikon }}</span>
</div>
<span class="font-label-sm text-label-sm font-bold uppercase {{ $w['label'] }}">{{ $p->kategori }}</span>
<h3 class="font-headline-sm text-headline-sm text-primary font-bold mt-1">{{ $p->judul }}</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-space-sm leading-relaxed">
 {{ TeksFormat::inline($p->deskripsi) }}
 </p>
</div>
<div class="mt-space-lg pt-space-sm flex items-center gap-1 font-label-sm text-label-sm font-semibold {{ $w['catatan'] }}">
<span class="material-symbols-outlined text-[16px]">check_circle</span> {{ $p->catatan }}
 </div>
</div>
@endforeach
</div>
</div>
</section>
<!-- Galeri Dinamika Siswa -->
<section class="w-full py-space-xl">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="flex flex-col md:flex-row md:items-end justify-between mb-space-xl gap-space-md">
<div>
<span class="font-label-md text-label-md font-bold uppercase tracking-wider text-secondary">{{ $k['galeri']['label'] ?? '' }}</span>
<h2 class="font-headline-lg text-headline-lg text-primary mt-space-xs">{{ $k['galeri']['judul'] ?? '' }}</h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-xs max-w-2xl">
 {{ $k['galeri']['deskripsi'] ?? '' }}
 </p>
</div>
<a class="inline-flex items-center gap-1 font-label-lg text-label-lg font-bold text-primary hover:text-secondary transition-colors whitespace-nowrap" href="{{ route('unit.informasi', $unit) }}">
 {{ $k['galeri']['tautan'] ?? 'Lihat Semua Dokumentasi' }} <span class="material-symbols-outlined text-[18px]">photo_library</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-md">
@foreach ($galeri as $g)
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm group">
<div class="aspect-[4/3] bg-surface-container-high overflow-hidden">
<x-foto class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" :src="$g->foto" :alt="$g->judul" />
</div>
<div class="p-space-md">
<span class="font-label-sm text-label-sm font-bold {{ $warnaLabel[$g->warna] ?? 'text-primary' }} uppercase">{{ $g->kategori }}</span>
<h4 class="font-headline-sm text-headline-sm text-primary font-bold mt-1">{{ $g->judul }}</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">{{ $g->deskripsi }}</p>
</div>
</div>
@endforeach
</div>
</div>
</section>
<!-- Testimoni Orang Tua -->
<section class="w-full bg-surface-container-low py-space-xl">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="text-center max-w-3xl mx-auto mb-space-xl">
<span class="font-label-md text-label-md font-bold uppercase tracking-wider text-secondary">{{ $k['testimoni']['label'] ?? '' }}</span>
<h2 class="font-headline-lg text-headline-lg text-primary mt-space-xs">{{ $k['testimoni']['judul'] ?? '' }}</h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-xs">
 {{ $k['testimoni']['deskripsi'] ?? '' }}
 </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
@foreach ($testimoni as $t)
<div class="p-space-lg bg-surface-container-lowest rounded-xl shadow-sm flex flex-col justify-between">
<div>
<div class="flex items-center gap-1 text-secondary mb-space-md" role="img" aria-label="{{ $t->rating }} dari 5 bintang">
@for ($i = 0; $i < $t->rating; $i++)
<span class="material-symbols-outlined text-[18px]" aria-hidden="true">star</span>
@endfor
</div>
<p class="font-body-md text-body-md text-on-surface-variant italic leading-relaxed">
 "{{ $t->isi }}"
 </p>
</div>
<div class="mt-space-lg pt-space-md flex items-center gap-space-md">
<div class="w-12 h-12 rounded-full bg-surface-container-high flex items-center justify-center font-bold {{ $warnaLabel[$t->warna] ?? 'text-primary' }}">
 {{ $t->inisial }}
 </div>
<div>
<p class="font-label-lg text-label-lg font-bold text-primary">{{ $t->nama }}</p>
<p class="font-label-sm text-label-sm text-on-surface-variant">{{ $t->peran }}</p>
</div>
</div>
</div>
@endforeach
</div>
</div>
</section>
<!-- Komponen PPDB Bawah Terpadu Khusus Unit -->
<section class="w-full py-space-xl bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="p-space-lg md:p-space-xl bg-primary text-on-primary rounded-2xl shadow-xl relative overflow-hidden">
<div class="absolute -right-16 -top-16 w-80 h-80 rounded-full bg-primary-container opacity-30 pointer-events-none"></div>
<div class="absolute -left-12 -bottom-12 w-64 h-64 rounded-full bg-secondary opacity-15 pointer-events-none"></div>
<div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
<div class="lg:col-span-7 flex flex-col">
<div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold uppercase tracking-wider w-fit mb-space-sm">
<span class="material-symbols-outlined text-[16px]">notifications_active</span> {{ $cta['lencana'] ?? '' }}
 </div>
<h2 class="font-headline-lg text-headline-lg text-on-primary font-extrabold leading-tight">
 {{ $cta['judul'] ?? '' }}
 </h2>
<p class="font-body-md text-body-md text-primary-fixed mt-space-sm max-w-xl leading-relaxed">
 {{ $cta['deskripsi'] ?? '' }}
 </p>
<div class="flex flex-wrap items-center gap-space-md mt-space-md font-label-sm text-label-sm text-primary-fixed">
@foreach ($cta['poin'] ?? [] as $poin)
<span class="flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-secondary-container">check_circle</span> {{ $poin }}</span>
@endforeach
</div>
</div>
<div class="lg:col-span-5 flex flex-col gap-space-sm w-full">
<a class="w-full inline-flex items-center justify-between px-space-lg py-4 rounded-xl bg-secondary-container text-on-secondary-container font-label-lg text-label-lg font-bold shadow-md hover:brightness-105 active:scale-95 transition-all" href="{{ route('unit.ppdb', $unit) }}">
<span class="flex items-center gap-2">
<span class="material-symbols-outlined text-2xl">app_registration</span>
 {{ $cta['tombol_daftar'] ?? '' }}
 </span>
<span class="material-symbols-outlined text-[20px]">arrow_forward</span>
</a>
<a class="w-full inline-flex items-center justify-between px-space-lg py-3.5 rounded-xl bg-primary-container text-on-primary font-label-lg text-label-lg font-semibold hover:bg-opacity-90 transition-all" href="{{ Tautan::katalog() }}" target="_blank" rel="noopener">
<span class="flex items-center gap-2">
<span class="material-symbols-outlined text-xl">picture_as_pdf</span>
 {{ $cta['tombol_brosur'] ?? '' }}
 </span>
<span class="material-symbols-outlined text-[20px]">download</span>
</a>
<a class="w-full inline-flex items-center justify-between px-space-lg py-3.5 rounded-xl bg-surface-container-lowest text-primary font-label-lg text-label-lg font-bold hover:bg-surface-container transition-all" href="{{ $wa }}" target="_blank" rel="noopener">
<span class="flex items-center gap-2">
<span class="material-symbols-outlined text-xl text-secondary">chat</span>
 {{ $cta['tombol_wa'] ?? '' }}
 </span>
<span class="font-label-sm text-label-sm text-on-surface-variant font-normal">{{ Tautan::nomorTampil($unit->nomorWhatsapp()) }}</span>
</a>
</div>
</div>
</div>
</div>
</section>
</div>
<x-banner-ppdb />
@endsection
