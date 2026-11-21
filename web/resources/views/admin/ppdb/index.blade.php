@extends('admin.layouts.panel')

@section('judul', 'Pendaftar PPDB')
@section('subjudul', 'Pendaftaran yang sudah dikirim. Gunakan filter status untuk antrean verifikasi.')

@php
    $nama = \App\Models\PpdbPendaftar::NAMA_STATUS;
    $tautanUrut = fn ($k) => request()->fullUrlWithQuery(['urut' => $k, 'arah' => request('urut', 'submitted_at') === $k && request('arah', 'desc') === 'desc' ? 'asc' : 'desc', 'page' => null]);
@endphp

@section('aksi')
    <a class="a-tombol-kedua" href="{{ route('admin.ppdb.ekspor', request()->query()) }}"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">download</span> Ekspor CSV</a>
@endsection

@section('isi')
<nav aria-label="Status" class="mb-space-md flex flex-wrap gap-space-xs">
    @foreach (['' => 'Semua terkirim'] + $nama as $kode => $label)
        @php $aktif = (string) request('status') === (string) $kode; @endphp
        <a @class(['a-lencana px-3 py-1.5 font-label-md text-label-md', 'bg-primary text-on-primary' => $aktif, 'bg-surface-container-lowest border border-surface-container text-on-surface-variant hover:text-on-surface' => ! $aktif]) href="{{ request()->fullUrlWithQuery(['status' => $kode ?: null, 'page' => null]) }}">
            {{ $label }} <span class="tabular-nums opacity-80">{{ $kode ? (int) ($rekap[$kode] ?? 0) : (int) $rekap->except('draf')->sum() }}</span>
        </a>
    @endforeach
</nav>

<form class="mb-space-md flex flex-wrap items-center gap-space-sm" method="GET" role="search">
    <input name="status" type="hidden" value="{{ request('status') }}">
    <label class="sr-only" for="cari">Cari pendaftar</label>
    <input class="a-input w-72" id="cari" name="q" placeholder="Cari nomor, nama, atau email…" type="search" value="{{ request('q') }}">
    <label class="sr-only" for="saring-unit">Unit</label>
    <select class="a-input w-48" data-kirim-otomatis id="saring-unit" name="unit">
        <option value="">Semua unit</option>
        @foreach ($units as $u)<option value="{{ $u->id }}" @selected((string) request('unit') === (string) $u->id)>{{ $u->nama }}</option>@endforeach
    </select>
    <button class="a-tombol-kedua" type="submit">Saring</button>
    <span class="ml-auto font-label-sm text-label-sm text-on-surface-variant">{{ $pendaftar->total() }} pendaftar</span>
</form>

<div class="a-kartu p-0 md:p-0 overflow-x-auto">
    <table class="a-tabel">
        <thead><tr>
            <th scope="col"><a class="inline-flex items-center gap-1 hover:text-on-surface" href="{{ $tautanUrut('no_pendaftaran') }}">No. Pendaftaran <span aria-hidden="true" class="material-symbols-outlined text-[16px]">unfold_more</span></a></th>
            <th scope="col"><a class="inline-flex items-center gap-1 hover:text-on-surface" href="{{ $tautanUrut('nama_depan') }}">Nama <span aria-hidden="true" class="material-symbols-outlined text-[16px]">unfold_more</span></a></th>
            <th scope="col">Jenjang & jalur</th>
            <th scope="col">Asal</th>
            <th scope="col"><a class="inline-flex items-center gap-1 hover:text-on-surface" href="{{ $tautanUrut('status') }}">Status <span aria-hidden="true" class="material-symbols-outlined text-[16px]">unfold_more</span></a></th>
            <th scope="col"><a class="inline-flex items-center gap-1 hover:text-on-surface" href="{{ $tautanUrut('submitted_at') }}">Dikirim <span aria-hidden="true" class="material-symbols-outlined text-[16px]">unfold_more</span></a></th>
            <th class="text-right" scope="col">Aksi</th>
        </tr></thead>
        <tbody>
        @forelse ($pendaftar as $p)
            <tr>
                <td class="font-semibold text-on-surface whitespace-nowrap">{{ $p->no_pendaftaran ?? 'Draf' }}</td>
                <td>{{ $p->namaLengkap() }}<span class="block font-label-sm text-label-sm text-on-surface-variant">{{ $p->email }}</span></td>
                <td>{{ $p->unit?->nama_singkat }}<span class="block font-label-sm text-label-sm text-on-surface-variant">{{ $p->jalur?->nama ?? '–' }}</span></td>
                <td>{{ $p->sumber === 'unit' ? 'Halaman unit' : 'PPDB utama' }}</td>
                <td>@include('admin.komponen.status-ppdb', ['status' => $p->status])</td>
                <td class="whitespace-nowrap">{{ $p->submitted_at?->locale('id')->translatedFormat('d M Y, H.i') ?? '–' }}</td>
                <td class="text-right"><a class="a-tombol-kedua px-space-sm py-1" href="{{ route('admin.ppdb.show', $p) }}"><span aria-hidden="true" class="material-symbols-outlined text-[18px]">visibility</span> Detail</a></td>
            </tr>
        @empty
            <tr><td class="py-space-lg text-center text-on-surface-variant" colspan="7">Belum ada pendaftar.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-space-md">{{ $pendaftar->links('admin.paginasi') }}</div>
@endsection
