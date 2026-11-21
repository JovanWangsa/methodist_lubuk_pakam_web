@extends('admin.layouts.panel')

@section('judul', 'Status Pendaftaran')

@php
    $tahap = [
        ['terkirim', 'Formulir terkirim', 'Data dan dokumen diterima sistem.'],
        ['diverifikasi', 'Diverifikasi panitia', 'Data dan berkas sudah diperiksa.'],
        ['diterima', 'Keputusan', 'Hasil seleksi diumumkan.'],
    ];
    $urutan = ['terkirim' => 0, 'diverifikasi' => 1, 'diterima' => 2, 'ditolak' => 2];
    $posisi = $p ? ($urutan[$p->status] ?? -1) : -1;
@endphp

@section('isi')
@if (! $p)
    <div class="a-kartu font-body-md text-body-md">Akun Anda belum terhubung dengan data pendaftaran. Hubungi panitia PPDB.</div>
@else
<div class="grid grid-cols-1 lg:grid-cols-3 gap-space-lg">
    <section class="a-kartu lg:col-span-2">
        <div class="flex flex-wrap items-center justify-between gap-space-sm mb-space-md">
            <div>
                <p class="font-label-sm text-label-sm text-on-surface-variant">Nomor pendaftaran</p>
                <p class="font-headline-md text-headline-md font-bold text-on-surface">{{ $p->no_pendaftaran }}</p>
            </div>
            @include('admin.komponen.status-ppdb', ['status' => $p->status])
        </div>
        <ol class="space-y-space-md">
            @foreach ($tahap as $i => [$kode, $nama, $ket])
                @php $selesai = $i <= $posisi; @endphp
                <li class="flex gap-space-sm">
                    <span @class(['w-8 h-8 rounded-full flex items-center justify-center shrink-0', 'bg-primary text-on-primary' => $selesai, 'bg-surface-container-high text-on-surface-variant' => ! $selesai])>
                        <span aria-hidden="true" class="material-symbols-outlined text-[18px]">{{ $selesai ? 'check' : 'more_horiz' }}</span>
                    </span>
                    <div>
                        <p class="font-label-lg text-label-lg text-on-surface">{{ $i === 2 && $p->status === 'ditolak' ? 'Belum diterima' : ($i === 2 && $p->status === 'diterima' ? 'Diterima' : $nama) }}</p>
                        <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $ket }}
                            @if ($i === 0 && $p->submitted_at) ({{ $p->submitted_at->locale('id')->translatedFormat('d F Y, H.i') }})@endif
                            @if ($i === 1 && $p->diverifikasi_at) ({{ $p->diverifikasi_at->locale('id')->translatedFormat('d F Y') }})@endif
                        </p>
                    </div>
                </li>
            @endforeach
        </ol>
        @if ($p->catatan_admin)
            <div class="mt-space-md rounded-lg bg-surface-container p-space-md font-body-sm text-body-sm"><p class="font-semibold">Catatan panitia</p><p class="whitespace-pre-line">{{ $p->catatan_admin }}</p></div>
        @endif
    </section>
    <section class="a-kartu">
        <h2 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm">Data Pendaftaran</h2>
        <dl class="space-y-2 font-body-sm text-body-sm">
            <div><dt class="text-on-surface-variant">Nama</dt><dd class="font-semibold">{{ $p->namaLengkap() }}</dd></div>
            <div><dt class="text-on-surface-variant">Jenjang</dt><dd class="font-semibold">{{ $p->unit?->nama }}</dd></div>
            <div><dt class="text-on-surface-variant">Jalur</dt><dd class="font-semibold">{{ $p->jalur?->nama ?? '–' }}</dd></div>
            <div><dt class="text-on-surface-variant">Orang tua / wali</dt><dd class="font-semibold">{{ $p->orangTua->pluck('nama')->implode(', ') ?: '–' }}</dd></div>
            <div><dt class="text-on-surface-variant">Dokumen</dt><dd class="font-semibold">{{ $p->dokumen->count() }} berkas terunggah</dd></div>
        </dl>
    </section>
    <div class="lg:col-span-3">@include('admin.komponen.pengumuman')</div>
</div>
@endif
@endsection
