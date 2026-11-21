@extends('admin.layouts.panel')

@section('judul', 'Peran & Izin')
@section('subjudul', 'Matriks hak akses. Izin diubah di config/izin.php lalu jalankan HakAksesSeeder, supaya setiap perubahan tercatat di kode.')

@section('isi')
<div class="grid grid-cols-1 md:grid-cols-5 gap-space-md mb-space-lg">
    @foreach ($peran as $r)
        <div class="a-kartu">
            <p class="font-label-lg text-label-lg text-on-surface">{{ $r->nama }}</p>
            <p class="font-body-sm text-body-sm text-on-surface-variant">{{ $r->deskripsi }}</p>
            <p class="mt-space-xs font-label-sm text-label-sm text-on-surface-variant">{{ $r->users_count }} akun{{ $r->terbatas_unit ? ' • terbatas unit' : '' }}</p>
        </div>
    @endforeach
</div>
<div class="a-kartu p-0 md:p-0 overflow-x-auto">
    <table class="a-tabel">
        <thead><tr><th scope="col">Izin</th>@foreach ($peran as $r)<th class="text-center" scope="col">{{ $r->nama }}</th>@endforeach</tr></thead>
        <tbody>
        @foreach ($izin as $grup => $daftar)
            <tr><th class="bg-surface-container-low font-label-md text-label-md text-on-surface" colspan="{{ $peran->count() + 1 }}" scope="colgroup">{{ $grup }}</th></tr>
            @foreach ($daftar as $i)
                <tr>
                    <th class="font-normal" scope="row">{{ $i->nama }}<span class="block font-mono text-[12px] text-on-surface-variant">{{ $i->kode }}</span></th>
                    @foreach ($peran as $r)
                        @php $punya = $r->permissions->contains('id', $i->id); @endphp
                        <td class="text-center"><span aria-label="{{ $punya ? 'Ya' : 'Tidak' }}" class="material-symbols-outlined text-[20px] {{ $punya ? 'text-tertiary' : 'text-outline-variant' }}">{{ $punya ? 'check_circle' : 'remove' }}</span></td>
                    @endforeach
                </tr>
            @endforeach
        @endforeach
        </tbody>
    </table>
</div>
@endsection
