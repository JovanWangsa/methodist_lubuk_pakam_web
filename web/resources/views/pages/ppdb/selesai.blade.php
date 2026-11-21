@extends('layouts.situs')

{{--
    Halaman setelah pendaftaran terkirim. Isinya persis modal sukses di desain Stitch "Hal. 28 PPDB Step 3"
    (Pendaftaran Berhasil Terkirim), ditampilkan sebagai kartu di tengah halaman agar bisa dicetak
    sebagai bukti pendaftaran. Teks dari blok konten ppdb.selesai.
--}}
@section('judul', 'Pendaftaran PPDB Terkirim')
@section('main_kelas', 'w-full pt-20 lg:pt-[102px] bg-surface min-h-[calc(100vh-80px)]')
@section('tanpa_ppdb', '1')
@section('robots', 'noindex, nofollow')

@use('App\Support\TeksFormat')

@push('head')
<style>@media print{header,footer,[data-tombol-gulir],[data-tanpa-cetak]{display:none!important}main{padding-top:0!important}[data-bukti]{box-shadow:none!important}}</style>
@endpush

@section('konten')
<section class="relative w-full overflow-hidden bg-primary py-space-xl min-h-[70vh] flex items-center">
<div class="absolute inset-0 opacity-10 pointer-events-none bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:16px_16px]"></div>
<div class="relative z-10 w-full flex items-center justify-center p-gutter-mobile">
<div class="bg-surface-container-lowest rounded-xl max-w-lg w-full p-space-lg md:p-space-xl shadow-xl flex flex-col gap-space-md relative" data-bukti role="status">
<div class="w-16 h-16 rounded-full bg-tertiary-container text-on-tertiary flex items-center justify-center mx-auto shadow-md">
<span class="material-symbols-outlined text-[36px]">check_circle</span>
</div>
<div class="text-center">
<span class="font-label-sm text-label-sm text-tertiary-container font-bold tracking-wider uppercase">{{ $k['label'] ?? '' }}</span>
<h1 class="font-headline-md text-headline-md font-bold text-primary mt-1">{{ $k['judul'] ?? '' }}</h1>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">
 {{ $k['deskripsi'] ?? '' }}
 </p>
</div>
<div class="bg-surface-container-low rounded-xl p-space-md flex flex-col items-center gap-space-xs border-0">
<p class="font-label-sm text-label-sm text-on-surface-variant uppercase">{{ $k['nomor_label'] ?? '' }}</p>
<span class="font-headline-md text-[22px] leading-8 sm:text-headline-md font-bold text-primary tracking-wide text-center whitespace-nowrap">{{ $pendaftar->no_pendaftaran }}</span>
<span class="inline-flex items-center gap-1 font-label-sm text-label-sm text-tertiary font-semibold">
<span class="material-symbols-outlined text-[14px]">verified</span>
 {{ $k['status'] ?? '' }}@if ($pendaftar->gelombang) • {{ $pendaftar->gelombang->nama }}@elseif ($gelombangAktif) • {{ $gelombangAktif }}@endif
 </span>
<p class="font-body-sm text-body-sm text-on-surface text-center mt-space-xs">{{ $pendaftar->namaLengkap() }} • {{ $pendaftar->unit?->nama }}</p>
</div>
<div class="space-y-space-sm text-body-sm text-body-sm text-on-surface">
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-primary text-[20px] mt-0.5">calendar_month</span>
<div>
<p class="font-semibold text-primary">{{ $k['jadwal_judul'] ?? '' }}</p>
<p class="text-on-surface-variant">{{ $k['jadwal_isi'] ?? '' }}</p>
</div>
</div>
<div class="flex items-start gap-space-sm">
<span class="material-symbols-outlined text-primary text-[20px] mt-0.5">payments</span>
<div>
<p class="font-semibold text-primary">{{ $k['biaya_judul'] ?? '' }}</p>
<p class="text-on-surface-variant">{{ TeksFormat::inline($k['biaya_isi'] ?? '') }}</p>
</div>
</div>
</div>
<div class="pt-space-sm flex flex-col sm:flex-row gap-space-sm" data-tanpa-cetak>
<button class="flex-1 inline-flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-lg bg-surface-container-highest text-primary font-label-lg text-label-lg font-semibold hover:bg-surface-container-high transition-colors" type="button" data-cetak>
<span class="material-symbols-outlined text-[18px]">print</span>
<span>{{ $k['tombol_cetak'] ?? '' }}</span>
</button>
<a class="flex-1 inline-flex items-center justify-center gap-space-xs px-space-md py-space-sm rounded-lg bg-primary text-on-primary font-label-lg text-label-lg font-semibold hover:brightness-110 shadow-sm transition-all" href="{{ route('beranda') }}">
<span>{{ $k['tombol_beranda'] ?? '' }}</span>
<span class="material-symbols-outlined text-[18px]">home</span>
</a>
</div>
</div>
</div>
</section>
@endsection

@push('scripts')
    <script src="{{ \App\Support\Aset::url('js/ppdb.js') }}" defer></script>
@endpush
