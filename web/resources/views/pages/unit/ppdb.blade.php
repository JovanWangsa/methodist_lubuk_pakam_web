@extends('layouts.situs')

{{--
    PPDB khusus unit. Markup persis desain Stitch "Hal 13: PPDB Khusus Unit SD". Formulir peminatan
    di desain diganti isian Langkah 1 PPDB (jenjang terkunci ke unit ini), lalu tombol Lanjut membawa ke
    Langkah 2 dan 3 di halaman PPDB utama. Isiannya sama persis dengan Langkah 1 PPDB umum (partial ppdb._langkah1).
    Halaman ini tidak menampilkan banner PPDB maupun kotak PPDB mengambang.
--}}
@section('judul', 'PPDB '.$unit->nama)
@section('deskripsi', 'Penerimaan peserta didik baru '.$unit->nama.': jalur, biaya, jadwal, dan formulir pendaftaran')
@section('main_kelas', 'w-full pt-20 lg:pt-[102px] bg-background min-h-screen')
@section('tanpa_ppdb', '1')

@use('App\Support\TeksFormat')
@use('App\Support\Tautan')

@php
    $h = $k['hero'] ?? [];
    $jl = $k['jalur'] ?? [];
    $bi = $k['biaya'] ?? [];
    $fm = $k['formulir'] ?? [];
    $dk = $k['dokumen'] ?? [];
    $mg = $k['keunggulan'] ?? [];
    $cta = $k['cta'] ?? [];

    $warnaStat = ['primary' => 'text-primary font-bold', 'aksen' => 'text-secondary-container font-extrabold'];
    $warnaJalur = [
        'secondary' => ['garis' => 'bg-secondary', 'lencana' => 'bg-secondary-fixed text-on-secondary-fixed', 'ikon' => 'text-secondary', 'poin' => 'text-secondary', 'label' => 'text-secondary'],
        'primary' => ['garis' => 'bg-primary', 'lencana' => 'bg-primary-fixed text-on-primary-fixed-variant', 'ikon' => 'text-primary', 'poin' => 'text-primary', 'label' => 'text-primary'],
        'aksen' => ['garis' => 'bg-secondary-container', 'lencana' => 'bg-secondary-fixed text-on-secondary-fixed', 'ikon' => 'text-secondary-container', 'poin' => 'text-secondary', 'label' => 'text-secondary'],
    ];
    $warnaGelombang = [
        'primary' => ['nomor' => 'bg-primary text-on-primary', 'ket' => 'font-label-sm text-[11px] text-secondary font-semibold'],
        'secondary' => ['nomor' => 'bg-secondary-container text-on-secondary-container', 'ket' => 'font-label-sm text-[11px] text-on-surface-variant'],
        'netral' => ['nomor' => 'bg-outline-variant text-on-surface', 'ket' => 'font-label-sm text-[11px] text-on-surface-variant'],
        'tertiary' => ['nomor' => 'bg-tertiary text-on-tertiary', 'ket' => 'font-label-sm text-[11px] text-tertiary-container font-semibold'],
    ];
    $warnaBiaya = ['primary' => 'bg-primary-fixed text-primary', 'secondary' => 'bg-secondary-fixed text-secondary'];

    // 02 Januari – 28 Februari 2025, atau 14 – 16 Juli 2025 bila bulannya sama.
    $rentang = function ($mulai, $selesai) {
        $mulai = $mulai->locale('id');
        $selesai = $selesai->locale('id');
        if ($mulai->isSameMonth($selesai)) {
            return $mulai->format('d').' – '.$selesai->translatedFormat('d F Y');
        }

        return $mulai->translatedFormat($mulai->isSameYear($selesai) ? 'd F' : 'd F Y').' – '.$selesai->translatedFormat('d F Y');
    };
@endphp

@section('konten')
<div class="flex flex-col w-full">
<x-unit.subnav :unit="$unit" aktif="ppdb" />
<!-- Hero PPDB Unit -->
<section class="w-full py-space-xl bg-surface-container-low relative overflow-hidden">
<div class="absolute -right-20 -top-24 w-96 h-96 rounded-full bg-secondary-fixed-dim/20 blur-3xl pointer-events-none"></div>
<div class="absolute left-10 -bottom-20 w-80 h-80 rounded-full bg-primary-fixed/30 blur-3xl pointer-events-none"></div>
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin relative z-10">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
<div class="lg:col-span-7 flex flex-col">
<div class="inline-flex items-center gap-2 px-space-md py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold w-fit mb-space-md">
<span class="material-symbols-outlined text-[15px] text-secondary">school</span>
 {{ $h['lencana'] ?? '' }}
 </div>
<h1 class="font-headline-lg text-headline-lg text-primary tracking-tight">
 {{ $h['judul'] ?? '' }}
 </h1>
<p class="font-body-lg text-body-lg text-secondary font-semibold mt-space-sm mb-space-md">
 {{ $h['slogan'] ?? '' }}
 </p>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl leading-relaxed">
 {{ $h['deskripsi'] ?? '' }}
 </p>
<div class="grid grid-cols-2 sm:grid-cols-3 gap-space-md mt-space-lg">
@foreach ($statistik as $i => $s)
<div @class(['bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col', 'col-span-2 sm:col-span-1 justify-center' => $i === 2])>
<span class="font-label-sm text-label-sm text-on-surface-variant uppercase">{{ $s->label }}</span>
<span class="font-headline-md text-headline-md {{ $warnaStat[$s->warna] ?? $warnaStat['primary'] }}">{{ $s->nilai }}</span>
<span @class(['font-label-sm text-label-sm mt-0.5', 'text-secondary font-semibold' => $i === 0, 'text-on-surface-variant' => $i > 0])>{{ $s->keterangan }}</span>
</div>
@endforeach
</div>
</div>
<div class="lg:col-span-5 relative">
<div class="relative rounded-2xl overflow-hidden shadow-xl bg-surface-container-high aspect-[4/3]">
<x-foto class="w-full h-full object-cover" :src="$h['foto'] ?? null" :alt="$h['foto_judul'] ?? ''" />
<div class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent flex items-end p-space-lg">
<div class="text-on-primary">
<span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary-fixed-dim font-bold">{{ $h['foto_label'] ?? '' }}</span>
<p class="font-headline-sm text-headline-sm font-bold">{{ $h['foto_judul'] ?? '' }}</p>
</div>
</div>
</div>
<div class="absolute -bottom-5 -left-4 bg-surface-container-lowest p-space-md rounded-xl shadow-lg flex items-center gap-space-md">
<div class="w-12 h-12 rounded-lg bg-tertiary-container flex items-center justify-center text-on-tertiary">
<span class="material-symbols-outlined text-2xl text-tertiary-fixed">verified_user</span>
</div>
<div>
<p class="font-label-lg text-label-lg font-bold text-primary">{{ $h['kartu_judul'] ?? '' }}</p>
<p class="font-label-sm text-label-sm text-on-surface-variant">{{ $h['kartu_isi'] ?? '' }}</p>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Jalur Pendaftaran -->
<section class="w-full py-space-xl bg-background">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-xl">
<div>
<span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary font-bold">{{ $jl['label'] ?? '' }}</span>
<h2 class="font-headline-lg text-headline-lg text-primary mt-1">{{ $jl['judul'] ?? 'Jalur Pendaftaran Dibuka' }}</h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-2 max-w-xl">{{ $jl['deskripsi'] ?? '' }}</p>
</div>
<div class="bg-surface-container px-space-md py-space-sm rounded-lg flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-secondary text-[18px]">info</span>
 {{ $jl['catatan'] ?? '' }}
 </div>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-space-lg">
@foreach ($jalur as $j)
@php $w = $warnaJalur[$j->warna] ?? $warnaJalur['primary']; @endphp
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm hover:shadow-md transition-all flex flex-col justify-between relative overflow-hidden group">
<div class="w-full h-2 {{ $w['garis'] }} absolute top-0 left-0"></div>
<div>
<div class="flex items-center justify-between mb-space-md">
<span class="px-space-md py-1 rounded-full {{ $w['lencana'] }} font-label-sm text-label-sm font-bold">{{ $j->label }}</span>
<span class="material-symbols-outlined {{ $w['ikon'] }} text-2xl">{{ $j->ikon }}</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-primary mb-space-xs font-bold">{{ $j->nama }}</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">{{ TeksFormat::inline($j->deskripsi) }}</p>
<ul class="space-y-space-sm font-body-sm text-body-sm text-on-surface-variant">
@foreach ($j->poin ?? [] as $poin)
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-[18px] {{ $w['poin'] }} mt-0.5">{{ $j->warna === 'aksen' ? 'stars' : 'check_circle' }}</span>
<span>{{ TeksFormat::inline($poin) }}</span>
</li>
@endforeach
</ul>
</div>
<div class="mt-space-lg pt-space-md bg-surface-container-low p-space-md rounded-xl">
<span class="font-label-sm text-label-sm {{ $w['label'] }} font-bold block">{{ $j->catatan_label }}</span>
<span class="font-body-sm text-body-sm text-on-surface font-semibold">{{ $j->catatan }}</span>
</div>
</div>
@endforeach
</div>
</div>
</section>
<!-- Rincian Biaya & Jadwal -->
<section class="w-full py-space-xl bg-surface-container">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="text-center max-w-2xl mx-auto mb-space-xl">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-secondary font-bold">{{ $bi['label'] ?? '' }}</span>
<h2 class="font-headline-lg text-headline-lg text-primary mt-1">{{ $bi['judul'] ?? '' }}</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-2">{{ $bi['deskripsi'] ?? '' }}</p>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
<div class="lg:col-span-7 flex flex-col gap-space-md">
@foreach ($biaya as $i => $b)
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm">
<div class="flex items-center justify-between pb-space-md">
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl {{ $warnaBiaya[$i % 2 === 0 ? 'primary' : 'secondary'] }} flex items-center justify-center">
<span class="material-symbols-outlined text-2xl">{{ $b->ikon ?? 'receipt_long' }}</span>
</div>
<div>
<h4 class="font-headline-sm text-headline-sm text-primary font-bold">{{ $b->komponen }}</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">{{ $b->deskripsi }}</p>
</div>
</div>
<div class="text-right">
@if ($b->label_rincian)
<span class="font-label-lg text-label-lg text-primary font-bold bg-secondary-fixed px-3 py-1 rounded-full">{{ $b->label_rincian }}</span>
@else
<span class="font-headline-sm text-headline-sm text-secondary font-extrabold">{{ $b->nominalRupiah() }}</span>
<span class="block font-label-sm text-label-sm text-on-surface-variant">{{ $b->satuan }}</span>
@endif
</div>
</div>
@if ($b->label_rincian)
<div class="mt-space-sm space-y-space-sm">
@foreach ($b->rincian ?? [] as $r)
<div class="flex items-center justify-between bg-surface-container-low p-space-sm rounded-lg text-body-sm font-body-sm">
<span class="font-semibold text-primary">{{ $r['label'] }}</span>
<span class="font-bold text-on-surface">{{ $r['nilai'] }}</span>
</div>
@endforeach
</div>
@elseif (! empty($b->rincian))
<div class="mt-space-md pt-space-md bg-surface-container-low rounded-xl p-space-md grid grid-cols-1 sm:grid-cols-2 gap-space-md text-on-surface-variant font-body-sm text-body-sm">
@foreach ($b->rincian as $r)
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-[18px] text-tertiary-container">{{ $r['ikon'] ?? 'check' }}</span>
<span>{{ $r['teks'] }}</span>
</div>
@endforeach
</div>
@endif
</div>
@endforeach
</div>
<div class="lg:col-span-5 bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm flex flex-col justify-between">
<div>
<div class="flex items-center gap-2 mb-space-md">
<span class="material-symbols-outlined text-secondary text-2xl">calendar_month</span>
<h4 class="font-headline-sm text-headline-sm text-primary font-bold">{{ $bi['jadwal_judul'] ?? 'Jadwal Seleksi' }}</h4>
</div>
<div class="space-y-space-md relative pl-6 before:absolute before:left-2.5 before:top-2 before:bottom-2 before:w-0.5 before:bg-surface-variant">
@foreach ($gelombang as $i => $g)
@php $w = $warnaGelombang[$g->warna] ?? $warnaGelombang['netral']; @endphp
<div class="relative">
<span class="w-5 h-5 rounded-full {{ $w['nomor'] }} flex items-center justify-center text-[10px] absolute -left-6 top-1">{{ $i + 1 }}</span>
<p class="font-label-lg text-label-lg text-primary font-bold">{{ $g->nama }}</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">{{ $rentang($g->mulai, $g->selesai) }}</p>
<span class="{{ $w['ket'] }}">{{ $g->keterangan }}</span>
</div>
@endforeach
</div>
</div>
<div class="mt-space-md p-space-sm bg-surface-container rounded-lg text-center">
<span class="font-label-sm text-label-sm text-on-surface-variant">{{ TeksFormat::inline($bi['jadwal_catatan'] ?? '') }}</span>
</div>
</div>
</div>
</div>
</section>
<!-- Formulir Langkah 1 & Dokumen -->
<section class="w-full py-space-xl bg-background" id="formulir">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
<div class="lg:col-span-7 bg-surface-container-lowest p-space-lg md:p-space-xl rounded-2xl shadow-md">
<div class="flex items-center gap-space-sm mb-space-md">
<div class="w-10 h-10 rounded-lg bg-primary-container text-on-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-xl text-secondary-container">assignment</span>
</div>
<div>
<h3 class="font-headline-md text-headline-md text-primary font-bold">{{ $fm['judul'] ?? 'Formulir Pendaftaran Calon Siswa' }}</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">{{ $fm['deskripsi'] ?? '' }}</p>
</div>
</div>
@include('ppdb._langkah1', ['unitTerkunci' => $unit, 'denganKepala' => false, 'kelasForm' => 'flex flex-col gap-space-xl'])
</div>
<div class="lg:col-span-5 flex flex-col gap-space-lg">
<div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm">
<div class="flex items-center gap-2 mb-space-md">
<span class="material-symbols-outlined text-secondary text-2xl">folder_shared</span>
<h3 class="font-headline-sm text-headline-sm text-primary font-bold">{{ $dk['judul'] ?? 'Dokumen Persyaratan' }}</h3>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-md">
 {{ $dk['deskripsi'] ?? '' }}
 </p>
<div class="space-y-space-sm">
@foreach ($syarat as $d)
@if ($d->khusus)
<div class="flex items-start gap-3 p-space-sm rounded-xl bg-secondary-fixed">
<span class="material-symbols-outlined text-secondary text-[20px] mt-0.5">{{ $d->ikon ?? 'history_edu' }}</span>
<div>
<p class="font-label-lg text-label-lg font-bold text-on-secondary-fixed">{{ $d->nama }}</p>
<p class="font-label-sm text-label-sm text-on-secondary-fixed-variant">{{ TeksFormat::inline($d->keterangan) }}</p>
</div>
</div>
@else
<div class="flex items-start gap-3 p-space-sm rounded-xl bg-surface-container-low">
<span class="material-symbols-outlined text-primary text-[20px] mt-0.5">{{ $d->ikon ?? 'description' }}</span>
<div>
<p class="font-label-lg text-label-lg font-bold text-on-surface">{{ $d->nama }}</p>
<p class="font-label-sm text-label-sm text-on-surface-variant">{{ TeksFormat::inline($d->keterangan) }}</p>
</div>
</div>
@endif
@endforeach
</div>
</div>
<div class="bg-gradient-to-br from-primary to-primary-container text-on-primary p-space-lg rounded-2xl shadow-md">
<span class="font-label-sm text-label-sm uppercase tracking-wider text-secondary-fixed font-bold">{{ $mg['label'] ?? '' }}</span>
<h4 class="font-headline-sm text-headline-sm font-bold mt-1 text-on-primary">{{ $mg['judul'] ?? '' }}</h4>
<p class="font-body-sm text-body-sm text-primary-fixed mt-2">
 {{ $mg['deskripsi'] ?? '' }}
 </p>
<div class="mt-space-md flex items-center gap-space-md pt-space-sm">
@foreach ($mg['poin'] ?? [] as $poin)
<div class="flex items-center gap-1 font-label-sm text-label-sm text-on-primary">
<span class="material-symbols-outlined text-secondary-fixed text-[16px]">check</span> {{ $poin }}
</div>
@endforeach
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Layanan Admisi Terpadu -->
<section class="w-full py-space-xl bg-surface-container-high relative">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="bg-surface-container-lowest rounded-2xl p-space-lg md:p-space-xl shadow-lg flex flex-col lg:flex-row items-center justify-between gap-space-lg">
<div class="max-w-2xl text-center lg:text-left">
<div class="inline-flex items-center gap-2 px-space-md py-1 rounded-full bg-secondary-fixed text-secondary font-label-sm text-label-sm font-bold mb-space-xs">
<span class="material-symbols-outlined text-[15px]">verified</span> {{ $cta['lencana'] ?? '' }}
</div>
<h3 class="font-headline-md text-headline-md text-primary font-bold">{{ $cta['judul'] ?? '' }}</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">
 {{ $cta['deskripsi'] ?? '' }}
 </p>
</div>
<div class="flex flex-wrap items-center justify-center lg:justify-end gap-space-sm w-full lg:w-auto">
<a class="inline-flex items-center gap-2 px-space-lg py-3.5 rounded-xl bg-secondary-container text-on-secondary-container font-label-lg text-label-lg font-bold hover:brightness-105 active:scale-95 transition-all shadow-md" href="{{ route('ppdb.daftar') }}">
<span class="material-symbols-outlined text-[20px]">how_to_reg</span>
 {{ $cta['tombol_daftar'] ?? 'Daftar Online PPDB Pusat' }}
 </a>
<a class="inline-flex items-center gap-2 px-space-md py-3.5 rounded-xl bg-surface-container text-primary font-label-lg text-label-lg font-bold hover:bg-surface-container-highest transition-all" href="{{ Tautan::katalog() }}" target="_blank" rel="noopener">
<span class="material-symbols-outlined text-[20px]">download</span>
 {{ $cta['tombol_brosur'] ?? '' }}
 </a>
<a class="inline-flex items-center gap-2 px-space-md py-3.5 rounded-xl bg-tertiary-container text-on-tertiary font-label-lg text-label-lg font-semibold hover:opacity-95 transition-all shadow-sm" href="{{ Tautan::whatsapp($unit->nomorWhatsapp(), $cta['pesan_wa'] ?? null) }}" target="_blank" rel="noopener">
<span class="material-symbols-outlined text-[20px] text-tertiary-fixed">chat</span>
 {{ $cta['tombol_wa'] ?? '' }}
 </a>
</div>
</div>
</div>
</section>
</div>
@endsection

@push('scripts')
    <script src="{{ \App\Support\Aset::url('js/ppdb.js') }}" defer></script>
@endpush
