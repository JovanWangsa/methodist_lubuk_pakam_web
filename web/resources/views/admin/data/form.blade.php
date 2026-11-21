@extends('admin.layouts.panel')

{{-- Formulir umum tambah/ubah untuk sumber data di config/dasbor.php. --}}
@use('App\Support\SumberData')
@php
    $baru = ! $baris->exists;
    $user = auth()->user();
@endphp
@section('judul', ($baru ? 'Tambah ' : 'Ubah ').$s->judul())
@section('remah')<a class="hover:text-on-surface" href="{{ route('admin.data.index', $s->kunci) }}">{{ $s->judul() }}</a>@endsection

@section('isi')
<form action="{{ $baru ? route('admin.data.store', $s->kunci) : route('admin.data.update', [$s->kunci, $baris->id]) }}" class="a-kartu max-w-3xl space-y-space-md" enctype="multipart/form-data" method="POST" novalidate>
    @csrf
    @unless ($baru) @method('PUT') @endunless
    <input name="kembali_unit" type="hidden" value="{{ request('unit') }}">

    @if ($s->pakaiUnit())
        <div>
            <label class="a-label" for="unit_id">Unit{{ $s->def['unit'] === 'wajib' || $user->terbatasUnit() ? ' *' : '' }}</label>
            <select class="a-input" id="unit_id" name="unit_id" @disabled($user->terbatasUnit() && $units->count() === 1)>
                @if ($s->def['unit'] === 'opsional' && ! $user->terbatasUnit())<option value="">Semua unit</option>@endif
                @foreach ($units as $u)<option value="{{ $u->id }}" @selected((string) old('unit_id', $baris->unit_id) === (string) $u->id)>{{ $u->nama }}</option>@endforeach
            </select>
            @if ($user->terbatasUnit() && $units->count() === 1)<input name="unit_id" type="hidden" value="{{ $units->first()->id }}">@endif
            @error('unit_id')<p class="a-galat">{{ $message }}</p>@enderror
        </div>
    @endif

    @foreach ($s->def['isian'] as $kolom => $isian)
        @php
            $id = 'isian-'.$kolom;
            $wajib = $isian['wajib'] ?? false;
            $nilai = old($kolom, SumberData::teksIsian($baris->{$kolom}, $isian['jenis']));
        @endphp
        @if ($isian['jenis'] === 'centang')
            <label class="flex items-center gap-2 font-body-md text-body-md">
                <input @checked(old($kolom, $baris->{$kolom})) class="rounded border-outline-variant text-primary" name="{{ $kolom }}" type="checkbox" value="1"> {{ $isian['label'] }}
            </label>
        @else
            <div>
                <label class="a-label" for="{{ $id }}">{{ $isian['label'] }}{{ $wajib ? ' *' : '' }}</label>
                @switch($isian['jenis'])
                    @case('teksarea')
                    @case('baris')
                    @case('json')
                        <textarea @class(['a-input', 'font-mono text-[13px]' => $isian['jenis'] === 'json']) id="{{ $id }}" name="{{ $kolom }}" rows="{{ $isian['jenis'] === 'teksarea' ? 5 : 4 }}">{{ $nilai }}</textarea>
                        @break
                    @case('pilihan')
                        <select class="a-input" id="{{ $id }}" name="{{ $kolom }}">
                            <option value="">Pilih…</option>
                            @foreach ($opsi[$kolom] as $k => $teks)<option value="{{ $k }}" @selected((string) $nilai === (string) $k)>{{ $teks }}</option>@endforeach
                        </select>
                        @break
                    @case('foto')
                        @if ($baris->{$kolom})
                            <img alt="" class="mb-space-xs h-28 rounded-lg object-cover" data-pratinjau src="{{ asset($baris->{$kolom}) }}">
                            <label class="mb-space-xs flex items-center gap-2 font-body-sm text-body-sm"><input class="rounded border-outline-variant" name="hapus_{{ $kolom }}" type="checkbox" value="1"> Hapus foto</label>
                        @else
                            <img alt="" class="hidden mb-space-xs h-28 rounded-lg object-cover" data-pratinjau>
                        @endif
                        <input accept="image/jpeg,image/png,image/webp" class="a-input" data-pratinjau-input id="{{ $id }}" name="{{ $kolom }}" type="file">
                        <p class="a-bantuan">JPG, PNG, atau WebP. Otomatis dikompres ke WebP 3 ukuran.</p>
                        @break
                    @case('tanggal')
                        <input class="a-input" id="{{ $id }}" name="{{ $kolom }}" type="date" value="{{ old($kolom, $baris->{$kolom} ? \Illuminate\Support\Carbon::parse($baris->{$kolom})->format('Y-m-d') : '') }}">
                        @break
                    @case('waktu')
                        <input class="a-input" id="{{ $id }}" name="{{ $kolom }}" type="datetime-local" value="{{ old($kolom, $baris->{$kolom} ? \Illuminate\Support\Carbon::parse($baris->{$kolom})->format('Y-m-d\TH:i') : '') }}">
                        @break
                    @case('angka')
                        <input class="a-input" id="{{ $id }}" inputmode="numeric" min="0" name="{{ $kolom }}" type="number" value="{{ $nilai }}">
                        @break
                    @default
                        <input class="a-input" id="{{ $id }}" name="{{ $kolom }}" type="{{ $isian['jenis'] === 'email' ? 'email' : 'text' }}" value="{{ $nilai }}">
                @endswitch
                @if (! empty($isian['bantuan']))<p class="a-bantuan">{{ $isian['bantuan'] }}</p>@endif
                @error($kolom)<p class="a-galat">{{ $message }}</p>@enderror
            </div>
        @endif
    @endforeach

    <div class="flex gap-space-sm pt-space-sm border-t border-surface-container">
        <button class="a-tombol-utama" type="submit"><span aria-hidden="true" class="material-symbols-outlined text-[20px]">save</span> Simpan</button>
        <a class="a-tombol-kedua" href="{{ route('admin.data.index', ['sumber' => $s->kunci] + array_filter(['unit' => request('unit')])) }}">Batal</a>
    </div>
</form>
@endsection
