@extends('layouts.situs')

{{--
    PPDB Langkah 3: unggah berkas dan konfirmasi akhir. Markup persis desain Stitch
    "Hal. 28 PPDB Step 3 Lampiran Dokumen Submit". KK dan akta wajib (maks. 5 MB), ijazah/SKL dan
    sertifikat prestasi opsional, dua pernyataan wajib dicentang. Teks dari blok konten ppdb.langkah3.
--}}
@section('judul', 'Pendaftaran PPDB: Langkah 3')
@section('deskripsi', 'Formulir pendaftaran siswa baru Perguruan Methodist Lubuk Pakam, langkah 3: unggah berkas dan kirim')
@section('main_kelas', 'w-full pt-20 lg:pt-[102px] bg-surface min-h-[calc(100vh-80px)]')
@section('tanpa_ppdb', '1')
@section('robots', 'noindex, nofollow')

@use('App\Support\TeksFormat')
@use('App\Support\Tautan')

@php
    $p = $pendaftar;
    $sudah = $p->dokumen->keyBy('jenis');
    $kl = $k3['kelengkapan'] ?? [];
    $ad = $k3['admisi'] ?? [];
    $lk = $k3['lokasi'] ?? [];
    $ud = $k3['unduhan'] ?? [];
    $tb = $k3['tambahan'] ?? [];
    $pn = $k3['pernyataan'] ?? [];
    $wajib = [
        'kk' => ['ikon' => 'badge', 'ikon_unggah' => 'cloud_upload', 'ikon_berkas' => 'picture_as_pdf', 'ikon_catatan' => 'check_box'],
        'akta' => ['ikon' => 'child_care', 'ikon_unggah' => 'file_present', 'ikon_berkas' => 'description', 'ikon_catatan' => 'info'],
    ];
    $tambahan = [
        'ijazah' => ['ikon' => 'school', 'warna' => 'text-primary'],
        'sertifikat' => ['ikon' => 'workspace_premium', 'warna' => 'text-secondary-container'],
    ];
    $jumlahWajib = collect(array_keys($wajib))->filter(fn ($j) => $sudah->has($j))->count();
    $ukuran = fn ($byte) => number_format($byte / 1048576, 2, '.', '').' MB';
@endphp

@section('konten')
<div class="flex flex-col w-full">
<div class="relative w-full overflow-hidden bg-primary text-on-primary py-space-xl">
<div class="absolute inset-0 opacity-10 pointer-events-none bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:16px_16px]"></div>
<div class="max-w-7xl mx-auto px-gutter-mobile md:px-margin-tablet lg:px-margin relative z-10">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md">
<div>
<div class="inline-flex items-center gap-space-xs px-space-md py-space-xs rounded-full bg-surface-container-highest/20 text-on-primary-container font-label-sm text-label-sm mb-space-sm backdrop-blur-md">
<span class="material-symbols-outlined text-[16px]">how_to_reg</span>
<span>Tahun Ajaran {{ $tahunAjaran }}@if ($gelombangAktif) • {{ $gelombangAktif }}@endif</span>
</div>
<h1 class="font-headline-lg text-headline-lg font-bold tracking-tight text-on-primary">
 {{ $k3['judul'] ?? '' }}
 </h1>
<p class="font-body-md text-body-md text-on-primary-container max-w-2xl mt-space-xs">
 {{ $k3['deskripsi'] ?? '' }}
 </p>
</div>
<div class="flex items-center gap-space-sm bg-surface-container-lowest/10 backdrop-blur-md px-space-md py-space-sm rounded-xl">
<span class="material-symbols-outlined text-secondary-container text-[28px]">lock</span>
<div class="text-left">
<p class="font-label-sm text-label-sm text-surface-container-highest">{{ $k3['enkripsi_1'] ?? '' }}</p>
<p class="font-label-md text-label-md text-on-primary font-semibold">{{ $k3['enkripsi_2'] ?? '' }}</p>
</div>
</div>
</div>
</div>
</div>
<div class="max-w-7xl mx-auto px-gutter-mobile md:px-margin-tablet lg:px-margin py-space-lg w-full">
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-md md:p-space-lg">
<ol class="grid grid-cols-1 md:grid-cols-3 gap-space-md relative" aria-label="Langkah pendaftaran">
<li>
<a class="flex items-center gap-space-md p-space-sm rounded-lg bg-surface-container-low transition-all" href="{{ route('ppdb.daftar') }}">
<div class="w-10 h-10 rounded-full bg-tertiary-container text-on-tertiary flex items-center justify-center font-bold">
<span class="material-symbols-outlined text-[20px]">check</span>
</div>
<div>
<div class="flex items-center gap-space-xs">
<span class="font-label-sm text-label-sm text-tertiary-container font-semibold">SELESAI</span>
<span class="material-symbols-outlined text-[14px] text-tertiary-container">verified</span>
</div>
<p class="font-label-lg text-label-lg text-on-surface font-semibold">Langkah 1: Informasi Siswa</p>
<p class="font-label-sm text-label-sm text-on-surface-variant">Biodata &amp; Riwayat Sekolah</p>
</div>
</a>
</li>
<li>
<a class="flex items-center gap-space-md p-space-sm rounded-lg bg-surface-container-low transition-all" href="{{ route('ppdb.langkah2') }}">
<div class="w-10 h-10 rounded-full bg-tertiary-container text-on-tertiary flex items-center justify-center font-bold">
<span class="material-symbols-outlined text-[20px]">check</span>
</div>
<div>
<div class="flex items-center gap-space-xs">
<span class="font-label-sm text-label-sm text-tertiary-container font-semibold">SELESAI</span>
<span class="material-symbols-outlined text-[14px] text-tertiary-container">verified</span>
</div>
<p class="font-label-lg text-label-lg text-on-surface font-semibold">Langkah 2: Data Orang Tua / Wali</p>
<p class="font-label-sm text-label-sm text-on-surface-variant">Kontak &amp; Pekerjaan Keluarga</p>
</div>
</a>
</li>
<li aria-current="step" class="flex items-center gap-space-md p-space-sm rounded-lg bg-primary-container text-on-primary shadow-md">
<div class="w-10 h-10 rounded-full bg-secondary-container text-on-secondary flex items-center justify-center font-bold font-headline-sm">
 3
 </div>
<div>
<span class="font-label-sm text-label-sm text-secondary-fixed font-bold tracking-wider">LANGKAH AKTIF</span>
<p class="font-label-lg text-label-lg text-on-primary font-bold">Langkah 3: Lampiran &amp; Finalisasi</p>
<p class="font-label-sm text-label-sm text-on-primary-container">Unggah KK, Akta &amp; Submit</p>
</div>
</li>
</ol>
</div>
</div>
<div class="max-w-7xl mx-auto px-gutter-mobile md:px-margin-tablet lg:px-margin pb-space-xl w-full">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-start">
<form action="{{ route('ppdb.kirim') }}" class="lg:col-span-8 flex flex-col gap-space-lg" enctype="multipart/form-data" method="post" novalidate data-ppdb-langkah3>
@csrf
@if ($errors->any())
<div class="p-space-md bg-error-container text-on-error-container rounded-xl font-body-sm text-body-sm" role="alert">
<p class="font-bold mb-1">Pendaftaran belum bisa dikirim:</p>
<ul class="list-disc pl-5">
@foreach ($errors->all() as $pesan)
<li>{{ $pesan }}</li>
@endforeach
</ul>
</div>
@endif
@foreach ($wajib as $jenis => $w)
@php $b = $k3[$jenis] ?? []; $ada = $sudah->get($jenis); @endphp
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg md:p-space-xl flex flex-col gap-space-lg">
<div class="flex items-start justify-between pb-space-md border-b-0">
<div>
<div class="inline-flex items-center gap-space-xs px-space-sm py-0.5 rounded-full bg-error-container text-error font-label-sm text-label-sm font-semibold mb-space-xs">
 Wajib Dilampirkan (Mandatory)
 </div>
<h2 class="font-headline-md text-headline-md font-bold text-primary">{{ $b['judul'] ?? '' }}</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">{{ $b['deskripsi'] ?? '' }}</p>
</div>
<span class="material-symbols-outlined text-primary text-[32px]">{{ $w['ikon'] }}</span>
</div>
<div class="relative group bg-surface-container-low rounded-xl p-space-lg text-center cursor-pointer hover:bg-surface-container transition-all" id="dropzone-{{ $jenis }}" data-dropzone="{{ $jenis }}">
<input accept=".pdf,.png,.jpg,.jpeg" aria-label="{{ $b['tombol'] ?? $jenis }}" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" id="file-{{ $jenis }}" name="{{ $jenis }}" type="file" data-berkas="{{ $jenis }}" data-wajib="1" data-maks="{{ $maksKb * 1024 }}"/>
<div @class(['flex-col items-center justify-center gap-space-sm py-space-md', 'flex' => ! $ada, 'hidden' => $ada]) id="default-{{ $jenis }}" data-kosong>
<div class="w-16 h-16 rounded-full bg-surface-container-highest text-primary flex items-center justify-center group-hover:scale-110 transition-transform">
<span class="material-symbols-outlined text-[36px]">{{ $w['ikon_unggah'] }}</span>
</div>
<div class="flex flex-col items-center">
<p class="font-label-lg text-label-lg font-bold text-on-surface">{{ $b['tarik'] ?? '' }}</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">{{ $b['sub'] ?? '' }}</p>
</div>
<span class="inline-flex items-center gap-space-xs px-space-md py-space-xs rounded-lg bg-primary text-on-primary font-label-md text-label-md font-semibold shadow-sm hover:brightness-110 transition-all mt-space-xs">
<span class="material-symbols-outlined text-[16px]">folder_open</span>
 {{ $b['tombol'] ?? '' }}
 </span>
<p class="font-label-sm text-label-sm text-on-surface-variant mt-space-xs">Format yang didukung: PDF, JPG, JPEG, PNG (Maksimal 5 MB)</p>
</div>
<div @class(['flex-col items-center justify-center p-space-md bg-surface-container-lowest rounded-lg', 'flex' => $ada, 'hidden' => ! $ada]) id="preview-{{ $jenis }}" data-terisi>
<div class="flex items-center gap-space-md w-full">
<div class="w-12 h-12 rounded-lg bg-surface-container-high text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[28px]">{{ $w['ikon_berkas'] }}</span>
</div>
<div class="flex-1 text-left min-w-0">
<p class="font-label-lg text-label-lg text-on-surface font-semibold truncate" id="name-{{ $jenis }}" data-nama-berkas>{{ $ada ? basename($ada->path) : '' }}</p>
<p class="font-label-sm text-label-sm text-tertiary font-semibold flex items-center gap-1">
<span class="material-symbols-outlined text-[14px]">check_circle</span>
 <span data-ukuran-berkas>File terverifikasi siap kirim • {{ $ada ? $ukuran($ada->ukuran) : '' }}</span>
 </p>
</div>
<button aria-label="Hapus berkas" class="text-error hover:bg-error-container/40 p-space-xs rounded-full transition-colors z-30 relative" type="button" data-hapus-berkas>
<span class="material-symbols-outlined text-[20px]">delete</span>
</button>
</div>
</div>
</div>
<div class="flex items-center justify-between text-label-sm text-label-sm text-on-surface-variant bg-surface-container-low px-space-md py-space-xs rounded-lg">
<span class="flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[16px] text-tertiary">{{ $w['ikon_catatan'] }}</span>
 {{ $b['catatan'] ?? '' }}
 </span>
<span @class(['font-semibold', 'text-tertiary' => $ada, 'text-secondary' => ! $ada]) id="status-{{ $jenis }}" data-status-berkas>{{ $ada ? 'Sudah Diunggah' : 'Belum Diunggah' }}</span>
</div>
@error($jenis)<p class="font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
@endforeach
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg md:p-space-xl flex flex-col gap-space-md">
<div class="flex items-center justify-between">
<div>
<div class="inline-flex items-center gap-space-xs px-space-sm py-0.5 rounded-full bg-surface-container-high text-on-surface-variant font-label-sm text-label-sm font-semibold mb-space-xs">
 Dokumen Tambahan (Opsional)
 </div>
<h2 class="font-headline-sm text-headline-sm font-bold text-primary">{{ $tb['judul'] ?? '' }}</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant">{{ $tb['deskripsi'] ?? '' }}</p>
</div>
<span class="material-symbols-outlined text-secondary-container text-[28px]">military_tech</span>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md pt-space-xs">
@foreach ($tambahan as $jenis => $t)
@php $ada = $sudah->get($jenis); @endphp
<div class="bg-surface-container-low rounded-xl p-space-md flex flex-col justify-between">
<div class="flex items-start gap-space-sm mb-space-sm">
<span class="material-symbols-outlined {{ $t['warna'] }} text-[24px]">{{ $t['ikon'] }}</span>
<div>
<p class="font-label-lg text-label-lg font-bold text-on-surface">{{ $tb[$jenis.'_judul'] ?? '' }}</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">{{ $tb[$jenis.'_isi'] ?? '' }}</p>
</div>
</div>
<label class="cursor-pointer inline-flex items-center justify-center gap-space-xs px-space-md py-space-xs rounded-lg bg-surface-container-highest text-primary hover:bg-surface-container-high font-label-md text-label-md font-semibold transition-colors focus-within:ring-2 focus-within:ring-primary">
<span class="material-symbols-outlined text-[16px]" data-ikon-opsional>{{ $ada ? 'check' : 'add' }}</span>
<span data-label-opsional data-asli="{{ $tb[$jenis.'_tombol'] ?? '' }}">{{ $ada ? basename($ada->path) : ($tb[$jenis.'_tombol'] ?? '') }}</span>
<input accept=".pdf,.jpg,.jpeg,.png" class="sr-only" name="{{ $jenis }}" type="file" data-berkas="{{ $jenis }}" data-maks="{{ $maksKb * 1024 }}"/>
</label>
@error($jenis)<p class="font-label-sm text-label-sm text-error mt-1">{{ $message }}</p>@enderror
</div>
@endforeach
</div>
</div>
<div class="bg-surface-container-low rounded-xl p-space-lg md:p-space-xl flex flex-col gap-space-md">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-primary text-[26px]">gavel</span>
<h3 class="font-headline-sm text-headline-sm font-bold text-primary">{{ $pn['judul'] ?? '' }}</h3>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
 {{ $pn['deskripsi'] ?? '' }}
 </p>
<div class="bg-surface-container-lowest p-space-md rounded-lg space-y-space-sm">
<label class="flex items-start gap-space-sm cursor-pointer select-none">
<input @checked(old('setuju_data')) class="mt-1 w-5 h-5 rounded text-primary focus:ring-primary border-outline-variant" id="check-truth" name="setuju_data" type="checkbox" value="1"/>
<span class="font-body-sm text-body-sm text-on-surface">
 {{ TeksFormat::inline($pn['poin_1'] ?? '') }}
 </span>
</label>
<label class="flex items-start gap-space-sm cursor-pointer select-none">
<input @checked(old('setuju_tata_tertib')) class="mt-1 w-5 h-5 rounded text-primary focus:ring-primary border-outline-variant" id="check-rules" name="setuju_tata_tertib" type="checkbox" value="1"/>
<span class="font-body-sm text-body-sm text-on-surface">
 {{ TeksFormat::inline($pn['poin_2'] ?? '') }}
 </span>
</label>
</div>
@error('setuju_data')<p class="font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
@error('setuju_tata_tertib')<p class="font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
<div class="flex flex-col sm:flex-row items-center justify-between gap-space-md pt-space-sm">
<a class="w-full sm:w-auto inline-flex items-center justify-center gap-space-xs px-space-xl py-space-md rounded-lg bg-surface-container-highest text-primary font-label-lg text-label-lg font-bold hover:bg-surface-container-high transition-colors" href="{{ route('ppdb.langkah2') }}">
<span class="material-symbols-outlined text-[18px]">arrow_back</span>
<span>Kembali ke Langkah 2</span>
</a>
<button class="w-full sm:w-auto inline-flex items-center justify-center gap-space-sm px-space-xl py-space-md rounded-lg bg-secondary-container text-on-secondary font-label-lg text-label-lg font-bold shadow-md hover:brightness-105 transition-all" type="submit">
<span class="material-symbols-outlined text-[20px]">send</span>
<span>Kirim Pendaftaran (Submit Final Berkas)</span>
</button>
</div>
</form>
<div class="lg:col-span-4 flex flex-col gap-space-lg">
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col gap-space-md">
<div class="flex items-center justify-between pb-space-xs">
<h3 class="font-headline-sm text-headline-sm font-bold text-primary">{{ $kl['judul'] ?? '' }}</h3>
<span class="w-3 h-3 rounded-full bg-secondary animate-ping motion-reduce:animate-none"></span>
</div>
<div class="space-y-space-sm">
<div class="flex items-center justify-between text-body-sm text-body-sm">
<span class="text-on-surface-variant flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-tertiary">check_circle</span>
 Biodata Calon Siswa
 </span>
<span class="font-label-sm text-label-sm text-tertiary font-bold">100%</span>
</div>
<div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
<div class="bg-tertiary h-full rounded-full" style="width: 100%"></div>
</div>
<div class="flex items-center justify-between text-body-sm text-body-sm pt-space-xs">
<span class="text-on-surface-variant flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-tertiary">check_circle</span>
 Data Orang Tua / Wali
 </span>
<span class="font-label-sm text-label-sm text-tertiary font-bold">100%</span>
</div>
<div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
<div class="bg-tertiary h-full rounded-full" style="width: 100%"></div>
</div>
<div class="flex items-center justify-between text-body-sm text-body-sm pt-space-xs">
<span class="text-on-surface-variant flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[18px] text-secondary">hourglass_top</span>
 Lampiran Berkas Digital
 </span>
<span @class(['font-label-sm text-label-sm font-bold', 'text-tertiary' => $jumlahWajib === 2, 'text-secondary' => $jumlahWajib < 2]) id="label-doc-progress" data-label-kelengkapan>{{ ['Menunggu', '1 dari 2 Wajib', 'Lengkap (100%)'][$jumlahWajib] }}</span>
</div>
<div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
<div @class(['h-full rounded-full transition-all duration-500', 'bg-tertiary' => $jumlahWajib === 2, 'bg-secondary-container' => $jumlahWajib < 2]) id="bar-doc-progress" style="width: {{ [35, 65, 100][$jumlahWajib] }}%" data-batang-kelengkapan></div>
</div>
</div>
<div class="bg-surface-container-low rounded-lg p-space-md text-on-surface text-body-sm text-body-sm">
<p class="font-bold mb-1 flex items-center gap-1 text-primary">
<span class="material-symbols-outlined text-[18px]">verified_user</span>
 {{ $kl['tips_judul'] ?? '' }}
 </p>
<p class="text-on-surface-variant text-label-sm text-label-sm">
 {{ $kl['tips_isi'] ?? '' }}
 </p>
</div>
</div>
<div class="bg-primary text-on-primary rounded-xl shadow-sm p-space-lg flex flex-col gap-space-md relative overflow-hidden">
<div class="absolute -right-6 -bottom-6 w-32 h-32 rounded-full bg-white/5 pointer-events-none"></div>
<div>
<span class="font-label-sm text-label-sm text-on-primary-container tracking-wider uppercase">{{ $ad['label'] ?? '' }}</span>
<h3 class="font-headline-sm text-headline-sm font-bold text-on-primary mt-1">{{ $ad['judul'] ?? '' }}</h3>
<p class="font-body-sm text-body-sm text-on-primary-container mt-1">{{ $ad['isi'] ?? '' }}</p>
</div>
<div class="flex items-center gap-space-md bg-surface-container-lowest/10 p-space-md rounded-lg">
<span class="material-symbols-outlined text-secondary-fixed text-[36px]">support_agent</span>
<div>
<p class="font-label-sm text-label-sm text-surface-container-highest">{{ $ad['hotline_label'] ?? '' }}</p>
<p class="font-headline-sm text-headline-sm font-bold text-on-primary">{{ Tautan::nomorTampil() }}</p>
<p class="font-label-sm text-label-sm text-on-primary-container">{{ $ad['jam'] ?? '' }}</p>
</div>
</div>
<a class="inline-flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-lg bg-surface-container-lowest text-primary font-label-lg text-label-lg font-bold hover:bg-surface-container-lowest/90 transition-colors" href="{{ Tautan::whatsapp() }}" rel="noopener" target="_blank">
<span class="material-symbols-outlined text-[18px]">chat</span>
<span>{{ $ad['tombol'] ?? '' }}</span>
</a>
</div>
<div class="bg-surface-container-lowest rounded-xl shadow-sm p-space-lg flex flex-col gap-space-md">
<h4 class="font-label-lg text-label-lg font-bold text-primary flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[20px] text-secondary">pin_drop</span>
 {{ $lk['judul'] ?? '' }}
 </h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">
 {{ $lk['isi'] ?? '' }}
 </p>
<a aria-label="Buka lokasi di Google Maps" class="block w-full h-44 rounded-lg overflow-hidden shadow-sm bg-surface-container relative" href="https://www.google.com/maps/search/?api=1&amp;query={{ rawurlencode($lk['peta'] ?? '') }}" rel="noopener" target="_blank">
<x-foto class="w-full h-full object-cover" :src="$lk['foto'] ?? null" :alt="$lk['judul'] ?? ''" />
<span class="absolute bottom-2 right-2 inline-flex items-center gap-1 px-space-sm py-0.5 rounded-full bg-surface-container-lowest/90 text-primary font-label-sm text-label-sm font-semibold"><span class="material-symbols-outlined text-[14px]">map</span> Buka Peta</span>
</a>
</div>
</div>
</div>
</div>
<div class="w-full bg-surface-container-high py-space-xl text-on-surface">
<div class="max-w-7xl mx-auto px-gutter-mobile md:px-margin-tablet lg:px-margin">
<div class="flex flex-col md:flex-row items-center justify-between gap-space-lg">
<div class="flex items-center gap-space-md">
<div class="w-14 h-14 rounded-xl bg-primary text-on-primary flex items-center justify-center shadow-md">
<span class="material-symbols-outlined text-[32px]">menu_book</span>
</div>
<div>
<h4 class="font-headline-sm text-headline-sm font-bold text-primary">{{ $ud['judul'] ?? '' }}</h4>
<p class="font-body-sm text-body-sm text-on-surface-variant">{{ $ud['deskripsi'] ?? '' }}</p>
</div>
</div>
<div class="flex items-center gap-space-sm w-full md:w-auto">
<a class="w-full md:w-auto inline-flex items-center justify-center gap-space-xs px-space-lg py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg font-semibold hover:brightness-110 shadow-sm transition-all" href="{{ Tautan::katalog() }}" rel="noopener" target="_blank">
<span class="material-symbols-outlined text-[20px]">download</span>
<span>{{ $ud['tombol_brosur'] ?? '' }}</span>
</a>
<a class="w-full md:w-auto inline-flex items-center justify-center gap-space-xs px-space-lg py-space-sm rounded-lg bg-surface-container-lowest text-primary font-label-lg text-label-lg font-semibold hover:bg-surface-container transition-all" href="{{ Tautan::panduan() }}">
<span class="material-symbols-outlined text-[20px]">help</span>
<span>{{ $ud['tombol_faq'] ?? '' }}</span>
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
