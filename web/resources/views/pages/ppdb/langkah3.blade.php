@extends('layouts.situs')

{{-- PPDB Langkah 3: unggah KK dan akta kelahiran (PDF/JPG/PNG, maks. 2 MB), persetujuan, lalu kirim. --}}
@section('judul', 'Pendaftaran PPDB: Langkah 3')
@section('tanpa_ppdb', '1')

@php
    $dokumen = $pendaftar->dokumen->keyBy('jenis');
    $berkas = ['kk' => 'Kartu Keluarga (KK)', 'akta' => 'Akta Kelahiran Calon Siswa'];
@endphp

@section('konten')
<div class="flex flex-col w-full">
@include('ppdb._kepala', ['langkah' => 3, 'judul' => 'Unggah Dokumen & Kirim', 'deskripsi' => 'Berkas disimpan tertutup dan hanya dapat dibuka panitia PPDB.'])
<section class="w-full py-space-xl bg-background">
<div class="max-w-4xl mx-auto px-margin-mobile md:px-margin-tablet">
<form action="{{ route('ppdb.kirim') }}" class="space-y-space-lg" enctype="multipart/form-data" method="post" novalidate>
@csrf
@if ($errors->any())
<div class="p-space-md bg-error-container text-on-error-container rounded-xl font-body-sm text-body-sm" role="alert">Pendaftaran belum terkirim. Periksa kembali isian yang ditandai.</div>
@endif
<div class="bg-surface-container-lowest p-space-lg md:p-space-xl rounded-2xl shadow-sm">
<h2 class="font-headline-sm text-headline-sm text-primary font-bold mb-space-md">Ringkasan Pendaftaran</h2>
<dl class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm font-body-sm text-body-sm">
<div class="p-space-sm rounded-lg bg-surface-container-low"><dt class="text-on-surface-variant">Calon Siswa</dt><dd class="font-semibold text-on-surface">{{ $pendaftar->namaLengkap() }}</dd></div>
<div class="p-space-sm rounded-lg bg-surface-container-low"><dt class="text-on-surface-variant">Jenjang Tujuan</dt><dd class="font-semibold text-on-surface">{{ $pendaftar->unit?->nama }}</dd></div>
<div class="p-space-sm rounded-lg bg-surface-container-low"><dt class="text-on-surface-variant">Jalur</dt><dd class="font-semibold text-on-surface">{{ $pendaftar->jalur?->nama ?? '-' }}</dd></div>
<div class="p-space-sm rounded-lg bg-surface-container-low"><dt class="text-on-surface-variant">Email</dt><dd class="font-semibold text-on-surface">{{ $pendaftar->email }}</dd></div>
</dl>
</div>
<div class="bg-surface-container-lowest p-space-lg md:p-space-xl rounded-2xl shadow-sm space-y-space-md">
<h2 class="font-headline-sm text-headline-sm text-primary font-bold">Dokumen Wajib</h2>
@foreach ($berkas as $kunci => $nama)
<div>
<label class="block font-label-md text-label-md text-on-surface font-semibold mb-1" for="berkas-{{ $kunci }}">{{ $nama }} *</label>
<input accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" class="block w-full font-body-sm text-body-sm text-on-surface-variant file:mr-space-md file:py-2.5 file:px-space-md file:rounded-lg file:border-0 file:bg-primary-fixed file:text-on-primary-fixed-variant file:font-semibold hover:file:bg-primary-fixed-dim bg-surface-container-low rounded-lg p-2" id="berkas-{{ $kunci }}" name="{{ $kunci }}" type="file"/>
<p class="mt-1 font-label-sm text-label-sm text-on-surface-variant">PDF, JPG, atau PNG, maksimal 2 MB.@if ($dokumen->has($kunci)) Sudah diunggah; pilih berkas baru hanya bila ingin mengganti.@endif</p>
@error($kunci)<p class="mt-1 font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
@endforeach
</div>
<label class="flex items-start gap-space-sm p-space-md rounded-xl bg-surface-container-low cursor-pointer">
<input class="w-5 h-5 rounded mt-0.5 text-primary focus:ring-primary" name="setuju" type="checkbox" value="1"/>
<span class="font-body-sm text-body-sm text-on-surface">Saya menyatakan data yang diisi benar dan bersedia mengikuti seluruh ketentuan PPDB {{ $pengaturan['nama_sekolah'] ?? '' }}.</span>
</label>
@error('setuju')<p class="-mt-space-md font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
<div class="flex flex-col-reverse sm:flex-row gap-space-sm justify-between">
<a class="inline-flex items-center justify-center gap-2 py-3.5 px-space-lg rounded-xl bg-surface-container text-primary font-label-lg text-label-lg font-bold hover:bg-surface-container-high transition-all" href="{{ route('ppdb.langkah2') }}">
<span class="material-symbols-outlined text-[20px]">arrow_back</span> Kembali ke Langkah 2
</a>
<button class="inline-flex items-center justify-center gap-2 py-3.5 px-space-lg rounded-xl bg-secondary-container text-on-secondary-container font-label-lg text-label-lg font-bold shadow-md hover:brightness-105 transition-all" type="submit">
<span class="material-symbols-outlined text-[20px]">send</span> Kirim Pendaftaran
</button>
</div>
</form>
</div>
</section>
</div>
@endsection
