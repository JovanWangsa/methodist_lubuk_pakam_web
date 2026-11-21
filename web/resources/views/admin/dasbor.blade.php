@extends('admin.layouts.panel')

@section('judul', 'Dasbor')
@section('subjudul', 'Selamat datang, '.auth()->user()->name.'. Ringkasan PPDB, konten, dan aktivitas terbaru.')

@php
    $status = \App\Models\PpdbPendaftar::NAMA_STATUS;
    unset($status['draf']);
    $puncak = max(1, $grafik->max('jumlah'));
    $lebarBatang = 100 / $grafik->count();
    $user = auth()->user();
@endphp

@section('aksi')
    @if ($user->bisa('ppdb.lihat'))
        <a class="a-tombol-kedua" href="{{ route('admin.ppdb.ekspor') }}"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">download</span> Ekspor CSV</a>
        <a class="a-tombol-utama" href="{{ route('admin.ppdb.index', ['status' => 'terkirim']) }}"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">fact_check</span> Verifikasi pendaftar</a>
    @endif
@endsection

@section('isi')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-space-md mb-space-lg">
    @include('admin.komponen.statistik', ['label' => 'Pendaftar terkirim', 'nilai' => $total, 'ikon' => 'groups', 'keterangan' => $draf.' draf sedang diisi.'])
    @include('admin.komponen.statistik', ['label' => 'Menunggu verifikasi', 'nilai' => (int) ($perStatus['terkirim'] ?? 0), 'ikon' => 'pending_actions', 'tautan' => $user->bisa('ppdb.lihat') ? [route('admin.ppdb.index', ['status' => 'terkirim']), 'Lihat'] : null])
    @include('admin.komponen.statistik', ['label' => 'Diterima', 'nilai' => (int) ($perStatus['diterima'] ?? 0), 'ikon' => 'verified', 'keterangan' => (int) ($perStatus['ditolak'] ?? 0).' ditolak.'])
    @include('admin.komponen.statistik', ['label' => 'Sensus alumni menunggu', 'nilai' => $alumniMenunggu, 'ikon' => 'diversity_3', 'tautan' => $user->bisa('alumni.kelola') ? [route('admin.data.index', ['sumber' => 'alumni', 'status' => 'menunggu']), 'Verifikasi'] : null])
</div>

<div class="grid grid-cols-1 lg:grid-cols-7 gap-space-lg mb-space-lg">
    <section class="a-kartu lg:col-span-4">
        <div class="flex items-baseline justify-between gap-space-sm mb-space-md">
            <h2 class="font-headline-sm text-headline-sm text-on-surface">Pendaftaran 30 hari terakhir</h2>
            <span class="font-label-sm text-label-sm text-on-surface-variant">{{ $grafik->sum('jumlah') }} pendaftaran</span>
        </div>
        {{-- Grafik batang satu seri: tinggi = jumlah pendaftaran per hari. Arahkan kursor ke batang untuk angka. --}}
        <figure>
            <svg aria-labelledby="judul-grafik" class="w-full h-64 text-primary" preserveAspectRatio="none" role="img" viewBox="0 0 100 50">
                <title id="judul-grafik">Pendaftaran per hari, {{ $grafik->first()['tanggal']->translatedFormat('d M') }} sampai {{ $grafik->last()['tanggal']->translatedFormat('d M Y') }}, tertinggi {{ $puncak }} per hari</title>
                @foreach ([0.25, 0.5, 0.75] as $g)
                    <line class="text-surface-container-high" stroke="currentColor" stroke-width="0.2" vector-effect="non-scaling-stroke" x1="0" x2="100" y1="{{ 50 * $g }}" y2="{{ 50 * $g }}"/>
                @endforeach
                @foreach ($grafik as $i => $hari)
                    @php $tinggi = $hari['jumlah'] / $puncak * 46; @endphp
                    <g class="a-batang">
                        <rect fill="transparent" height="50" width="{{ $lebarBatang }}" x="{{ $i * $lebarBatang }}" y="0"/>
                        @if ($hari['jumlah'] > 0)
                            <rect fill="currentColor" height="{{ $tinggi }}" rx="0.6" width="{{ $lebarBatang * 0.62 }}" x="{{ $i * $lebarBatang + $lebarBatang * 0.19 }}" y="{{ 50 - $tinggi }}"/>
                        @endif
                        <title>{{ $hari['tanggal']->locale('id')->translatedFormat('l, d F Y') }}: {{ $hari['jumlah'] }} pendaftaran</title>
                    </g>
                @endforeach
                <line class="text-outline-variant" stroke="currentColor" stroke-width="0.3" vector-effect="non-scaling-stroke" x1="0" x2="100" y1="50" y2="50"/>
            </svg>
            <figcaption class="mt-1 flex justify-between font-label-sm text-label-sm text-on-surface-variant">
                <span>{{ $grafik->first()['tanggal']->locale('id')->translatedFormat('d M') }}</span>
                <span>Puncak {{ $puncak }}/hari</span>
                <span>{{ $grafik->last()['tanggal']->locale('id')->translatedFormat('d M') }}</span>
            </figcaption>
        </figure>
    </section>

    <section class="a-kartu lg:col-span-3">
        <h2 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm">Pendaftar terbaru</h2>
        <ul class="divide-y divide-surface-container">
            @forelse ($terbaru as $p)
                <li class="py-2 flex items-center justify-between gap-space-sm">
                    <div class="min-w-0">
                        @if ($user->bisa('ppdb.lihat'))
                            <a class="font-label-lg text-label-lg text-on-surface hover:underline truncate block" href="{{ route('admin.ppdb.show', $p) }}">{{ $p->namaLengkap() }}</a>
                        @else
                            <p class="font-label-lg text-label-lg text-on-surface truncate">{{ $p->namaLengkap() }}</p>
                        @endif
                        <p class="font-label-sm text-label-sm text-on-surface-variant">{{ $p->no_pendaftaran }} • {{ $p->unit?->nama_singkat }} • {{ $p->submitted_at?->locale('id')->diffForHumans() }}</p>
                    </div>
                    @include('admin.komponen.status-ppdb', ['status' => $p->status])
                </li>
            @empty
                <li class="py-2 font-body-sm text-body-sm text-on-surface-variant">Belum ada pendaftaran yang dikirim.</li>
            @endforelse
        </ul>
    </section>
</div>

<div class="grid grid-cols-1 lg:grid-cols-5 gap-space-lg">
    <section class="a-kartu lg:col-span-3">
        <h2 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm">Pendaftar per unit dan status</h2>
        <div class="overflow-x-auto">
            <table class="a-tabel">
                <thead><tr><th scope="col">Unit</th>@foreach ($status as $label)<th class="text-right" scope="col">{{ $label }}</th>@endforeach<th class="text-right" scope="col">Total</th></tr></thead>
                <tbody>
                @foreach ($units as $unit)
                    @php $baris = $perUnitStatus->where('unit_id', $unit->id); @endphp
                    <tr>
                        <th class="font-normal whitespace-nowrap" scope="row">{{ $unit->nama_singkat }}</th>
                        @foreach ($status as $kode => $label)
                            <td class="text-right tabular-nums">{{ (int) $baris->where('status', $kode)->sum('jumlah') }}</td>
                        @endforeach
                        <td class="text-right tabular-nums font-semibold">{{ (int) $baris->sum('jumlah') }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-space-md flex flex-wrap gap-space-sm font-body-sm text-body-sm text-on-surface-variant">
            <span>Akun aktif:</span>
            @foreach (\App\Models\User::NAMA_PERAN as $kode => $nama)
                <span class="a-lencana bg-surface-container-high text-on-surface">{{ $nama }}: {{ (int) ($penggunaPerPeran[$kode] ?? 0) }}</span>
            @endforeach
        </div>
        <p class="mt-space-sm a-bantuan">
            {{ $slideTanpaFoto }} slide aktif masih tanpa foto.
            Instagram: {{ $token ? 'terhubung sampai '.($token->expires_at?->translatedFormat('d F Y') ?? '-').', sinkron '.($token->sinkron_at?->locale('id')->diffForHumans() ?? 'belum pernah') : 'belum terhubung' }}.
            @if ($token?->galat)<span class="text-error">Sinkron terakhir gagal.</span>@endif
            @can('pengaturan.kelola')<a class="text-primary underline" href="{{ route('admin.instagram.edit') }}">Kelola</a>@endcan
        </p>
    </section>

    <section class="a-kartu lg:col-span-2">
        <h2 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm">Aktivitas terbaru</h2>
        <ul class="divide-y divide-surface-container">
            @forelse ($aktivitas as $log)
                <li class="py-2 flex items-start justify-between gap-space-md font-body-sm text-body-sm">
                    <span><span class="font-semibold">{{ $log->user?->name ?? 'Sistem' }}</span> {{ $log->aksi }} {{ $log->objek }}</span>
                    <time class="shrink-0 text-on-surface-variant" datetime="{{ $log->created_at->toIso8601String() }}">{{ $log->created_at->diffForHumans() }}</time>
                </li>
            @empty
                <li class="py-2 font-body-sm text-body-sm text-on-surface-variant">{{ $user->bisa('aktivitas.lihat') ? 'Belum ada aktivitas.' : 'Log aktivitas hanya untuk Super Admin.' }}</li>
            @endforelse
        </ul>
    </section>
</div>
@endsection
