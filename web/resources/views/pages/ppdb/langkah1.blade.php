@extends('layouts.situs')

{{--
    PPDB utama Langkah 1. Markup persis desain Stitch "Hal. 26 PPDB Step 1 Informasi Siswa".
    Jenjang bisa dipilih bebas (berbeda dengan PPDB khusus unit). Halaman PPDB tidak menampilkan
    banner PPDB dan kotak PPDB mengambang. Teks dari blok konten ppdb.langkah1 dan ppdb.layanan.
--}}
@section('judul', 'Pendaftaran PPDB: Langkah 1')
@section('deskripsi', 'Formulir pendaftaran siswa baru Perguruan Methodist Lubuk Pakam, langkah 1: informasi calon siswa')
@section('main_kelas', 'w-full pt-20 lg:pt-[102px] bg-surface min-h-[calc(100vh-80px)]')
@section('tanpa_ppdb', '1')

@use('App\Support\Tautan')

@php
    $by = $layanan['biaya'] ?? [];
    $gl = $layanan['gelombang'] ?? [];
    $bt = $layanan['bantuan'] ?? [];
    $kp = $layanan['kampus'] ?? [];
    $ud = $layanan['unduhan'] ?? [];
    $ay = $layanan['ayat'] ?? [];
    $nomorWa = Tautan::nomorTampil();
    $warnaNilai = ['bg-secondary', 'bg-primary', 'bg-tertiary'];
@endphp

@section('konten')
<div class="flex flex-col w-full">
<section class="relative w-full overflow-hidden bg-gradient-to-b from-surface-container-high/60 via-surface to-surface pb-space-xl">
<div class="absolute -top-32 -right-24 w-96 h-96 rounded-full bg-secondary-fixed/40 blur-3xl pointer-events-none"></div>
<div class="absolute top-48 -left-20 w-80 h-80 rounded-full bg-surface-container-highest/80 blur-2xl pointer-events-none"></div>
<div class="max-w-7xl mx-auto px-gutter-mobile md:px-margin-tablet lg:px-margin pt-space-lg relative z-10">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-xl">
<div>
<div class="inline-flex items-center gap-space-xs px-space-md py-space-xs rounded-full bg-surface-container text-primary font-label-md text-label-md mb-space-sm shadow-sm">
<span class="material-symbols-outlined text-[16px]">how_to_reg</span>
<span>Tahun Ajaran {{ $tahunAjaran }}@if ($gelombangAktif) • {{ $gelombangAktif }}@endif</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-primary tracking-tight">{{ $k1['judul'] ?? 'Formulir Pendaftaran Siswa Baru' }}</h1>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mt-space-xs">
 {{ $k1['deskripsi'] ?? '' }}
 </p>
</div>
<div class="flex items-center gap-space-sm bg-surface-container-lowest px-space-md py-space-sm rounded-xl shadow-sm text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-secondary text-[20px]">lock</span>
<span>{{ $k1['privasi'] ?? '' }}</span>
</div>
</div>
@if (session('pesan'))
<div class="mb-space-md p-space-md rounded-xl bg-secondary-fixed text-on-secondary-fixed font-body-sm text-body-sm" role="status">{{ session('pesan') }}</div>
@endif
<!-- Step Indicator Wizard -->
<div class="w-full bg-surface-container-lowest rounded-2xl p-space-md md:p-space-lg shadow-sm mb-space-xl">
<ol class="grid grid-cols-1 md:grid-cols-3 gap-space-md relative" aria-label="Langkah pendaftaran">
<!-- Step 1 (Active) -->
<li aria-current="step" class="flex items-center gap-space-md p-space-sm rounded-xl bg-primary-container text-on-primary relative shadow-md transition-all">
<div class="w-10 h-10 rounded-lg bg-surface-container-lowest text-primary flex items-center justify-center font-headline-sm text-headline-sm font-bold shrink-0">
 1
 </div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-label-sm text-on-primary-container uppercase tracking-wider">Langkah 1 (Aktif)</span>
<span class="font-headline-sm text-headline-sm truncate text-on-primary">Informasi Siswa</span>
</div>
<span class="material-symbols-outlined ml-auto text-secondary-container">edit_note</span>
</li>
<!-- Step 2 (Pending) -->
<li class="flex items-center gap-space-md p-space-sm rounded-xl bg-surface-container-low text-on-surface-variant relative">
<div class="w-10 h-10 rounded-lg bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-headline-sm text-headline-sm font-semibold shrink-0">
 2
 </div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-label-sm text-outline uppercase tracking-wider">Langkah 2</span>
<span class="font-headline-sm text-headline-sm truncate text-on-surface">Data Orang Tua / Wali</span>
</div>
<span class="material-symbols-outlined ml-auto text-outline">family_restroom</span>
</li>
<!-- Step 3 (Pending) -->
<li class="flex items-center gap-space-md p-space-sm rounded-xl bg-surface-container-low text-on-surface-variant relative">
<div class="w-10 h-10 rounded-lg bg-surface-container-highest text-on-surface-variant flex items-center justify-center font-headline-sm text-headline-sm font-semibold shrink-0">
 3
 </div>
<div class="flex flex-col min-w-0">
<span class="font-label-sm text-label-sm text-outline uppercase tracking-wider">Langkah 3</span>
<span class="font-headline-sm text-headline-sm truncate text-on-surface">Lampiran Berkas</span>
</div>
<span class="material-symbols-outlined ml-auto text-outline">upload_file</span>
</li>
</ol>
<div class="w-full bg-surface-container mt-space-md h-2 rounded-full overflow-hidden">
<div class="bg-secondary-container h-full w-1/3 rounded-full transition-all duration-500"></div>
</div>
<div class="flex justify-between items-center text-label-sm font-label-sm text-on-surface-variant mt-space-xs px-1">
<span>Progres Formulir: 33% Selesai</span>
<span class="font-semibold text-secondary">{{ $k1['estimasi'] ?? '' }}</span>
</div>
</div>
<!-- Main Two-Column Layout -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
<!-- Left: Form Module (8 cols) -->
<div class="lg:col-span-8 flex flex-col gap-space-lg">
@include('ppdb._langkah1')
<!-- Faith & Assurance Strip -->
<div class="bg-surface-container-lowest p-space-md rounded-2xl flex items-center gap-space-md shadow-sm">
<div class="w-12 h-12 rounded-xl bg-surface-container-high text-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[28px]">verified_user</span>
</div>
<div class="flex flex-col">
<span class="font-headline-sm text-headline-sm text-primary font-semibold">{{ $k1['komitmen_judul'] ?? '' }}</span>
<p class="font-body-sm text-body-sm text-on-surface-variant">
 {{ $k1['komitmen_isi'] ?? '' }}
 </p>
</div>
</div>
</div>
<!-- Right: Sidebar Information (4 cols) -->
<div class="lg:col-span-4 flex flex-col gap-space-lg">
<!-- Card: Estimasi Biaya Formulir -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm">
<div class="flex items-center gap-space-sm mb-space-md">
<div class="w-9 h-9 rounded-lg bg-secondary-fixed text-on-secondary-fixed-variant flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">payments</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-primary font-bold">{{ $by['judul'] ?? '' }}</h3>
</div>
<div class="space-y-space-sm font-body-sm text-body-sm">
@foreach ($by['rincian'] ?? [] as $r)
<div class="flex justify-between items-center py-space-xs text-on-surface-variant">
<span>{{ $r['label'] }}</span>
@if (str_starts_with($r['nilai'], 'Rp'))
<span class="font-semibold text-on-surface">{{ $r['nilai'] }}</span>
@else
<span class="font-label-sm text-label-sm text-secondary font-bold">{{ $r['nilai'] }}</span>
@endif
</div>
@endforeach
</div>
<div class="mt-space-md p-space-sm rounded-xl bg-surface-container-low flex items-start gap-space-xs">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">info</span>
<p class="font-label-sm text-label-sm text-on-surface-variant">
 {{ $by['catatan'] ?? '' }}
 </p>
</div>
</div>
<!-- Card: Jadwal Gelombang PPDB -->
<div class="bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm">
<div class="flex items-center gap-space-sm mb-space-md">
<div class="w-9 h-9 rounded-lg bg-primary-container text-on-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[20px]">event_available</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-primary font-bold">{{ $gl['judul'] ?? '' }}</h3>
</div>
<div class="space-y-space-md">
@foreach ($gl['daftar'] ?? [] as $i => $g)
@if (($g['status'] ?? '') === 'aktif')
<div class="p-space-sm rounded-xl bg-primary-container/10">
<div class="flex items-center justify-between mb-1">
<span class="font-label-lg text-label-lg text-primary font-bold">{{ $g['nama'] }}</span>
<span class="px-space-xs py-0.5 rounded-full bg-secondary-container text-on-secondary font-label-sm text-label-sm font-semibold">{{ $g['label'] }}</span>
</div>
<p class="font-label-sm text-label-sm text-on-surface-variant">{{ $g['tanggal'] }}</p>
@if (! empty($g['catatan']))
<p class="font-body-sm text-body-sm text-secondary font-medium mt-1">{{ $g['catatan'] }}</p>
@endif
</div>
@else
<div @class(['p-space-sm rounded-xl bg-surface-container-low', 'opacity-75' => ($g['status'] ?? '') === 'mendatang', 'opacity-60' => ($g['status'] ?? '') !== 'mendatang'])>
<div class="flex items-center justify-between mb-1">
<span class="font-label-lg text-label-lg text-on-surface font-semibold">{{ $g['nama'] }}</span>
<span class="px-space-xs py-0.5 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-label-sm">{{ $g['label'] }}</span>
</div>
<p class="font-label-sm text-label-sm text-on-surface-variant">{{ $g['tanggal'] }}</p>
@if (! empty($g['catatan']))
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">{{ $g['catatan'] }}</p>
@endif
</div>
@endif
@endforeach
</div>
</div>
<!-- Card: Admission Help Box -->
<div class="bg-primary-container text-on-primary rounded-2xl p-space-lg shadow-md relative overflow-hidden">
<div class="absolute -right-8 -bottom-8 w-32 h-32 rounded-full bg-white/10 pointer-events-none"></div>
<div class="flex items-center gap-space-sm mb-space-sm">
<span class="material-symbols-outlined text-[24px] text-secondary-container">support_agent</span>
<h3 class="font-headline-sm text-headline-sm text-on-primary font-bold">{{ $bt['judul'] ?? '' }}</h3>
</div>
<p class="font-body-sm text-body-sm text-on-primary-container mb-space-md">
 {{ $bt['deskripsi'] ?? '' }}
 </p>
<div class="space-y-space-sm mb-space-lg">
<a class="flex items-center gap-space-sm p-space-sm rounded-xl bg-white/10 hover:bg-white/20 transition-colors text-on-primary" href="tel:{{ preg_replace('/\D/', '', strtok($bt['telepon'] ?? '', 'e')) }}">
<span class="material-symbols-outlined text-[20px]">phone_in_talk</span>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-primary-container">{{ $bt['telepon_label'] ?? '' }}</span>
<span class="font-label-lg text-label-lg font-bold">{{ $bt['telepon'] ?? '' }}</span>
</div>
</a>
<a class="flex items-center gap-space-sm p-space-sm rounded-xl bg-white/10 hover:bg-white/20 transition-colors text-on-primary" href="{{ Tautan::whatsapp() }}" rel="noopener noreferrer" target="_blank">
<span class="material-symbols-outlined text-[20px] text-secondary-fixed">chat</span>
<div class="flex flex-col">
<span class="font-label-sm text-label-sm text-on-primary-container">{{ $bt['wa_label'] ?? '' }}</span>
<span class="font-label-lg text-label-lg font-bold">+62 {{ substr($nomorWa, 1) }}</span>
</div>
</a>
</div>
<div class="p-space-sm rounded-lg bg-black/20 text-on-primary-container font-label-sm text-label-sm">
<span>{{ $bt['jam_label'] ?? '' }}</span>
<p class="font-semibold text-on-primary mt-0.5">{{ $bt['jam'] ?? '' }}</p>
</div>
</div>
<!-- Card: School Campus Photo Preview -->
<div class="bg-surface-container-lowest rounded-2xl p-space-md shadow-sm overflow-hidden flex flex-col gap-space-sm">
<div class="w-full h-44 rounded-xl overflow-hidden relative bg-surface-container">
<x-foto class="w-full h-full object-cover" :src="$kp['foto'] ?? null" :alt="$kp['keterangan'] ?? ''" />
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
<span class="absolute bottom-3 left-3 text-white font-label-sm text-label-sm font-semibold">{{ $kp['keterangan'] ?? '' }}</span>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
 {{ $kp['deskripsi'] ?? '' }}
 </p>
</div>
</div>
</div>
<!-- Bottom Integrated PPDB Bar (Layout Terpadu) -->
<div class="mt-space-xl bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm">
<div class="flex flex-col lg:flex-row items-center justify-between gap-space-lg">
<div class="flex items-center gap-space-md">
<div class="w-14 h-14 rounded-2xl bg-primary-container text-on-primary flex items-center justify-center shrink-0 shadow-md">
<span class="material-symbols-outlined text-[32px]">download_for_offline</span>
</div>
<div>
<div class="inline-flex items-center gap-space-xs text-secondary font-label-sm text-label-sm font-bold uppercase tracking-wider mb-1">
<span>{{ $ud['label'] ?? '' }}</span>
</div>
<h4 class="font-headline-sm text-headline-sm text-primary font-bold">{{ $ud['judul'] ?? '' }}</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant max-w-xl">
 {{ $ud['deskripsi'] ?? '' }}
 </p>
</div>
</div>
<div class="flex flex-wrap items-center gap-space-md w-full lg:w-auto justify-start lg:justify-end">
<a class="px-space-lg py-3 rounded-xl bg-surface-container-high text-primary hover:bg-surface-container-highest font-label-lg text-label-lg font-semibold transition-all inline-flex items-center gap-space-xs shadow-sm" href="{{ Tautan::katalog() }}" rel="noopener" target="_blank">
<span class="material-symbols-outlined text-[20px]">picture_as_pdf</span>
<span>{{ $ud['tombol_katalog'] ?? '' }}</span>
</a>
<a class="px-space-lg py-3 rounded-xl bg-secondary-container text-on-secondary hover:brightness-105 font-label-lg text-label-lg font-semibold transition-all inline-flex items-center gap-space-xs shadow-md" href="{{ Tautan::whatsapp(null, $ud['pesan_wa'] ?? null) }}" rel="noopener noreferrer" target="_blank">
<span class="material-symbols-outlined text-[20px]">chat</span>
<span>{{ $ud['tombol_wa'] ?? '' }}: +62 {{ substr($nomorWa, 1) }}</span>
</a>
</div>
</div>
<!-- Integrated Campus Spiritual & Educational Quote -->
<div class="mt-space-lg pt-space-md bg-surface-container-low/50 rounded-xl p-space-md flex flex-col md:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-space-sm text-on-surface-variant font-body-sm text-body-sm italic">
<span class="material-symbols-outlined text-secondary text-[22px] not-italic">format_quote</span>
<span>{{ $ay['teks'] ?? '' }}</span>
</div>
<div class="flex items-center gap-space-lg text-label-sm font-label-sm text-on-surface-variant shrink-0">
@foreach ($ay['nilai'] ?? [] as $i => $n)
<span class="flex items-center gap-space-xs"><span class="w-2 h-2 rounded-full {{ $warnaNilai[$i % 3] }}"></span>{{ $n }}</span>
@endforeach
</div>
</div>
</div>
</div>
</section>
</div>
@endsection

@push('scripts')
    <script src="{{ \App\Support\Aset::url('js/ppdb.js') }}" defer></script>
@endpush
