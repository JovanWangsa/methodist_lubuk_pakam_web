@extends('admin.layouts.panel')

@section('judul', 'Identitas '.$unit->nama)
@section('remah')<a class="hover:text-on-surface" href="{{ route('admin.unit.index') }}">Data Unit</a>@endsection

@php
    $isian = [
        'nama' => ['Nama unit *', 'text'], 'nama_singkat' => ['Nama singkat *', 'text'], 'label_jenjang' => ['Jenjang kelas (mis. Kelas 1 - 6)', 'text'],
        'rentang_usia' => ['Rentang usia', 'text'], 'npsn' => ['NPSN', 'text'], 'akreditasi' => ['Akreditasi', 'text'],
        'nilai_akreditasi' => ['Nilai akreditasi', 'text'], 'tahun_berdiri' => ['Tahun berdiri', 'number'], 'telepon' => ['Telepon', 'text'],
        'whatsapp' => ['WhatsApp unit (62…, kosong = nomor admin sekolah)', 'tel'], 'email' => ['Email', 'email'],
        'jam_operasional' => ['Jam operasional', 'text'], 'kuota_per_kelas' => ['Kuota per kelas', 'number'],
    ];
@endphp

@section('isi')
<form action="{{ route('admin.unit.update', $unit) }}" class="a-kartu max-w-4xl space-y-space-md" enctype="multipart/form-data" method="POST" novalidate>
    @csrf @method('PUT')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
        @foreach ($isian as $kolom => [$label, $jenis])
            <div>
                <label class="a-label" for="{{ $kolom }}">{{ $label }}</label>
                <input class="a-input" id="{{ $kolom }}" name="{{ $kolom }}" type="{{ $jenis }}" value="{{ old($kolom, $unit->{$kolom}) }}">
                @error($kolom)<p class="a-galat">{{ $message }}</p>@enderror
            </div>
        @endforeach
        <div>
            <label class="a-label" for="kepala_guru_id">Kepala sekolah</label>
            <select class="a-input" id="kepala_guru_id" name="kepala_guru_id">
                <option value="">Pilih dari data guru unit ini…</option>
                @foreach ($guru as $g)<option value="{{ $g->id }}" @selected((string) old('kepala_guru_id', $unit->kepala_guru_id) === (string) $g->id)>{{ $g->nama }}</option>@endforeach
            </select>
        </div>
    </div>
    <div>
        <label class="a-label" for="alamat">Alamat</label>
        <input class="a-input" id="alamat" name="alamat" type="text" value="{{ old('alamat', $unit->alamat) }}">
    </div>
    <div>
        <label class="a-label" for="deskripsi_singkat">Deskripsi singkat (kartu di halaman Unit Pendidikan)</label>
        <textarea class="a-input" id="deskripsi_singkat" name="deskripsi_singkat" rows="3">{{ old('deskripsi_singkat', $unit->deskripsi_singkat) }}</textarea>
    </div>
    <div>
        <label class="a-label" for="visi">Visi</label>
        <textarea class="a-input" id="visi" name="visi" rows="3">{{ old('visi', $unit->visi) }}</textarea>
    </div>
    <div>
        <label class="a-label" for="gambar">Foto gedung</label>
        @if ($unit->gambar)<img alt="" class="mb-space-xs h-28 rounded-lg object-cover" data-pratinjau src="{{ asset($unit->gambar) }}">@else<img alt="" class="hidden mb-space-xs h-28 rounded-lg object-cover" data-pratinjau>@endif
        <input accept="image/jpeg,image/png,image/webp" class="a-input" data-pratinjau-input id="gambar" name="gambar" type="file">
    </div>
    @can('unit.kelola')
        <div class="flex flex-wrap gap-space-lg">
            <label class="flex items-center gap-2 font-body-md text-body-md"><input @checked(old('aktif', $unit->aktif)) class="rounded border-outline-variant" name="aktif" type="checkbox" value="1"> Unit aktif (tampil di website)</label>
            <label class="flex items-center gap-2 font-body-md text-body-md"><input @checked(old('punya_halaman_alumni', $unit->punya_halaman_alumni)) class="rounded border-outline-variant" name="punya_halaman_alumni" type="checkbox" value="1"> Punya halaman Alumni</label>
        </div>
    @endcan
    <div class="flex gap-space-sm pt-space-sm border-t border-surface-container">
        <button class="a-tombol-utama" type="submit"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">save</span> Simpan</button>
        <a class="a-tombol-kedua" href="{{ route('admin.unit.index') }}">Batal</a>
    </div>
</form>
@endsection
