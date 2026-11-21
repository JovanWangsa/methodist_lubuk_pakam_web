@extends('layouts.situs')

{{--
    Halaman Unit Pendidikan (pengelompokan 4 unit). Markup persis desain Stitch "Unit Pendidikan Utama".
    Kartu tiap unit menuju Home unit tersebut. Banner PPDB di bawah memakai model Homepage (sama di semua halaman).
--}}
@section('judul', 'Unit Pendidikan')
@section('deskripsi', $k['hero']['deskripsi'] ?? 'Unit pendidikan TK, SD, SMP, dan SMA')

@php
    $h = $k['hero'] ?? [];
    $mt = $k['matriks'] ?? [];
    $fs = $k['fasilitas'] ?? [];

    $tema = [
        'tk' => [
            'garis' => 'bg-tertiary-fixed-dim', 'label' => 'text-tertiary bg-tertiary-fixed', 'ikon' => 'text-tertiary',
            'masuk' => 'hover:bg-tertiary-fixed hover:text-tertiary',
            'lencana' => 'text-tertiary bg-tertiary-fixed', 'fitur' => 'text-tertiary',
            'tombol' => 'bg-tertiary text-on-tertiary font-label-lg text-label-lg hover:brightness-110',
            'kartu' => 'bg-tertiary-fixed flex items-center justify-center text-tertiary', 'kolom' => 'bg-tertiary-container text-on-tertiary',
        ],
        'sd' => [
            'garis' => 'bg-secondary-container', 'label' => 'text-on-secondary-container bg-secondary-fixed', 'ikon' => 'text-secondary',
            'masuk' => 'hover:bg-secondary-fixed hover:text-on-secondary-fixed',
            'lencana' => 'text-on-secondary-container bg-secondary-fixed', 'fitur' => 'text-secondary',
            'tombol' => 'bg-secondary-container text-on-secondary font-label-lg text-label-lg hover:brightness-105',
            'kartu' => 'bg-secondary-fixed flex items-center justify-center text-secondary', 'kolom' => 'bg-secondary text-on-secondary',
        ],
        'smp' => [
            'garis' => 'bg-primary-container', 'label' => 'text-primary bg-surface-container-high', 'ikon' => 'text-primary',
            'masuk' => 'hover:bg-primary-container hover:text-on-primary',
            'lencana' => 'text-primary bg-surface-container-high', 'fitur' => 'text-primary',
            'tombol' => 'bg-primary-container text-on-primary font-label-lg text-label-lg hover:brightness-110',
            'kartu' => 'bg-surface-container-highest flex items-center justify-center text-primary', 'kolom' => 'bg-primary-container text-on-primary',
        ],
        'sma' => [
            'garis' => 'bg-primary', 'label' => 'text-on-primary bg-primary', 'ikon' => 'text-primary',
            'masuk' => 'hover:bg-primary hover:text-on-primary',
            'lencana' => 'text-on-primary bg-primary', 'fitur' => 'text-primary',
            'tombol' => 'bg-primary text-on-primary font-label-lg text-label-lg hover:brightness-110',
            'kartu' => 'bg-primary flex items-center justify-center text-on-primary', 'kolom' => 'bg-primary text-on-primary',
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
<!-- Sorotan Tiap Unit (posisi gambar berselang-seling) -->
<section class="max-w-7xl mx-auto px-gutter-mobile md:px-margin-tablet lg:px-margin py-space-xl space-y-24">
@foreach ($units as $i => $u)
@php $t = $tema[$u->kode] ?? $tema['sma']; $s = $ringkasan[$u->kode]['sorotan'] ?? []; $kanan = $i % 2 === 0; @endphp
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center scroll-mt-24" id="unit-{{ $u->kode }}">
@unless ($kanan)
<div class="lg:col-span-6 relative">
<div class="w-full aspect-[4/3] rounded-2xl overflow-hidden shadow-lg bg-surface-container">
<x-foto class="w-full h-full object-cover" :src="$s['foto'] ?? $u->gambar" :alt="$s['judul'] ?? $u->nama" />
</div>
<div class="absolute -bottom-6 -right-4 bg-surface-container-lowest p-space-md rounded-xl shadow-lg flex items-center gap-space-md max-w-xs">
<div class="w-12 h-12 rounded-lg {{ $t['kartu'] }}">
<span class="material-symbols-outlined text-[24px]">{{ $s['kartu_ikon'] ?? 'star' }}</span>
</div>
<div>
<p class="font-label-lg text-label-lg text-primary">{{ $s['kartu_judul'] ?? '' }}</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">{{ $s['kartu_isi'] ?? '' }}</p>
</div>
</div>
</div>
@endunless
<div @class(['lg:col-span-6 space-y-space-md', 'order-2 lg:order-1' => $kanan])>
<div class="inline-flex items-center gap-space-xs {{ $t['lencana'] }} px-space-md py-space-xs rounded-full font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px]">{{ $s['lencana_ikon'] ?? 'school' }}</span>
<span>{{ $s['lencana'] ?? '' }}</span>
</div>
<h3 class="font-headline-lg text-headline-lg text-primary">
 {{ $s['judul'] ?? '' }}
 </h3>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
 {{ $s['deskripsi'] ?? '' }}
 </p>
<div class="grid grid-cols-2 gap-space-md pt-space-xs">
@foreach ($s['fitur'] ?? [] as $f)
<div class="p-space-md rounded-xl bg-surface-container-low">
<span class="material-symbols-outlined {{ $t['fitur'] }} text-[28px] mb-space-xs">{{ $f['ikon'] }}</span>
<h4 class="font-headline-sm text-headline-sm text-primary mb-1">{{ $f['judul'] }}</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">{{ $f['isi'] }}</p>
</div>
@endforeach
</div>
<div class="pt-space-sm">
<a class="inline-flex items-center gap-space-xs px-space-lg py-space-sm rounded-lg {{ $t['tombol'] }} transition-all" href="{{ route('unit.ppdb', $u) }}">
<span>{{ $s['tombol'] ?? 'Daftar '.$u->nama_singkat }}</span>
<span class="material-symbols-outlined text-[18px]">east</span>
</a>
</div>
</div>
@if ($kanan)
<div class="lg:col-span-6 relative order-1 lg:order-2">
<div class="w-full aspect-[4/3] rounded-2xl overflow-hidden shadow-lg bg-surface-container">
<x-foto class="w-full h-full object-cover" :src="$s['foto'] ?? $u->gambar" :alt="$s['judul'] ?? $u->nama" />
</div>
<div class="absolute -bottom-6 -left-4 bg-surface-container-lowest p-space-md rounded-xl shadow-lg flex items-center gap-space-md max-w-xs">
<div class="w-12 h-12 rounded-lg {{ $t['kartu'] }}">
<span class="material-symbols-outlined text-[24px]">{{ $s['kartu_ikon'] ?? 'star' }}</span>
</div>
<div>
<p class="font-label-lg text-label-lg text-primary">{{ $s['kartu_judul'] ?? '' }}</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">{{ $s['kartu_isi'] ?? '' }}</p>
</div>
</div>
</div>
@endif
</div>
@endforeach
</section>
<!-- Matriks Kontinum Kurikulum -->
<section class="w-full bg-surface-container-low py-space-xl">
<div class="max-w-7xl mx-auto px-gutter-mobile md:px-margin-tablet lg:px-margin">
<div class="text-center max-w-3xl mx-auto mb-space-xl">
<span class="font-label-sm text-label-sm text-secondary uppercase tracking-widest block mb-2">{{ $mt['label'] ?? '' }}</span>
<h2 class="font-headline-lg text-headline-lg text-primary mb-space-sm">
 {{ $mt['judul'] ?? '' }}
 </h2>
<p class="font-body-md text-body-md text-on-surface-variant">
 {{ $mt['deskripsi'] ?? '' }}
 </p>
</div>
<div class="overflow-x-auto rounded-xl shadow-md bg-surface-container-lowest">
<table class="w-full text-left border-collapse">
<thead>
<tr class="bg-primary text-on-primary">
<th class="p-space-md font-headline-sm text-headline-sm w-1/5" scope="col">Dimensi Capaian</th>
@foreach ($units as $u)
<th class="p-space-md font-headline-sm text-headline-sm w-1/5 {{ ($tema[$u->kode] ?? $tema['sma'])['kolom'] }}" scope="col">{{ $ringkasan[$u->kode]['matriks_label'] ?? strtoupper($u->kode) }}</th>
@endforeach
</tr>
</thead>
<tbody class="font-body-sm text-body-sm text-on-surface">
@foreach ($dimensi as $i => $d)
<tr @class(['hover:bg-surface-container-low transition-colors', 'bg-surface-container-lowest' => $i % 2 === 1])>
<td class="p-space-md font-label-lg text-primary bg-surface-container-high/40">{{ $d->nama }}</td>
@foreach ($units as $u)
<td class="p-space-md">{{ $d->capaian->firstWhere('unit_id', $u->id)?->isi }}</td>
@endforeach
</tr>
@endforeach
</tbody>
</table>
</div>
</div>
</section>
<!-- Fasilitas Terpadu -->
<section class="max-w-7xl mx-auto px-gutter-mobile md:px-margin-tablet lg:px-margin py-space-xl">
<div class="flex flex-col md:flex-row md:items-end justify-between mb-space-xl">
<div>
<span class="font-label-sm text-label-sm text-secondary uppercase tracking-widest block mb-2">{{ $fs['label'] ?? '' }}</span>
<h2 class="font-headline-lg text-headline-lg text-primary">
 {{ $fs['judul'] ?? '' }}
 </h2>
</div>
<p class="font-body-md text-body-md text-on-surface-variant max-w-md mt-4 md:mt-0">
 {{ $fs['deskripsi'] ?? '' }}
 </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-lg">
@foreach ($fasilitas as $f)
<div class="bg-surface-container-lowest rounded-xl p-space-md shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
<div class="aspect-video w-full rounded-lg overflow-hidden mb-space-md bg-surface-container">
<x-foto class="w-full h-full object-cover" :src="$f->foto" :alt="$f->nama" />
</div>
<div>
<div class="flex items-center gap-space-xs text-primary mb-space-xs">
<span class="material-symbols-outlined text-[20px]">{{ $f->ikon }}</span>
<h4 class="font-headline-sm text-headline-sm text-primary">{{ $f->nama }}</h4>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
 {{ $f->deskripsi }}
 </p>
</div>
</div>
@endforeach
</div>
</section>
</div>
<x-banner-ppdb />
@endsection
