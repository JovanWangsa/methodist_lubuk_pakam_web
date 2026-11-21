@extends('layouts.situs')

{{-- Bukti pendaftaran terkirim. --}}
@section('judul', 'Pendaftaran Terkirim')
@section('tanpa_ppdb', '1')

@use('App\Support\Tautan')

@section('konten')
<div class="flex flex-col w-full">
@include('ppdb._kepala', ['langkah' => 4, 'judul' => 'Pendaftaran Terkirim', 'deskripsi' => 'Terima kasih. Panitia PPDB akan memverifikasi data dan menghubungi Anda melalui WhatsApp atau email.'])
<section class="w-full py-space-xl bg-background">
<div class="max-w-2xl mx-auto px-margin-mobile md:px-margin-tablet">
<div class="bg-surface-container-lowest p-space-lg md:p-space-xl rounded-2xl shadow-md text-center space-y-space-md">
<span class="material-symbols-outlined text-[56px] text-tertiary" aria-hidden="true">task_alt</span>
<p class="font-label-md text-label-md text-on-surface-variant uppercase tracking-wider">Nomor Pendaftaran</p>
<p class="font-headline-lg text-headline-lg text-primary font-bold tracking-tight">{{ $pendaftar->no_pendaftaran }}</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">Simpan nomor ini. {{ $pendaftar->namaLengkap() }} terdaftar di {{ $pendaftar->unit?->nama }} pada {{ $pendaftar->submitted_at->locale('id')->translatedFormat('d F Y, H.i') }} WIB.</p>
<div class="flex flex-col sm:flex-row gap-space-sm justify-center pt-space-sm">
<a class="inline-flex items-center justify-center gap-2 py-3 px-space-lg rounded-xl bg-primary text-on-primary font-label-lg text-label-lg font-bold" href="{{ Tautan::whatsapp(null, 'Halo Panitia PPDB, saya sudah mendaftar dengan nomor '.$pendaftar->no_pendaftaran.'.') }}" rel="noopener" target="_blank">
<span class="material-symbols-outlined text-[20px]">chat</span> Konfirmasi via WhatsApp
</a>
<a class="inline-flex items-center justify-center gap-2 py-3 px-space-lg rounded-xl bg-surface-container text-primary font-label-lg text-label-lg font-bold" href="{{ route('beranda') }}">Kembali ke Beranda</a>
</div>
</div>
</div>
</section>
</div>
@endsection
