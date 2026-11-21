@extends('admin.layouts.panel')

@section('judul', $p->no_pendaftaran ?? 'Draf pendaftaran')
@section('subjudul', $p->namaLengkap().' • '.$p->unit?->nama)
@section('remah')<a class="hover:text-on-surface" href="{{ route('admin.ppdb.index') }}">Pendaftar PPDB</a>@endsection

@php
    $baris = fn ($label, $nilai) => ['label' => $label, 'nilai' => filled($nilai) ? $nilai : '–'];
    $tinggal = ['orang_tua' => 'Orang tua', 'wali' => 'Wali', 'lainnya' => 'Lainnya'];
    $dataSiswa = [
        $baris('Email', $p->email), $baris('No. HP', $p->no_hp),
        $baris('Tempat, tanggal lahir', $p->tempat_lahir.', '.$p->tanggal_lahir?->locale('id')->translatedFormat('d F Y')),
        $baris('Alamat', $p->alamat), $baris('Golongan darah', $p->golongan_darah),
        $baris('Tinggi / berat', ($p->tinggi_cm ? $p->tinggi_cm.' cm' : '–').' / '.($p->berat_kg ? $p->berat_kg.' kg' : '–')),
        $baris('Tinggal bersama', ($tinggal[$p->tinggal_bersama] ?? $p->tinggal_bersama).($p->tinggal_bersama_ket ? ' ('.$p->tinggal_bersama_ket.')' : '')),
        $baris('Asal sekolah', $p->asal_sekolah), $baris('Jalur', $p->jalur?->nama), $baris('Gelombang', $p->gelombang?->nama),
        $baris('Tahun ajaran', $p->tahunAjaran?->nama), $baris('Daftar dari', $p->sumber === 'unit' ? 'Halaman PPDB '.$p->unit?->nama : 'Halaman PPDB utama'),
    ];
@endphp

@section('aksi')
    @include('admin.komponen.status-ppdb', ['status' => $p->status])
@endsection

@section('isi')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-space-lg">
    <div class="lg:col-span-2 space-y-space-lg">
        <section class="a-kartu">
            <h2 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm">Data calon siswa</h2>
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-space-lg gap-y-space-sm font-body-sm text-body-sm">
                @foreach ($dataSiswa as $d)
                    <div><dt class="text-on-surface-variant">{{ $d['label'] }}</dt><dd class="font-semibold text-on-surface">{{ $d['nilai'] }}</dd></div>
                @endforeach
            </dl>
        </section>
        <section class="a-kartu">
            <h2 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm">Orang tua / wali</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-space-md">
                @forelse ($p->orangTua as $o)
                    <div class="rounded-lg bg-surface-container-low p-space-md font-body-sm text-body-sm">
                        <p class="font-label-md text-label-md text-on-surface-variant uppercase">{{ ucfirst($o->hubungan) }}@if ($o->hubungan_keluarga) ({{ \App\Http\Controllers\PendaftaranController::HUBUNGAN_WALI[$o->hubungan_keluarga] ?? $o->hubungan_keluarga }})@endif</p>
                        <p class="font-semibold text-on-surface">{{ $o->nama }}</p>
                        <p>{{ $o->pekerjaan ?? '–' }}</p>
                        <p>{{ $penghasilan[$o->rentang_penghasilan] ?? '–' }}</p>
                        <p>{{ $o->no_hp ?? '–' }}</p>
                        <p class="text-on-surface-variant">{{ $o->alamat }}</p>
                    </div>
                @empty
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Belum diisi.</p>
                @endforelse
            </div>
        </section>
        <section class="a-kartu">
            <h2 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm">Dokumen</h2>
            <ul class="divide-y divide-surface-container">
                @forelse ($p->dokumen as $d)
                    <li class="py-2 flex items-center justify-between gap-space-md font-body-sm text-body-sm">
                        <span class="flex items-center gap-2"><span aria-hidden="true" class="material-symbols-outlined text-[20px] text-on-surface-variant">{{ str_contains($d->mime, 'pdf') ? 'picture_as_pdf' : 'image' }}</span>
                            {{ \App\Models\PpdbDokumen::NAMA_JENIS[$d->jenis] ?? $d->jenis }} <span class="text-on-surface-variant">({{ number_format($d->ukuran / 1024, 0, ',', '.') }} KB)</span></span>
                        <a class="a-tombol-kedua px-space-sm py-1" href="{{ route('admin.ppdb.dokumen', [$p, $d]) }}" rel="noopener" target="_blank"><span aria-hidden="true" class="material-symbols-outlined text-[18px]">open_in_new</span> Buka</a>
                    </li>
                @empty
                    <li class="py-2 font-body-sm text-body-sm text-on-surface-variant">Belum ada dokumen.</li>
                @endforelse
            </ul>
        </section>
    </div>
    <aside class="space-y-space-lg">
        <section class="a-kartu">
            <h2 class="font-headline-sm text-headline-sm text-on-surface mb-space-sm">Keputusan</h2>
            @can('ppdb.verifikasi')
                <form action="{{ route('admin.ppdb.status', $p) }}" class="space-y-space-sm" method="POST">
                    @csrf @method('PUT')
                    <fieldset class="space-y-1">
                        <legend class="a-label">Status</legend>
                        @foreach (['terkirim' => 'Terkirim (belum diperiksa)', 'diverifikasi' => 'Diverifikasi (berkas lengkap)', 'diterima' => 'Diterima (buat akun siswa)', 'ditolak' => 'Ditolak'] as $kode => $label)
                            <label class="flex items-center gap-2 font-body-sm text-body-sm"><input @checked(old('status', $p->status) === $kode) name="status" type="radio" value="{{ $kode }}"> {{ $label }}</label>
                        @endforeach
                    </fieldset>
                    <div>
                        <label class="a-label" for="jalur_id">Jalur pendaftaran</label>
                        <select class="a-input" id="jalur_id" name="jalur_id">
                            <option value="">Belum ditetapkan</option>
                            @foreach ($jalur as $j)
                                <option value="{{ $j->id }}" @selected((string) old('jalur_id', $p->jalur_id) === (string) $j->id)>{{ $j->nama }}</option>
                            @endforeach
                        </select>
                        <p class="a-bantuan">Formulir PPDB tidak meminta jalur; panitia menetapkannya di sini (misalnya jalur prestasi bila ada sertifikat).</p>
                        @error('jalur_id')<p class="a-galat">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="a-label" for="catatan_admin">Catatan untuk pendaftar</label>
                        <textarea class="a-input" id="catatan_admin" name="catatan_admin" rows="3">{{ old('catatan_admin', $p->catatan_admin) }}</textarea>
                        <p class="a-bantuan">Terlihat oleh siswa di dasbornya.</p>
                    </div>
                    <button class="a-tombol-utama w-full" type="submit" @disabled($p->status === 'draf')>Simpan keputusan</button>
                </form>
            @else
                <p class="font-body-sm text-body-sm text-on-surface-variant">Anda hanya bisa melihat data ini.</p>
            @endcan
        </section>
        <section class="a-kartu font-body-sm text-body-sm space-y-1">
            <h2 class="font-headline-sm text-headline-sm text-on-surface mb-space-xs">Riwayat</h2>
            <p>Dibuat: {{ $p->created_at->locale('id')->translatedFormat('d M Y, H.i') }}</p>
            <p>Dikirim: {{ $p->submitted_at?->locale('id')->translatedFormat('d M Y, H.i') ?? '–' }}</p>
            <p>Diverifikasi: {{ $p->diverifikasi_at?->locale('id')->translatedFormat('d M Y, H.i') ?? '–' }}</p>
            <p>Akun siswa: {{ $p->user?->email ?? 'belum dibuat' }}</p>
        </section>
    </aside>
</div>
@endsection
