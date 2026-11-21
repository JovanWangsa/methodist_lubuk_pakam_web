@extends('admin.layouts.panel')

@section('judul', 'Dasbor Siswa')
@section('subjudul', 'Halo, '.auth()->user()->name.'. Pantau status pendaftaran dan pengumuman dari sekolah di sini.')

@section('isi')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-space-lg">
    <section class="a-kartu lg:col-span-1">
        <h2 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm">Pendaftaran Saya</h2>
        @if ($p)
            <p class="font-label-sm text-label-sm text-on-surface-variant">Nomor pendaftaran</p>
            <p class="font-headline-md text-headline-md font-bold text-on-surface">{{ $p->no_pendaftaran }}</p>
            <div class="mt-space-sm">@include('admin.komponen.status-ppdb', ['status' => $p->status])</div>
            <dl class="mt-space-md space-y-1 font-body-sm text-body-sm">
                <div class="flex justify-between gap-2"><dt class="text-on-surface-variant">Jenjang</dt><dd class="font-semibold text-right">{{ $p->unit?->nama }}</dd></div>
                <div class="flex justify-between gap-2"><dt class="text-on-surface-variant">Jalur</dt><dd class="font-semibold text-right">{{ $p->jalur?->nama ?? '–' }}</dd></div>
            </dl>
            <a class="a-tombol-utama mt-space-md w-full" href="{{ route('admin.siswa.status') }}">Lihat detail status</a>
        @else
            <p class="font-body-sm text-body-sm text-on-surface-variant">Akun Anda belum terhubung dengan data pendaftaran. Hubungi panitia PPDB.</p>
        @endif
    </section>
    <div class="lg:col-span-2">@include('admin.komponen.pengumuman')</div>
</div>
@endsection
