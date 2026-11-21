@extends('layouts.situs')

{{--
    PPDB Langkah 2: data orang tua / wali. Markup persis desain Stitch "Hal. 27 PPDB Step 2 Informasi Orang Tua".
    Ayah dan ibu wajib. Bagian wali terbuka lewat sakelar "Tinggal bersama wali" (otomatis aktif bila di
    Langkah 1 memilih tinggal bersama wali). Teks dari blok konten ppdb.langkah2.
--}}
@section('judul', 'Pendaftaran PPDB: Langkah 2')
@section('deskripsi', 'Formulir pendaftaran siswa baru Perguruan Methodist Lubuk Pakam, langkah 2: data orang tua dan wali')
@section('main_kelas', 'w-full pt-20 lg:pt-[102px] bg-surface min-h-[calc(100vh-80px)]')
@section('tanpa_ppdb', '1')
@section('robots', 'noindex, nofollow')

@use('App\Http\Controllers\PendaftaranController')
@use('App\Support\Tautan')

@php
    $p = $pendaftar;
    $ortu = $p->orangTua->keyBy('hubungan');
    $nilai = fn (string $hubungan, string $kolom) => old("{$hubungan}.{$kolom}", $ortu[$hubungan]?->{$kolom} ?? null);
    $hp = fn (string $hubungan) => old("{$hubungan}.no_hp", PendaftaranController::tanpaKodeNegara($ortu[$hubungan]?->no_hp ?? null));
    $adaWali = (bool) old('ada_wali', $ortu->has('wali') || $p->tinggal_bersama === 'wali');
    $waliWajib = $p->tinggal_bersama === 'wali';
    $kode = 'REG-'.substr((string) ($tahunAjaran ?? now()->year), -4).'-'.str_pad((string) $p->id, 5, '0', STR_PAD_LEFT);

    $isian = 'w-full h-12 px-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all placeholder:text-outline';
    $pilihan = 'w-full h-12 px-space-md pr-10 rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md appearance-none focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all';
    $area = 'w-full p-space-md rounded-lg bg-surface-container-low text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all placeholder:text-outline';
    $label = 'block font-label-lg text-label-lg text-on-surface mb-space-xs';
    $galat = 'font-label-sm text-label-sm text-error mt-1';
    $awalan = 'inline-flex items-center px-space-md rounded-l-lg bg-surface-container text-on-surface font-label-lg text-label-lg shrink-0';
    $isianHp = 'w-full h-12 px-space-md rounded-r-lg bg-surface-container-low text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary transition-all placeholder:text-outline';

    $orangTua = [
        'ayah' => [
            'nomor' => '01', 'judul' => 'Data Ayah Kandung', 'ikon' => 'man', 'kotak' => 'bg-primary-container text-on-primary', 'warna' => 'text-primary',
            'lencana' => 'bg-surface-container-high text-primary', 'titik' => 'bg-primary',
            'nama' => 'Nama Lengkap Ayah Kandung', 'contoh' => 'Contoh: Hendrik Simanjuntak, S.E.', 'bantuan' => 'Sesuai dengan Akta Kelahiran anak atau Kartu Keluarga (KK).',
            'alamat' => 'Alamat Domisili Ayah', 'salin' => 'Samakan dengan Siswa', 'sumber' => 'siswa', 'contoh_alamat' => 'Nama jalan, nomor rumah, RT/RW, kelurahan, dan kecamatan tempat tinggal saat ini',
            'pekerjaan' => 'Pekerjaan Utama Ayah', 'pilih_kerja' => 'Pilih kelompok profesi...', 'pilih_hasil' => 'Pilih kisaran penghasilan...',
            'hp' => 'Nomor Handphone / WhatsApp Aktif Ayah', 'contoh_hp' => '812-3456-7890', 'bantuan_hp' => 'Digunakan untuk konfirmasi kelulusan dan notifikasi pembayaran tagihan SPP.',
        ],
        'ibu' => [
            'nomor' => '02', 'judul' => 'Data Ibu Kandung', 'ikon' => 'woman', 'kotak' => 'bg-secondary text-on-secondary', 'warna' => 'text-secondary',
            'lencana' => 'bg-secondary-fixed text-on-secondary-fixed', 'titik' => 'bg-secondary',
            'nama' => 'Nama Lengkap Ibu Kandung', 'contoh' => 'Contoh: Maria Christine Tambunan, M.Pd.', 'bantuan' => 'Nama lengkap wajib disertai gelar jika tertera pada dokumen resmi.',
            'alamat' => 'Alamat Domisili Ibu', 'salin' => 'Samakan dengan Domisili Ayah', 'sumber' => 'ayah', 'contoh_alamat' => 'Alamat lengkap tempat tinggal ibu kandung saat ini',
            'pekerjaan' => 'Pekerjaan Ibu', 'pilih_kerja' => 'Pilih pekerjaan...', 'pilih_hasil' => 'Pilih rentang...',
            'hp' => 'Nomor Handphone / WhatsApp Aktif Ibu', 'contoh_hp' => '813-9876-5432', 'bantuan_hp' => null,
        ],
    ];
    $ks = $k2['keabsahan'] ?? [];
    $sk = $k2['sekretariat'] ?? [];
    $ad = $k2['admisi'] ?? [];
    $br = $k2['brosur'] ?? [];
    $labelJenjang = $p->unit?->nama_singkat ?? strtoupper((string) $p->naik_ke_kelas);
@endphp

@section('konten')
<div class="flex flex-col w-full">
<div class="relative w-full overflow-hidden bg-primary text-on-primary py-space-xl">
<div class="absolute -right-20 -top-24 w-96 h-96 rounded-full bg-primary-container/40 blur-3xl pointer-events-none"></div>
<div class="absolute left-1/3 -bottom-20 w-80 h-80 rounded-full bg-secondary-container/20 blur-3xl pointer-events-none"></div>
<div class="max-w-7xl mx-auto px-gutter-mobile md:px-margin-tablet lg:px-margin relative z-10">
<div class="flex flex-col lg:flex-row lg:items-end justify-between gap-space-lg">
<div>
<div class="inline-flex items-center gap-space-xs px-space-md py-0.5 rounded-full bg-surface/10 text-on-primary font-label-sm text-label-sm mb-space-sm backdrop-blur-md">
<span class="material-symbols-outlined text-[16px] text-secondary-container">how_to_reg</span>
<span>{{ $k2['lencana'] ?? '' }} T.A. {{ $tahunAjaran }}</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-on-primary tracking-tight">{{ $k2['judul'] ?? '' }}</h1>
<p class="font-body-md text-body-md text-primary-fixed mt-space-xs max-w-2xl">
 {{ $k2['deskripsi'] ?? '' }}
 </p>
</div>
<div class="flex items-center gap-space-md bg-surface/10 backdrop-blur-md px-space-lg py-space-sm rounded-xl">
<div class="w-10 h-10 rounded-lg bg-secondary-container text-on-secondary flex items-center justify-center font-bold">
<span class="material-symbols-outlined text-[22px]">assignment_turned_in</span>
</div>
<div>
<span class="block font-label-sm text-label-sm text-primary-fixed">{{ $k2['kode_label'] ?? '' }}</span>
<span class="block font-headline-sm text-headline-sm font-bold tracking-wider text-on-primary">{{ $kode }}</span>
</div>
</div>
</div>
<!-- Step Indicator Wizard -->
<div class="mt-space-xl pt-space-lg">
<ol class="grid grid-cols-1 md:grid-cols-3 gap-space-md" aria-label="Langkah pendaftaran">
<!-- Step 1: Completed -->
<li>
<a class="flex items-center gap-space-md p-space-md rounded-xl bg-surface/10 hover:bg-surface/15 transition-all text-on-primary group" href="{{ route('ppdb.daftar') }}">
<div class="w-10 h-10 rounded-full bg-tertiary-fixed text-tertiary flex items-center justify-center font-bold shrink-0">
<span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">check</span>
</div>
<div class="min-w-0">
<span class="block font-label-sm text-label-sm text-primary-fixed">Langkah 1 • Selesai</span>
<span class="block font-headline-sm text-headline-sm text-on-primary group-hover:underline">Informasi Calon Siswa</span>
</div>
</a>
</li>
<!-- Step 2: Active -->
<li aria-current="step" class="flex items-center gap-space-md p-space-md rounded-xl bg-surface-container-lowest text-on-surface shadow-md">
<div class="w-10 h-10 rounded-full bg-secondary-container text-on-secondary flex items-center justify-center font-bold shrink-0 shadow-sm">
<span class="font-label-lg text-label-lg">02</span>
</div>
<div class="min-w-0">
<span class="block font-label-sm text-label-sm text-secondary font-semibold">Langkah 2 • Aktif</span>
<span class="block font-headline-sm text-headline-sm text-primary">Data Orang Tua / Wali</span>
</div>
</li>
<!-- Step 3: Pending -->
<li class="flex items-center gap-space-md p-space-md rounded-xl bg-surface/5 text-primary-fixed-dim/70">
<div class="w-10 h-10 rounded-full bg-surface/20 text-on-primary flex items-center justify-center font-bold shrink-0">
<span class="font-label-lg text-label-lg">03</span>
</div>
<div class="min-w-0">
<span class="block font-label-sm text-label-sm">Langkah 3 • Tahap Akhir</span>
<span class="block font-headline-sm text-headline-sm text-on-primary/80">Lampiran Dokumen Berkas</span>
</div>
</li>
</ol>
</div>
</div>
</div>
<!-- Form Content & Sidebar Section -->
<div class="max-w-7xl mx-auto px-gutter-mobile md:px-margin-tablet lg:px-margin py-space-xl w-full">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
<!-- Main Form Area (8 cols) -->
<form action="{{ route('ppdb.langkah2.simpan') }}" class="lg:col-span-8 flex flex-col gap-space-xl" id="ppdbStep2Form" method="post" novalidate data-ppdb-langkah2 data-alamat-siswa="{{ $p->alamat }}">
@csrf
@if ($errors->any())
<div class="p-space-md bg-error-container text-on-error-container rounded-xl font-body-sm text-body-sm" role="alert">
<p class="font-bold">Data belum lengkap. Periksa kembali isian yang ditandai.</p>
</div>
@endif
@foreach ($orangTua as $h => $o)
<!-- Entity: {{ $o['judul'] }} -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg md:p-space-xl transition-all">
<div class="flex items-center justify-between pb-space-md mb-space-lg">
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl {{ $o['kotak'] }} flex items-center justify-center shadow-sm">
<span class="material-symbols-outlined text-[24px]">{{ $o['ikon'] }}</span>
</div>
<div>
<span class="font-label-sm text-label-sm {{ $o['warna'] }} uppercase font-bold tracking-wider">Bagian {{ $o['nomor'] }}</span>
<h2 class="font-headline-md text-headline-md text-on-surface">{{ $o['judul'] }}</h2>
</div>
</div>
<span class="inline-flex items-center gap-space-xs px-space-sm py-0.5 rounded-full {{ $o['lencana'] }} font-label-sm text-label-sm">
<span class="w-2 h-2 rounded-full {{ $o['titik'] }}"></span>
 Wajib Diisi
 </span>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-lg">
<div class="md:col-span-2">
<label class="{{ $label }}" for="{{ $h }}_nama">
 {{ $o['nama'] }} <span class="text-error">*</span>
</label>
<div class="relative">
<input class="{{ $isian }}" id="{{ $h }}_nama" name="{{ $h }}[nama]" placeholder="{{ $o['contoh'] }}" required type="text" value="{{ $nilai($h, 'nama') }}"/>
</div>
<p class="font-label-sm text-label-sm text-on-surface-variant mt-1">{{ $o['bantuan'] }}</p>
@error("{$h}.nama")<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
<div class="md:col-span-2">
<div class="flex items-center justify-between mb-space-xs">
<label class="font-label-lg text-label-lg text-on-surface" for="{{ $h }}_alamat">
 {{ $o['alamat'] }} <span class="text-error">*</span>
</label>
<button class="text-primary hover:underline font-label-sm text-label-sm flex items-center gap-1" type="button" data-salin-alamat="{{ $o['sumber'] }}" data-tujuan="{{ $h }}_alamat">
<span class="material-symbols-outlined text-[16px]">content_copy</span>
 {{ $o['salin'] }}
 </button>
</div>
<textarea class="{{ $area }}" id="{{ $h }}_alamat" name="{{ $h }}[alamat]" placeholder="{{ $o['contoh_alamat'] }}" required rows="2">{{ $nilai($h, 'alamat') }}</textarea>
@error("{$h}.alamat")<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
<div>
<label class="{{ $label }}" for="{{ $h }}_pekerjaan">
 {{ $o['pekerjaan'] }} <span class="text-error">*</span>
</label>
<div class="relative">
<select class="{{ $pilihan }}" id="{{ $h }}_pekerjaan" name="{{ $h }}[pekerjaan]" required>
<option value="" @selected(! $nilai($h, 'pekerjaan'))>{{ $o['pilih_kerja'] }}</option>
@foreach ($pekerjaan[$h] as $kerja)
<option value="{{ $kerja }}" @selected($nilai($h, 'pekerjaan') === $kerja)>{{ $kerja }}</option>
@endforeach
</select>
<span class="material-symbols-outlined pointer-events-none absolute right-3 top-3.5 text-outline">expand_more</span>
</div>
@error("{$h}.pekerjaan")<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
<div>
<label class="{{ $label }}" for="{{ $h }}_penghasilan">
 Penghasilan Rata-rata per Bulan <span class="text-error">*</span>
</label>
<div class="relative">
<select class="{{ $pilihan }}" id="{{ $h }}_penghasilan" name="{{ $h }}[rentang_penghasilan]" required>
<option value="" @selected(! $nilai($h, 'rentang_penghasilan'))>{{ $o['pilih_hasil'] }}</option>
@foreach ($penghasilan as $kodeHasil => $teks)
@continue($h === 'ayah' && $kodeHasil === 'tidak_ada')
<option value="{{ $kodeHasil }}" @selected($nilai($h, 'rentang_penghasilan') === $kodeHasil)>{{ $teks }}</option>
@endforeach
</select>
<span class="material-symbols-outlined pointer-events-none absolute right-3 top-3.5 text-outline">expand_more</span>
</div>
@error("{$h}.rentang_penghasilan")<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
<div class="md:col-span-2">
<label class="{{ $label }}" for="{{ $h }}_hp">
 {{ $o['hp'] }} <span class="text-error">*</span>
</label>
<div class="flex">
<span class="{{ $awalan }}">
 +62
 </span>
<input class="{{ $isianHp }}" id="{{ $h }}_hp" inputmode="tel" name="{{ $h }}[no_hp]" placeholder="{{ $o['contoh_hp'] }}" required type="tel" value="{{ $hp($h) }}"/>
</div>
@if ($o['bantuan_hp'])
<p class="font-label-sm text-label-sm text-on-surface-variant mt-1">{{ $o['bantuan_hp'] }}</p>
@endif
@error("{$h}.no_hp")<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
</div>
</div>
@endforeach
<!-- Entity 3: Wali (Opsional) -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg md:p-space-xl transition-all">
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm pb-space-md mb-space-lg">
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-tertiary-container text-on-tertiary flex items-center justify-center shadow-sm">
<span class="material-symbols-outlined text-[24px]">supervised_user_circle</span>
</div>
<div>
<span class="font-label-sm text-label-sm text-tertiary uppercase font-bold tracking-wider">Bagian 03</span>
<h2 class="font-headline-md text-headline-md text-on-surface">Data Wali Siswa</h2>
</div>
</div>
<label class="relative inline-flex items-center cursor-pointer select-none">
<input class="sr-only peer" id="toggleWali" name="ada_wali" type="checkbox" value="1" @checked($adaWali) @disabled($waliWajib) data-sakelar-wali/>
@if ($waliWajib)
<input name="ada_wali" type="hidden" value="1"/>
@endif
<div class="w-11 h-6 bg-surface-container-highest peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-surface-container-lowest after:border-surface-container after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary peer-focus-visible:ring-2 peer-focus-visible:ring-primary"></div>
<span class="ml-3 font-label-md text-label-md text-on-surface">Tinggal bersama wali</span>
</label>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-lg">
 {{ $k2['wali_keterangan'] ?? '' }}@if ($waliWajib) Bagian ini wajib karena di Langkah 1 dipilih tinggal bersama wali.@endif
 </p>
<div @class(['grid-cols-1 md:grid-cols-2 gap-space-lg', 'grid' => $adaWali, 'hidden' => ! $adaWali]) id="waliFieldsContainer" data-isian-wali>
<div class="md:col-span-2">
<label class="{{ $label }}" for="wali_nama">
 Nama Lengkap Wali <span class="text-error">*</span>
</label>
<input class="{{ $isian }}" id="wali_nama" name="wali[nama]" placeholder="Nama lengkap wali beserta gelar" type="text" value="{{ $nilai('wali', 'nama') }}" data-wajib-wali/>
@error('wali.nama')<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
<div>
<label class="{{ $label }}" for="wali_hubungan">
 Hubungan Keluarga dengan Siswa <span class="text-error">*</span>
</label>
<div class="relative">
<select class="{{ $pilihan }}" id="wali_hubungan" name="wali[hubungan_keluarga]" data-wajib-wali>
<option value="" @selected(! $nilai('wali', 'hubungan_keluarga'))>Pilih hubungan...</option>
@foreach ($hubunganWali as $kodeHub => $teks)
<option value="{{ $kodeHub }}" @selected($nilai('wali', 'hubungan_keluarga') === $kodeHub)>{{ $teks }}</option>
@endforeach
</select>
<span class="material-symbols-outlined pointer-events-none absolute right-3 top-3.5 text-outline">expand_more</span>
</div>
@error('wali.hubungan_keluarga')<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
<div>
<label class="{{ $label }}" for="wali_pekerjaan">
 Pekerjaan Wali
 </label>
<input class="{{ $isian }}" id="wali_pekerjaan" name="wali[pekerjaan]" placeholder="Contoh: Manajer Operasional Perkebunan" type="text" value="{{ $nilai('wali', 'pekerjaan') }}"/>
@error('wali.pekerjaan')<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
<div class="md:col-span-2">
<label class="{{ $label }}" for="wali_alamat">
 Alamat Domisili Wali
 </label>
<textarea class="{{ $area }}" id="wali_alamat" name="wali[alamat]" placeholder="Alamat lengkap tempat tinggal wali saat ini" rows="2">{{ $nilai('wali', 'alamat') }}</textarea>
@error('wali.alamat')<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
<div>
<label class="{{ $label }}" for="wali_penghasilan">
 Penghasilan Rata-rata per Bulan
 </label>
<div class="relative">
<select class="{{ $pilihan }}" id="wali_penghasilan" name="wali[rentang_penghasilan]">
<option value="" @selected(! $nilai('wali', 'rentang_penghasilan'))>Pilih kisaran penghasilan...</option>
@foreach ($penghasilan as $kodeHasil => $teks)
@continue($kodeHasil === 'tidak_ada')
<option value="{{ $kodeHasil }}" @selected($nilai('wali', 'rentang_penghasilan') === $kodeHasil)>{{ $teks }}</option>
@endforeach
</select>
<span class="material-symbols-outlined pointer-events-none absolute right-3 top-3.5 text-outline">expand_more</span>
</div>
@error('wali.rentang_penghasilan')<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
<div>
<label class="{{ $label }}" for="wali_hp">
 Nomor HP / WhatsApp Wali <span class="text-error">*</span>
</label>
<div class="flex">
<span class="{{ $awalan }}">
 +62
 </span>
<input class="{{ $isianHp }}" id="wali_hp" inputmode="tel" name="wali[no_hp]" placeholder="852-1234-5678" type="tel" value="{{ $hp('wali') }}" data-wajib-wali/>
</div>
@error('wali.no_hp')<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
</div>
</div>
<!-- Action Navigation Buttons -->
<div class="flex flex-col-reverse sm:flex-row items-center justify-between gap-space-md pt-space-md">
<a class="w-full sm:w-auto inline-flex items-center justify-center gap-space-sm px-space-lg py-space-md rounded-lg bg-surface-container-highest text-primary font-label-lg text-label-lg hover:bg-surface-container-high transition-colors" href="{{ route('ppdb.daftar') }}">
<span class="material-symbols-outlined text-[18px]">arrow_back</span>
<span>Kembali ke Langkah 1</span>
</a>
<button class="w-full sm:w-auto inline-flex items-center justify-center gap-space-sm px-space-xl py-space-md rounded-lg bg-secondary-container text-on-secondary font-label-lg text-label-lg shadow-md hover:brightness-105 transition-all" type="submit">
<span>Lanjut ke Langkah 3: Lampiran Dokumen</span>
<span class="material-symbols-outlined text-[18px]">arrow_forward</span>
</button>
</div>
</form>
<!-- Sidebar Area (4 cols) -->
<aside class="lg:col-span-4 flex flex-col gap-space-lg">
<!-- Summary of Step 1 -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg overflow-hidden relative">
<div class="flex items-center justify-between mb-space-md pb-space-sm">
<h3 class="font-headline-sm text-headline-sm text-primary flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary-container">fact_check</span>
 Ringkasan Langkah 1
 </h3>
<a class="text-primary hover:underline font-label-sm text-label-sm" href="{{ route('ppdb.daftar') }}">Ubah</a>
</div>
<div class="space-y-space-sm font-body-sm text-body-sm">
<div class="p-space-sm rounded-lg bg-surface-container-low">
<span class="block font-label-sm text-label-sm text-on-surface-variant">Calon Siswa</span>
<span class="font-bold text-on-surface">{{ $p->namaLengkap() }}</span>
</div>
<div class="grid grid-cols-2 gap-space-sm">
<div class="p-space-sm rounded-lg bg-surface-container-low">
<span class="block font-label-sm text-label-sm text-on-surface-variant">Jenjang Dituju</span>
<span class="inline-flex items-center px-2 py-0.5 mt-0.5 rounded-full bg-primary text-on-primary font-label-sm text-label-sm font-bold">
 {{ $labelJenjang }}
 </span>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-low">
<span class="block font-label-sm text-label-sm text-on-surface-variant">Tahun Ajaran</span>
<span class="font-bold text-on-surface">{{ str_replace('/', ' / ', (string) ($p->tahunAjaran?->nama ?? $tahunAjaran)) }}</span>
</div>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-low">
<span class="block font-label-sm text-label-sm text-on-surface-variant">Tempat, Tanggal Lahir • No. HP</span>
<span class="font-bold text-on-surface">{{ $p->tempat_lahir }}, {{ $p->tanggal_lahir?->locale('id')->translatedFormat('d F Y') }} • {{ Tautan::nomorTampil($p->no_hp) }}</span>
</div>
<div class="p-space-sm rounded-lg bg-surface-container-low">
<span class="block font-label-sm text-label-sm text-on-surface-variant">Asal Sekolah</span>
<span class="font-bold text-on-surface">{{ $p->asal_sekolah }}</span>
</div>
</div>
</div>
<!-- Legal Statement & Data Privacy Card -->
<div class="bg-surface-container rounded-xl p-space-lg text-on-surface">
<div class="flex items-start gap-space-sm mb-space-sm">
<span class="material-symbols-outlined text-primary text-[24px]">gavel</span>
<h4 class="font-label-lg text-label-lg text-primary">{{ $ks['judul'] ?? '' }}</h4>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
 {{ $ks['isi'] ?? '' }}
 </p>
<div class="mt-space-md pt-space-sm flex items-center gap-space-xs font-label-sm text-label-sm text-primary">
<span class="material-symbols-outlined text-[18px]">verified_user</span>
<span>{{ $ks['catatan'] ?? '' }}</span>
</div>
</div>
<!-- Campus Visual Card -->
<div class="bg-surface-container-lowest rounded-xl shadow-sm overflow-hidden flex flex-col">
<div class="h-44 w-full bg-surface-container">
<x-foto class="w-full h-full object-cover" :src="$sk['foto'] ?? null" :alt="$sk['judul'] ?? ''" />
</div>
<div class="p-space-md">
<h5 class="font-label-lg text-label-lg text-primary">{{ $sk['judul'] ?? '' }}</h5>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
 {{ $sk['isi'] ?? '' }}
 </p>
</div>
</div>
<!-- Need Assistance Admissions Helpline -->
<div class="bg-primary-container rounded-xl p-space-lg text-on-primary shadow-sm">
<div class="flex items-center gap-space-sm mb-space-sm">
<div class="w-9 h-9 rounded-full bg-secondary-container text-on-secondary flex items-center justify-center font-bold">
<span class="material-symbols-outlined text-[20px]">support_agent</span>
</div>
<div>
<span class="block font-label-sm text-label-sm text-primary-fixed">{{ $ad['label'] ?? '' }}</span>
<h4 class="font-headline-sm text-headline-sm text-on-primary">{{ $ad['judul'] ?? '' }}</h4>
</div>
</div>
<p class="font-body-sm text-body-sm text-primary-fixed mb-space-md">
 {{ $ad['isi'] ?? '' }}
 </p>
<a class="w-full inline-flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-lg bg-surface-container-lowest text-primary font-label-lg text-label-lg hover:bg-surface-container-low transition-colors" href="{{ Tautan::whatsapp() }}" rel="noopener noreferrer" target="_blank">
<span class="material-symbols-outlined text-[20px] text-secondary">chat</span>
<span>{{ $ad['tombol'] ?? '' }}</span>
</a>
</div>
</aside>
</div>
</div>
<!-- Integrated PPDB Quick Resources Strip -->
<div class="w-full bg-surface-container-high py-space-lg">
<div class="max-w-7xl mx-auto px-gutter-mobile md:px-margin-tablet lg:px-margin">
<div class="flex flex-col md:flex-row items-center justify-between gap-space-md">
<div class="flex items-center gap-space-md">
<div class="w-12 h-12 rounded-xl bg-primary text-on-primary flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-[26px]">menu_book</span>
</div>
<div>
<h4 class="font-headline-sm text-headline-sm text-primary">{{ $br['judul'] ?? '' }}</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">{{ $br['deskripsi'] ?? '' }}</p>
</div>
</div>
<div class="flex flex-wrap items-center gap-space-sm">
<a class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-surface-container-lowest text-on-surface font-label-lg text-label-lg hover:bg-surface transition-colors shadow-sm" href="{{ Tautan::katalog() }}" rel="noopener" target="_blank">
<span class="material-symbols-outlined text-[18px] text-error">picture_as_pdf</span>
<span>{{ $br['tombol_brosur'] ?? '' }}</span>
</a>
<a class="inline-flex items-center gap-space-xs px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg hover:bg-primary-container transition-colors shadow-sm" href="{{ Tautan::panduan() }}">
<span class="material-symbols-outlined text-[18px]">help_outline</span>
<span>{{ $br['tombol_panduan'] ?? '' }}</span>
</a>
</div>
</div>
</div>
</div>
</div>
@endsection

@push('scripts')
    <script src="{{ \App\Support\Aset::url('js/ppdb.js') }}" defer></script>
@endpush
