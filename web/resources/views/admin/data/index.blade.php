@extends('admin.layouts.panel')

{{-- Tabel umum sumber data (config/dasbor.php): pencarian, filter, urut per kolom, dan halaman. --}}
@section('judul', $s->judul())
@section('subjudul', $s->def['keterangan'] ?? '')

@php
    $user = auth()->user();
    $kolom = $s->def['kolom'];
    $tautanUrut = fn ($k) => request()->fullUrlWithQuery(['urut' => $k, 'arah' => $urut === $k && $arah === 'asc' ? 'desc' : 'asc', 'page' => null]);
    $warnaLencana = ['bg-primary-fixed text-on-primary-fixed-variant', 'bg-secondary-fixed text-on-secondary-fixed', 'bg-tertiary-fixed text-on-tertiary-fixed', 'bg-surface-container-highest text-on-surface'];
@endphp

@section('aksi')
    <a class="a-tombol-utama" href="{{ route('admin.data.create', ['sumber' => $s->kunci] + array_filter(['unit' => request('unit')])) }}"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">add</span> Tambah</a>
@endsection

@section('isi')
<form class="mb-space-md flex flex-wrap items-center gap-space-sm" method="GET" role="search">
    <div class="relative">
        <span aria-hidden="true" class="material-symbols-outlined text-[18px] absolute left-2.5 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
        <label class="sr-only" for="cari">Cari</label>
        <input class="a-input w-64 pl-8" id="cari" name="q" placeholder="Cari…" type="search" value="{{ request('q') }}">
    </div>
    @if ($units->isNotEmpty())
        <label class="sr-only" for="saring-unit">Unit</label>
        <select class="a-input w-48" data-kirim-otomatis id="saring-unit" name="unit">
            <option value="">Semua unit</option>
            @foreach ($units as $u)<option value="{{ $u->id }}" @selected((string) request('unit') === (string) $u->id)>{{ $u->nama }}</option>@endforeach
        </select>
    @endif
    @foreach ($s->def['filter'] ?? [] as $kunciFilter => $opsiFilter)
        <label class="sr-only" for="saring-{{ $kunciFilter }}">{{ $s->def['isian'][$kunciFilter]['label'] ?? $kunciFilter }}</label>
        <select class="a-input w-44" data-kirim-otomatis id="saring-{{ $kunciFilter }}" name="{{ $kunciFilter }}">
            <option value="">{{ $s->def['isian'][$kunciFilter]['label'] ?? 'Semua' }}: semua</option>
            @foreach ($opsiFilter as $nilai => $teks)<option value="{{ $nilai }}" @selected(request($kunciFilter) === (string) $nilai)>{{ $teks }}</option>@endforeach
        </select>
    @endforeach
    <input name="urut" type="hidden" value="{{ request('urut') }}"><input name="arah" type="hidden" value="{{ request('arah') }}">
    <button class="a-tombol-kedua" type="submit">Saring</button>
    @if (request()->hasAny(['q', 'unit', ...array_keys($s->def['filter'] ?? [])]))
        <a class="font-label-md text-label-md text-on-surface-variant hover:text-on-surface" href="{{ route('admin.data.index', $s->kunci) }}">Atur ulang</a>
    @endif
    <span class="ml-auto font-label-sm text-label-sm text-on-surface-variant">{{ $baris->total() }} baris</span>
</form>

<div class="a-kartu p-0 md:p-0 overflow-x-auto">
    <table class="a-tabel">
        <thead>
            <tr>
                @foreach ($kolom as $k => [$label])
                    <th scope="col" @if ($urut === $k) aria-sort="{{ $arah === 'asc' ? 'ascending' : 'descending' }}" @endif>
                        <a class="inline-flex items-center gap-1 hover:text-on-surface" href="{{ $tautanUrut($k) }}">{{ $label }}
                            <span aria-hidden="true" class="material-symbols-outlined text-[16px]">{{ $urut === $k ? ($arah === 'asc' ? 'arrow_upward' : 'arrow_downward') : 'unfold_more' }}</span>
                        </a>
                    </th>
                @endforeach
                @if ($s->pakaiUnit() && ! $user->terbatasUnit())<th scope="col">Unit</th>@endif
                <th class="text-right" scope="col">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($baris as $b)
                <tr>
                    @foreach ($kolom as $k => [$label, $jenis])
                        <td @class(['font-semibold text-on-surface' => $loop->first])>
                            @if ($jenis === 'centang')
                                <span aria-label="{{ $b->{$k} ? 'Ya' : 'Tidak' }}" class="material-symbols-outlined text-[18px] {{ $b->{$k} ? 'text-tertiary' : 'text-on-surface-variant' }}">{{ $b->{$k} ? 'check_circle' : 'remove' }}</span>
                            @elseif ($jenis === 'lencana' && filled($b->{$k}))
                                <span class="a-lencana {{ $warnaLencana[crc32((string) $b->{$k}) % 4] }}">{{ $s->tampil($b, $k) }}</span>
                            @else
                                {{ \Illuminate\Support\Str::limit($s->tampil($b, $k), 70) }}
                            @endif
                        </td>
                    @endforeach
                    @if ($s->pakaiUnit() && ! $user->terbatasUnit())<td>{{ $b->unit?->nama_singkat ?? 'Semua unit' }}</td>@endif
                    <td class="text-right whitespace-nowrap">
                        <a class="a-tombol-kedua px-space-sm py-1" href="{{ route('admin.data.edit', [$s->kunci, $b->id]) }}"><span aria-hidden="true" class="material-symbols-outlined text-[18px]">edit</span> Ubah</a>
                        <form action="{{ route('admin.data.destroy', [$s->kunci, $b->id]) }}" class="inline" data-konfirmasi="Hapus data ini? Tindakan tidak bisa dibatalkan." method="POST">
                            @csrf @method('DELETE')
                            <button class="a-tombol-bahaya px-space-sm py-1" type="submit"><span aria-hidden="true" class="material-symbols-outlined text-[18px]">delete</span><span class="sr-only">Hapus</span></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td class="py-space-lg text-center text-on-surface-variant" colspan="{{ count($kolom) + 2 }}">Belum ada data{{ request('q') ? ' yang cocok dengan "'.request('q').'"' : '' }}.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-space-md">{{ $baris->links('admin.paginasi') }}</div>
@endsection
