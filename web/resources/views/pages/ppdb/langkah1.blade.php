@extends('layouts.situs')

{{-- PPDB utama Langkah 1. Jenjang bisa dipilih bebas (berbeda dengan PPDB khusus unit). --}}
@section('judul', 'Pendaftaran PPDB: Langkah 1')
@section('tanpa_ppdb', '1')

@section('konten')
<div class="flex flex-col w-full">
@include('ppdb._kepala', ['langkah' => 1, 'judul' => 'Data Calon Siswa', 'deskripsi' => 'Isi data diri calon siswa dan pilih jenjang yang dituju. Kolom bertanda * wajib diisi.'])
<section class="w-full py-space-xl bg-background">
<div class="max-w-4xl mx-auto px-margin-mobile md:px-margin-tablet">
@if (session('pesan'))
<div class="mb-space-md p-space-md rounded-xl bg-secondary-fixed text-on-secondary-fixed font-body-sm text-body-sm" role="status">{{ session('pesan') }}</div>
@endif
<div class="bg-surface-container-lowest p-space-lg md:p-space-xl rounded-2xl shadow-md">
@include('ppdb._langkah1')
</div>
</div>
</section>
</div>
@endsection
