@extends('layouts.situs')

{{-- PPDB Langkah 2: data ayah, ibu, dan wali (wali wajib bila calon siswa tinggal bersama wali). --}}
@section('judul', 'Pendaftaran PPDB: Langkah 2')
@section('tanpa_ppdb', '1')

@php
    $isian = 'w-full h-12 px-4 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary transition-all';
    $label = 'block font-label-md text-label-md text-on-surface font-semibold mb-1';
    $wajibWali = $pendaftar->tinggal_bersama === 'wali';
    $pihak = ['ayah' => ['Ayah', true], 'ibu' => ['Ibu', true], 'wali' => ['Wali', $wajibWali]];
    $ortu = $pendaftar->orangTua->keyBy('hubungan');
@endphp

@section('konten')
<div class="flex flex-col w-full">
@include('ppdb._kepala', ['langkah' => 2, 'judul' => 'Data Orang Tua / Wali', 'deskripsi' => 'Calon siswa: '.$pendaftar->namaLengkap().' • '.$pendaftar->unit?->nama])
<section class="w-full py-space-xl bg-background">
<div class="max-w-4xl mx-auto px-margin-mobile md:px-margin-tablet">
<form action="{{ route('ppdb.langkah2.simpan') }}" class="space-y-space-lg" method="post" novalidate>
@csrf
@if ($errors->any())
<div class="p-space-md bg-error-container text-on-error-container rounded-xl font-body-sm text-body-sm" role="alert">Data belum lengkap. Periksa kembali isian yang ditandai.</div>
@endif
<label class="flex items-start gap-space-sm p-space-md rounded-xl bg-surface-container-low cursor-pointer">
<input @checked(old('alamat_sama')) class="w-5 h-5 rounded mt-0.5 text-primary focus:ring-primary" name="alamat_sama" type="checkbox" value="1"/>
<span class="font-body-sm text-body-sm text-on-surface"><strong class="font-semibold">Alamat orang tua/wali sama dengan alamat calon siswa</strong> ({{ $pendaftar->alamat }})</span>
</label>
@foreach ($pihak as $kunci => [$nama, $wajib])
@php $lama = $ortu->get($kunci); $t = $wajib ? ' *' : ''; @endphp
<fieldset class="bg-surface-container-lowest p-space-lg md:p-space-xl rounded-2xl shadow-sm space-y-space-md">
<legend class="sr-only">Data {{ $nama }}</legend>
<div class="flex items-center justify-between gap-space-sm">
<h2 class="font-headline-sm text-headline-sm text-primary font-bold">Data {{ $nama }}</h2>
<span class="px-space-md py-1 rounded-full font-label-sm text-label-sm font-bold {{ $wajib ? 'bg-secondary-fixed text-on-secondary-fixed' : 'bg-surface-container text-on-surface-variant' }}">{{ $wajib ? 'Wajib' : 'Opsional' }}</span>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div>
<label class="{{ $label }}" for="{{ $kunci }}-nama">Nama {{ $nama }}{{ $t }}</label>
<input class="{{ $isian }}" id="{{ $kunci }}-nama" name="{{ $kunci }}[nama]" type="text" value="{{ old("$kunci.nama", $lama?->nama) }}"/>
@error("$kunci.nama")<p class="mt-1 font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
<div>
<label class="{{ $label }}" for="{{ $kunci }}-pekerjaan">Pekerjaan{{ $t }}</label>
<input class="{{ $isian }}" id="{{ $kunci }}-pekerjaan" name="{{ $kunci }}[pekerjaan]" type="text" value="{{ old("$kunci.pekerjaan", $lama?->pekerjaan) }}"/>
@error("$kunci.pekerjaan")<p class="mt-1 font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
<div>
<label class="{{ $label }}" for="{{ $kunci }}-penghasilan">Rentang Penghasilan per Bulan{{ $t }}</label>
<select class="{{ $isian }}" id="{{ $kunci }}-penghasilan" name="{{ $kunci }}[rentang_penghasilan]">
<option value="">Pilih</option>
@foreach ($penghasilan as $nilai => $teks)
<option value="{{ $nilai }}" @selected(old("$kunci.rentang_penghasilan", $lama?->rentang_penghasilan) === $nilai)>{{ $teks }}</option>
@endforeach
</select>
@error("$kunci.rentang_penghasilan")<p class="mt-1 font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
<div>
<label class="{{ $label }}" for="{{ $kunci }}-hp">Nomor HP / WhatsApp{{ $t }}</label>
<input class="{{ $isian }}" id="{{ $kunci }}-hp" inputmode="tel" name="{{ $kunci }}[no_hp]" placeholder="08xxxxxxxxxx" type="tel" value="{{ old("$kunci.no_hp", $lama?->no_hp) }}"/>
@error("$kunci.no_hp")<p class="mt-1 font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
</div>
<div>
<label class="{{ $label }}" for="{{ $kunci }}-alamat">Alamat {{ $nama }}</label>
<textarea class="w-full min-h-20 px-4 py-3 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary transition-all" id="{{ $kunci }}-alamat" name="{{ $kunci }}[alamat]" rows="2">{{ old("$kunci.alamat", $lama?->alamat) }}</textarea>
</div>
</fieldset>
@endforeach
<div class="flex flex-col-reverse sm:flex-row gap-space-sm justify-between">
<a class="inline-flex items-center justify-center gap-2 py-3.5 px-space-lg rounded-xl bg-surface-container text-primary font-label-lg text-label-lg font-bold hover:bg-surface-container-high transition-all" href="{{ $pendaftar->sumber === 'unit' ? route('unit.ppdb', $pendaftar->unit).'#formulir' : route('ppdb.daftar') }}">
<span class="material-symbols-outlined text-[20px]">arrow_back</span> Kembali ke Langkah 1
</a>
<button class="inline-flex items-center justify-center gap-2 py-3.5 px-space-lg rounded-xl bg-primary text-on-primary font-label-lg text-label-lg font-bold shadow-md hover:bg-primary-container transition-all" type="submit">
 Lanjut ke Langkah 3: Dokumen <span class="material-symbols-outlined text-[20px]">arrow_forward</span>
</button>
</div>
</form>
</div>
</section>
</div>
@endsection
