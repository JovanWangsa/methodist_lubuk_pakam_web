@extends('admin.layouts.panel')

@section('judul', 'Data Unit')
@section('subjudul', 'Kelola identitas dan isi halaman tiap unit. Setiap kartu membuka tabel datanya.')

@section('isi')
<div class="space-y-space-lg">
    @foreach ($units as $u)
        <section class="a-kartu">
            <div class="flex flex-wrap items-center justify-between gap-space-sm mb-space-md">
                <div>
                    <h2 class="font-headline-sm text-headline-sm text-on-surface">{{ $u->nama }}</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">NPSN {{ $u->npsn ?? '–' }} • Akreditasi {{ $u->akreditasi ?? '–' }} • Kepala sekolah: {{ $u->kepalaSekolah?->nama ?? 'belum dipilih' }}</p>
                </div>
                <div class="flex flex-wrap gap-space-xs">
                    <a class="a-tombol-kedua" href="{{ route('unit.home', $u) }}" rel="noopener" target="_blank"><span aria-hidden="true" class="material-symbols-outlined text-[18px]">open_in_new</span> Lihat</a>
                    <a class="a-tombol-utama" href="{{ route('admin.unit.edit', $u) }}"><span aria-hidden="true" class="material-symbols-outlined text-[18px]">badge</span> Identitas & visi</a>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-space-sm">
                @foreach ($sumber as $kunci => $s)
                    <a class="rounded-lg border border-surface-container p-space-sm hover:bg-surface-container transition-colors" href="{{ route('admin.data.index', ['sumber' => $kunci, 'unit' => $u->id]) }}">
                        <span class="flex items-center gap-2 font-label-md text-label-md text-on-surface"><span aria-hidden="true" class="material-symbols-outlined text-[18px] text-on-surface-variant">{{ $s->def['ikon'] }}</span>{{ $s->judul() }}</span>
                        <span class="mt-1 block font-headline-sm text-headline-sm font-bold tabular-nums text-on-surface">{{ (int) ($jumlah[$kunci][$u->id] ?? 0) }}</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endforeach
</div>
@endsection
