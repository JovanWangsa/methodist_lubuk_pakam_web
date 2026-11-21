@extends('layouts.situs')

{{--
    Halaman Unit Pendidikan (pengelompokan 4 unit): hero dan 4 kotak unit dari desain Stitch "Unit Pendidikan Utama".
    Kartu tiap unit menuju Home unit tersebut. Bagian sorotan, matriks kurikulum, dan fasilitas dihapus atas permintaan tim;
    banner PPDB di bawah tetap memakai model Homepage (sama di semua halaman).
--}}
@section('judul', 'Unit Pendidikan')
@section('deskripsi', $k['hero']['deskripsi'] ?? 'Unit pendidikan TK, SD, SMP, dan SMA')

@php
    $h = $k['hero'] ?? [];

    $tema = [
        'tk' => [
            'garis' => 'bg-tertiary-fixed-dim', 'label' => 'text-tertiary bg-tertiary-fixed', 'ikon' => 'text-tertiary',
            'masuk' => 'hover:bg-tertiary-fixed hover:text-tertiary',
        ],
        'sd' => [
            'garis' => 'bg-secondary-container', 'label' => 'text-on-secondary-container bg-secondary-fixed', 'ikon' => 'text-secondary',
            'masuk' => 'hover:bg-secondary-fixed hover:text-on-secondary-fixed',
        ],
        'smp' => [
            'garis' => 'bg-primary-container', 'label' => 'text-primary bg-surface-container-high', 'ikon' => 'text-primary',
            'masuk' => 'hover:bg-primary-container hover:text-on-primary',
        ],
        'sma' => [
            'garis' => 'bg-primary', 'label' => 'text-on-primary bg-primary', 'ikon' => 'text-primary',
            'masuk' => 'hover:bg-primary hover:text-on-primary',
        ],
    ];
@endphp

@section('konten')
<div class="flex flex-col w-full">
<!-- Hero Unit Pendidikan -->
<section class="relative w-full bg-primary text-on-primary overflow-hidden pt-space-xl pb-32">
<div class="absolute -top-32 -right-32 w-96 h-96 rounded-full bg-secondary-container/20 blur-3xl pointer-events-none"></div>
<div class="absolute bottom-0 -left-20 w-80 h-80 rounded-full bg-tertiary-fixed/10 blur-3xl pointer-events-none"></div>
<div class="max-w-7xl mx-auto px-gutter-mobile md:px-margin-tablet lg:px-margin relative z-10">
<div class="flex flex-col lg:flex-row items-start justify-between gap-space-xl">
<div class="max-w-3xl space-y-space-md">
<div class="inline-flex items-center gap-space-xs px-space-md py-space-xs rounded-full bg-surface/10 backdrop-blur-md text-secondary-fixed">
<span class="material-symbols-outlined text-[18px]">verified</span>
<span class="font-label-sm text-label-sm uppercase tracking-wider">{{ $h['lencana'] ?? '' }}</span>
</div>
<h1 class="font-display-hero-mobile text-display-hero-mobile md:font-display-hero md:text-display-hero tracking-tight text-on-primary">
 {{ $h['judul_1'] ?? '' }} <br/>
<span class="text-secondary-fixed">{{ $h['judul_2'] ?? '' }}</span>
</h1>
<p class="font-body-lg text-body-lg text-primary-fixed max-w-2xl leading-relaxed">
 {{ $h['deskripsi'] ?? '' }}
 </p>
</div>
<div class="grid grid-cols-2 gap-space-md w-full lg:w-auto bg-surface/5 p-space-md rounded-xl backdrop-blur-sm self-stretch lg:self-center">
@foreach ($h['statistik'] ?? [] as $i => $s)
<div class="bg-surface/10 p-space-md rounded-lg">
<span @class(['font-headline-lg text-headline-lg font-bold block', 'text-secondary-fixed' => in_array($i, [0, 3]), 'text-on-primary' => ! in_array($i, [0, 3])])>{{ $s['nilai'] }}</span>
<span class="font-label-sm text-label-sm text-surface-container-highest">{{ $s['label'] }}</span>
</div>
@endforeach
</div>
</div>
</div>
</section>
<!-- Kartu 4 Unit -->
<section class="max-w-7xl mx-auto px-gutter-mobile md:px-margin-tablet lg:px-margin -mt-20 relative z-20 w-full mb-space-xl">
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-lg">
@foreach ($units as $u)
@php $t = $tema[$u->kode] ?? $tema['sma']; $r = $ringkasan[$u->kode] ?? []; @endphp
<div class="group bg-surface-container-lowest rounded-xl shadow-md hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden relative">
<div class="h-2 w-full {{ $t['garis'] }}"></div>
<div class="p-space-lg flex flex-col flex-1">
<div class="flex items-center justify-between mb-space-md">
<span class="px-3 py-1 rounded-full {{ $t['label'] }} font-label-md text-label-md">{{ $r['kartu']['label'] ?? $u->jenjang }}</span>
<span class="material-symbols-outlined {{ $t['ikon'] }} text-[24px]">{{ $r['kartu']['ikon'] ?? 'school' }}</span>
</div>
<h2 class="font-headline-sm text-headline-sm text-primary mb-space-xs group-hover:text-secondary transition-colors">
 {{ $u->nama_singkat }}
 </h2>
<p class="font-label-sm text-label-sm text-on-surface-variant uppercase tracking-wider mb-space-sm">{{ $r['kartu']['tagline'] ?? '' }}</p>
<p class="font-body-sm text-body-sm text-on-surface-variant flex-1 mb-space-md">
 {{ $u->deskripsi_singkat }}
 </p>
<div class="space-y-space-xs mb-space-lg">
@foreach ($r['kartu']['poin'] ?? [] as $poin)
<div class="flex items-center gap-space-xs text-on-surface text-label-sm font-label-sm">
<span class="material-symbols-outlined text-[16px] {{ $t['ikon'] }}">check_circle</span>
<span>{{ $poin }}</span>
</div>
@endforeach
</div>
<a class="w-full inline-flex items-center justify-center gap-space-xs py-space-sm px-space-md rounded-lg bg-surface-container {{ $t['masuk'] }} text-primary font-label-lg text-label-lg transition-colors" href="{{ route('unit.home', $u) }}">
<span>Masuk ke Unit {{ strtoupper($u->kode) }}</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</a>
</div>
</div>
@endforeach
</div>
</section>
</div>
<x-banner-ppdb />
@endsection
