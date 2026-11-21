@extends('admin.layouts.panel')

@section('judul', 'Dasbor Guru')
@section('subjudul', 'Selamat datang, '.auth()->user()->name.'. Anda mengelola profil dan informasi '.($unit?->nama ?? 'unit Anda').'.')

@section('aksi')
    @if ($unit)
        <a class="a-tombol-kedua" href="{{ route('unit.home', $unit) }}" rel="noopener" target="_blank"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">open_in_new</span> Lihat halaman unit</a>
        <a class="a-tombol-utama" href="{{ route('admin.data.create', ['sumber' => 'pengumuman']) }}"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">campaign</span> Buat pengumuman</a>
    @endif
@endsection

@section('isi')
@unless ($unit)
    <div class="a-kartu mb-space-lg font-body-md text-body-md">Akun Anda belum ditautkan ke unit. Minta Super Admin mengisi kolom Unit di data pengguna Anda.</div>
@else
    <div class="grid grid-cols-2 md:grid-cols-4 gap-space-md mb-space-lg">
        @foreach ($jumlah as $kunci => $j)
            <a class="a-kartu hover:border-primary transition-colors" href="{{ route('admin.data.index', ['sumber' => $kunci]) }}">
                <div class="flex items-center justify-between">
                    <p class="font-label-md text-label-md text-on-surface-variant">{{ $j['judul'] }}</p>
                    <span aria-hidden="true" class="material-symbols-outlined text-[20px] text-on-surface-variant">{{ $j['ikon'] }}</span>
                </div>
                <p class="mt-1 font-headline-md text-headline-md font-bold text-on-surface tabular-nums">{{ $j['n'] }}</p>
            </a>
        @endforeach
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-space-lg">
        <section class="a-kartu">
            <h2 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm">Pintasan</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm">
                <a class="a-tombol-kedua justify-start" href="{{ route('admin.unit.edit', $unit) }}"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">badge</span> Identitas & visi unit</a>
                <a class="a-tombol-kedua justify-start" href="{{ route('admin.konten.index', ['grup' => 'unit']) }}"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">edit_note</span> Teks halaman unit</a>
                <a class="a-tombol-kedua justify-start" href="{{ route('admin.data.index', ['sumber' => 'informasi']) }}"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">newspaper</span> Berita unit</a>
                <a class="a-tombol-kedua justify-start" href="{{ route('admin.data.index', ['sumber' => 'agenda']) }}"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">event</span> Agenda</a>
            </div>
            <h3 class="mt-space-lg mb-space-xs font-label-lg text-label-lg text-on-surface">Aktivitas saya</h3>
            <ul class="divide-y divide-surface-container">
                @forelse ($aktivitas as $log)
                    <li class="py-2 flex justify-between gap-space-md font-body-sm text-body-sm"><span>{{ $log->aksi }} {{ $log->objek }}</span><time class="text-on-surface-variant shrink-0">{{ $log->created_at->diffForHumans() }}</time></li>
                @empty
                    <li class="py-2 font-body-sm text-body-sm text-on-surface-variant">Belum ada perubahan.</li>
                @endforelse
            </ul>
        </section>
        @include('admin.komponen.pengumuman')
    </div>
@endunless
@endsection
