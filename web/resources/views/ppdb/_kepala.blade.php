{{--
    Kepala halaman PPDB utama dan penanda langkah. SEMENTARA: desain Stitch halaman PPDB utama
    (Langkah 1-3) belum diterima, jadi tampilan ini disusun dari token desain yang sama.
    Variabel: $langkah (1, 2, 3, atau 4 untuk selesai).
--}}
@php
    $daftarLangkah = [1 => 'Data Calon Siswa', 2 => 'Data Orang Tua / Wali', 3 => 'Dokumen & Kirim'];
@endphp
<section class="w-full py-space-xl bg-surface-container-low relative overflow-hidden">
<div class="absolute -right-20 -top-24 w-96 h-96 rounded-full bg-secondary-fixed-dim/20 blur-3xl pointer-events-none"></div>
<div class="max-w-4xl mx-auto px-margin-mobile md:px-margin-tablet relative z-10 text-center">
<div class="inline-flex items-center gap-2 px-space-md py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold mb-space-md">
<span class="material-symbols-outlined text-[15px] text-secondary">how_to_reg</span>
 Pendaftaran Peserta Didik Baru Online
</div>
<h1 class="font-headline-lg text-headline-lg text-primary tracking-tight">{{ $judul }}</h1>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-sm max-w-2xl mx-auto">{{ $deskripsi }}</p>
<ol class="mt-space-lg grid grid-cols-3 gap-space-sm text-left" aria-label="Langkah pendaftaran">
@foreach ($daftarLangkah as $no => $nama)
<li @class(['p-space-sm rounded-xl flex items-center gap-space-sm', 'bg-primary text-on-primary shadow-md' => $no === $langkah, 'bg-surface-container-lowest text-primary' => $no < $langkah, 'bg-surface-container text-on-surface-variant' => $no > $langkah]) @if ($no === $langkah) aria-current="step" @endif>
<span @class(['w-8 h-8 rounded-full flex items-center justify-center font-bold font-label-lg text-label-lg shrink-0', 'bg-secondary-container text-on-secondary-container' => $no === $langkah, 'bg-tertiary-fixed text-on-tertiary-fixed' => $no < $langkah, 'bg-surface-container-highest' => $no > $langkah])>
@if ($no < $langkah)<span class="material-symbols-outlined text-[18px]" aria-hidden="true">check</span><span class="sr-only">Selesai:</span>@else{{ $no }}@endif
</span>
<span class="font-label-md text-label-md font-semibold leading-tight">{{ $nama }}</span>
</li>
@endforeach
</ol>
</div>
</section>
