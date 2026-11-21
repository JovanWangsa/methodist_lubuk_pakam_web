@extends('layouts.situs')

{{--
    Informasi unit: jadwal operasional, alur harian, fasilitas, ekstrakurikuler, agenda, dan capaian prestasi.
    Satu model untuk empat unit, markup persis desain Stitch "Hal 12: Informasi Unit SD".
--}}
@section('judul', 'Informasi '.$unit->nama)
@section('deskripsi', 'Jadwal, fasilitas, ekstrakurikuler, dan agenda '.$unit->nama)
@section('main_kelas', 'w-full pt-20 lg:pt-[102px] bg-background min-h-screen')

@use('App\Support\TeksFormat')
@use('App\Support\Tautan')

@php
    $h = $k['hero'] ?? [];
    $jd = $k['jadwal'] ?? [];
    $fs = $k['fasilitas'] ?? [];
    $ek = $k['ekstrakurikuler'] ?? [];
    $ag = $k['agenda'] ?? [];
    $pr = $k['prestasi'] ?? [];
    $cta = $k['cta'] ?? [];

    $warnaStat = ['primary' => 'text-primary', 'secondary' => 'text-secondary', 'tertiary' => 'text-tertiary-container text-tertiary'];
    $warnaJadwal = [
        'tertiary' => ['kode' => 'bg-tertiary-fixed text-on-tertiary-fixed', 'hari' => 'bg-surface-container-high text-primary', 'ikon' => 'text-tertiary'],
        'secondary' => ['kode' => 'bg-secondary-fixed text-on-secondary-fixed', 'hari' => 'bg-secondary-fixed/50 text-secondary', 'ikon' => 'text-secondary'],
        'primary' => ['kode' => 'bg-primary-fixed text-on-primary-fixed-variant', 'hari' => 'bg-surface-container-high text-primary', 'ikon' => 'text-primary'],
    ];
    $warnaKeterangan = [
        'secondary' => 'inline-flex items-center gap-1 text-secondary',
        'tertiary' => 'inline-flex items-center gap-1 text-tertiary font-bold',
    ];
    $warnaEkskul = [
        'tertiary' => 'bg-tertiary-fixed text-on-tertiary-fixed',
        'secondary' => 'bg-secondary-fixed text-on-secondary-fixed',
        'primary' => 'bg-primary-fixed text-on-primary-fixed-variant',
    ];
    $warnaAgenda = [
        'primary' => ['kotak' => 'bg-primary-container text-on-primary', 'bulan' => 'font-label-sm text-label-sm font-semibold uppercase text-secondary-fixed', 'kategori' => 'text-secondary'],
        'secondary' => ['kotak' => 'bg-secondary-container text-on-secondary-container', 'bulan' => 'font-label-sm text-label-sm font-semibold uppercase', 'kategori' => 'text-tertiary'],
        'tertiary' => ['kotak' => 'bg-tertiary-fixed text-on-tertiary-fixed', 'bulan' => 'font-label-sm text-label-sm font-semibold uppercase', 'kategori' => 'text-primary'],
        'netral' => ['kotak' => 'bg-surface-container-highest text-primary', 'bulan' => 'font-label-sm text-label-sm font-semibold uppercase', 'kategori' => 'text-secondary'],
    ];
    $warnaRekap = [
        'primary' => ['lingkar' => 'text-primary', 'titik' => 'bg-primary', 'angka' => 'text-primary'],
        'secondary' => ['lingkar' => 'text-secondary-container', 'titik' => 'bg-secondary-container', 'angka' => 'text-secondary'],
        'tertiary' => ['lingkar' => 'text-tertiary-fixed-dim', 'titik' => 'bg-tertiary-fixed-dim', 'angka' => 'text-tertiary'],
    ];

    // Diagram lingkaran capaian prestasi dihitung dari tabel rekap_prestasi.
    $keliling = 238.7; // 2 x pi x r (r = 38)
    $totalTrofi = $rekap->sum('jumlah');
    $potongan = [];
    $geser = 0.0;
    foreach ($rekap as $r) {
        $persen = $totalTrofi > 0 ? (int) round($r->jumlah / $totalTrofi * 100) : 0;
        $panjang = round($persen / 100 * $keliling, 1);
        $potongan[] = ['data' => $r, 'persen' => $persen, 'panjang' => $panjang, 'geser' => $geser];
        $geser = round($geser + $panjang, 1);
    }
@endphp

@section('konten')
<div class="flex flex-col w-full">
<x-unit.subnav :unit="$unit" aktif="informasi" />
<!-- Hero Informasi -->
<section class="w-full py-space-xl">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
<div class="lg:col-span-7 flex flex-col">
<div class="flex items-center gap-2 mb-space-sm">
<span class="h-2 w-2 rounded-full bg-secondary-container"></span>
<span class="font-label-sm text-label-sm uppercase tracking-wider text-secondary font-bold">{{ $h['label'] ?? '' }}</span>
</div>
<h1 class="font-headline-lg text-headline-lg text-primary tracking-tight mb-space-sm">
 {{ $h['judul'] ?? '' }}
 </h1>
<p class="font-body-lg text-body-lg text-on-surface-variant mb-space-lg">
 {{ $h['deskripsi'] ?? '' }}
 </p>
<div class="grid grid-cols-3 gap-space-md">
@foreach ($statistik as $s)
<div class="bg-surface-container p-space-md rounded-xl flex flex-col">
<span class="font-headline-sm text-headline-sm {{ $warnaStat[$s->warna] ?? 'text-primary' }} font-bold">{{ $s->nilai }}</span>
<span class="font-label-sm text-label-sm text-on-surface-variant">{{ $s->label }}</span>
</div>
@endforeach
</div>
</div>
<div class="lg:col-span-5 relative">
<div class="rounded-xl overflow-hidden shadow-xl aspect-[4/3] bg-surface-container-high">
<x-foto class="w-full h-full object-cover" :src="$h['foto'] ?? null" :alt="$h['judul'] ?? ''" />
</div>
<div class="absolute -bottom-4 -left-4 bg-surface-container-lowest p-space-md rounded-xl shadow-lg max-w-xs flex items-center gap-space-sm">
<div class="w-10 h-10 rounded-lg bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-xl">{{ $h['kartu']['ikon'] ?? 'auto_stories' }}</span>
</div>
<div>
<p class="font-label-md text-label-md text-primary font-bold">{{ $h['kartu']['judul'] ?? '' }}</p>
<p class="font-label-sm text-label-sm text-on-surface-variant">{{ $h['kartu']['isi'] ?? '' }}</p>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Jadwal Operasional -->
<section class="w-full py-space-xl bg-surface-container-low">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="flex flex-col md:flex-row md:items-end justify-between mb-space-xl gap-space-sm">
<div>
<span class="font-label-sm text-label-sm uppercase font-bold text-secondary tracking-wider">{{ $jd['label'] ?? '' }}</span>
<h2 class="font-headline-md text-headline-md text-primary mt-space-xs">{{ $jd['judul'] ?? '' }}</h2>
</div>
<div class="inline-flex items-center gap-2 px-space-md py-1.5 rounded-full bg-surface-container-lowest text-on-surface-variant font-label-sm text-label-sm shadow-sm">
<span class="material-symbols-outlined text-[16px] text-primary">schedule</span>
 {{ $jd['ringkas'] ?? '' }}
 </div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg mb-space-xl">
@foreach ($unit->jadwalOperasional as $j)
@php $w = $warnaJadwal[$j->warna] ?? $warnaJadwal['primary']; $waktu = $j->waktu ?? []; @endphp
<div class="lg:col-span-6 bg-surface-container-lowest rounded-xl p-space-lg shadow-sm flex flex-col justify-between">
<div>
<div class="flex items-center justify-between mb-space-md">
<div class="flex items-center gap-space-sm">
<span class="w-9 h-9 rounded-lg {{ $w['kode'] }} flex items-center justify-center font-bold font-label-lg text-label-lg">{{ $j->kode }}</span>
<div>
<h3 class="font-headline-sm text-headline-sm text-primary">{{ $j->judul }}</h3>
<p class="font-label-sm text-label-sm text-on-surface-variant">{{ $j->subjudul }}</p>
</div>
</div>
<span class="px-space-sm py-1 rounded-full {{ $w['hari'] }} font-label-sm text-label-sm font-semibold">{{ $j->hari }}</span>
</div>
@if (count($waktu) > 1)
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm mb-space-md">
@foreach ($waktu as $i => $wk)
<div class="bg-surface-container-low rounded-lg p-space-md">
<span class="font-label-sm text-label-sm text-on-surface-variant block mb-1">{{ $wk['label'] }}</span>
<span @class(['font-headline-sm text-headline-sm font-extrabold tracking-tight', 'text-primary' => $i === 0, 'text-secondary' => $i > 0])>{{ $wk['jam'] }} <span class="text-xs font-normal">WIB</span></span>
</div>
@endforeach
</div>
@elseif (count($waktu) === 1)
<div class="bg-surface-container-low rounded-lg p-space-md mb-space-md flex items-center justify-between">
<div class="flex items-center gap-space-sm">
<span class="material-symbols-outlined text-secondary text-2xl">alarm</span>
<span class="font-label-lg text-label-lg font-bold text-on-surface">{{ $waktu[0]['label'] }}</span>
</div>
<span class="font-headline-sm text-headline-sm text-primary font-extrabold tracking-tight">{{ $waktu[0]['jam'] }} <span class="text-xs font-normal">WIB</span></span>
</div>
@endif
<ul class="space-y-space-sm font-body-sm text-body-sm text-on-surface-variant">
@foreach ($j->poin ?? [] as $poin)
<li class="flex items-start gap-2">
<span class="material-symbols-outlined text-[18px] {{ $w['ikon'] }} mt-0.5">check_circle</span>
<span>{{ $poin }}</span>
</li>
@endforeach
</ul>
</div>
@if ($j->catatan)
<div class="mt-space-lg pt-space-sm flex items-center gap-2 text-on-surface-variant font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px] text-secondary">info</span>
<span>{{ $j->catatan }}</span>
</div>
@endif
</div>
@endforeach
</div>
<div class="bg-surface-container-lowest rounded-xl p-space-lg shadow-sm">
<h3 class="font-headline-sm text-headline-sm text-primary mb-space-sm">{{ $jd['alur_judul'] ?? '' }}</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-lg">{{ $jd['alur_deskripsi'] ?? '' }}</p>
<div class="grid grid-cols-1 md:grid-cols-5 gap-space-md relative">
@foreach ($unit->jadwalHarian as $i => $l)
<div class="{{ $l->sorot ? 'bg-secondary-fixed/30' : 'bg-surface-container-low' }} p-space-md rounded-xl relative flex flex-col justify-between">
<div>
<div class="flex items-center justify-between mb-2">
<span class="font-label-sm text-label-sm font-bold text-secondary uppercase">Langkah {{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
<span class="material-symbols-outlined {{ $l->sorot ? 'text-secondary' : 'text-primary' }} text-xl">{{ $l->ikon }}</span>
</div>
<h4 class="font-label-lg text-label-lg font-bold {{ $l->sorot ? 'text-secondary' : 'text-primary' }} mb-1">{{ $l->jam }}</h4>
<p class="font-body-sm text-body-sm font-semibold text-on-surface mb-1">{{ $l->judul }}</p>
<p class="font-label-sm text-label-sm text-on-surface-variant">{{ $l->deskripsi }}</p>
</div>
<div class="mt-space-md pt-space-xs text-xs {{ $l->sorot ? 'text-secondary' : 'text-primary' }} font-medium">{{ $l->lokasi }}</div>
</div>
@endforeach
</div>
</div>
</div>
</section>
<!-- Fasilitas Khusus -->
<section class="w-full py-space-xl">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="max-w-3xl mb-space-xl">
<span class="font-label-sm text-label-sm uppercase font-bold text-secondary tracking-wider">{{ $fs['label'] ?? '' }}</span>
<h2 class="font-headline-md text-headline-md text-primary mt-space-xs">{{ $fs['judul'] ?? '' }}</h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-xs">
 {{ $fs['deskripsi'] ?? '' }}
 </p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
@foreach ($fasilitas as $f)
<div class="bg-surface-container-lowest rounded-xl overflow-hidden shadow-sm flex flex-col group hover:-translate-y-1 transition-transform">
<div class="h-48 overflow-hidden bg-surface-container">
<x-foto class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" :src="$f->foto" :alt="$f->nama" />
</div>
<div class="p-space-lg flex-1 flex flex-col justify-between">
<div>
<div class="flex items-center gap-2 mb-2">
<span class="material-symbols-outlined text-primary text-xl">{{ $f->ikon }}</span>
<h3 class="font-headline-sm text-headline-sm text-primary">{{ $f->nama }}</h3>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
 {{ $f->deskripsi }}
 </p>
</div>
<div class="mt-space-md pt-space-sm flex items-center justify-between text-on-surface-variant font-label-sm text-label-sm">
<span class="font-semibold text-primary">{{ $f->keterangan_1 }}</span>
@if ($f->ikon_keterangan)
<span class="{{ $warnaKeterangan[$f->warna] ?? $warnaKeterangan['secondary'] }}"><span class="material-symbols-outlined text-[15px]">{{ $f->ikon_keterangan }}</span> {{ $f->keterangan_2 }}</span>
@else
<span class="text-secondary font-semibold">{{ $f->keterangan_2 }}</span>
@endif
</div>
</div>
</div>
@endforeach
</div>
</div>
</section>
<!-- Ekstrakurikuler -->
@if ($ekstrakurikuler->isNotEmpty())
<section class="w-full py-space-xl bg-surface-container" id="ekskul-jadwal">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="flex flex-col md:flex-row md:items-end justify-between mb-space-xl gap-space-sm">
<div>
<span class="font-label-sm text-label-sm uppercase font-bold text-secondary tracking-wider">{{ $ek['label'] ?? '' }}</span>
<h2 class="font-headline-md text-headline-md text-primary mt-space-xs">{{ $ek['judul'] ?? '' }}</h2>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">{{ $ek['deskripsi'] ?? '' }}</p>
</div>
<a class="inline-flex items-center gap-2 px-space-md py-2 rounded-lg bg-surface-container-lowest text-primary font-label-sm text-label-sm font-bold shadow-sm hover:bg-surface-container-high transition-colors" href="#agenda-{{ $unit->kode }}">
<span class="material-symbols-outlined text-[16px]">calendar_month</span> {{ $ek['tautan'] ?? 'Lihat Agenda Tahunan' }}
</a>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-space-md">
@foreach ($ekstrakurikuler as $e)
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col justify-between">
<div>
<div class="w-12 h-12 rounded-lg {{ $warnaEkskul[$e->warna] ?? $warnaEkskul['primary'] }} flex items-center justify-center mb-space-md shadow-sm">
<span class="material-symbols-outlined text-2xl">{{ $e->ikon }}</span>
</div>
<span class="font-label-sm text-label-sm text-secondary font-bold uppercase">{{ $e->kategori }}</span>
<h3 class="font-headline-sm text-headline-sm text-primary mt-1 mb-space-sm">{{ $e->nama }}</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">
 {{ $e->deskripsi }}
 </p>
</div>
<div class="mt-space-lg pt-space-sm bg-surface-container-low p-space-sm rounded-lg flex items-center justify-between text-on-surface-variant font-label-sm text-label-sm">
<span>Peserta: {{ $e->peserta }}</span>
<span class="font-semibold text-primary">{{ $e->hari }} • {{ $e->jam }}</span>
</div>
</div>
@endforeach
</div>
</div>
</section>
@endif
<!-- Agenda & Prestasi -->
<section class="w-full py-space-xl" id="agenda-{{ $unit->kode }}">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-start">
<div class="{{ $rekap->isNotEmpty() ? 'lg:col-span-7' : 'lg:col-span-12' }}">
<span class="font-label-sm text-label-sm uppercase font-bold text-secondary tracking-wider">{{ $ag['label'] ?? '' }}</span>
<h2 class="font-headline-md text-headline-md text-primary mt-space-xs mb-space-lg">{{ $ag['judul'] ?? '' }}</h2>
<div class="space-y-space-md">
@foreach ($agenda as $a)
@php $w = $warnaAgenda[$a->warna] ?? $warnaAgenda['primary']; @endphp
<div class="p-space-lg rounded-xl bg-surface-container-lowest shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-space-md">
<div class="flex items-start gap-space-md">
<div class="w-14 h-14 rounded-xl {{ $w['kotak'] }} flex flex-col items-center justify-center shrink-0">
<span class="{{ $w['bulan'] }}">{{ strtoupper($a->tanggal->locale('id')->translatedFormat('M')) }}</span>
<span class="font-headline-sm text-headline-sm leading-none font-extrabold">{{ $a->tanggal->format('d') }}</span>
</div>
<div>
<div class="inline-flex items-center gap-1 {{ $w['kategori'] }} font-label-sm text-label-sm font-bold mb-1">
<span class="material-symbols-outlined text-[15px]">{{ $a->ikon }}</span> {{ $a->kategori }}
</div>
<h3 class="font-label-lg text-label-lg font-bold text-primary">{{ $a->judul }}</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant">{{ $a->deskripsi }}</p>
</div>
</div>
<span class="inline-block whitespace-nowrap text-xs font-semibold px-space-sm py-1 rounded bg-surface-container text-on-surface-variant">{{ $a->lokasi }}</span>
</div>
@endforeach
</div>
</div>
@if ($rekap->isNotEmpty())
<div class="lg:col-span-5 bg-surface-container-low rounded-xl p-space-lg">
<div class="flex items-center gap-2 mb-space-sm">
<span class="material-symbols-outlined text-secondary">workspace_premium</span>
<span class="font-label-sm text-label-sm font-bold text-secondary uppercase">{{ $pr['label'] ?? '' }}</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-primary mb-space-xs">{{ $pr['judul'] ?? '' }}</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mb-space-lg">{{ $pr['deskripsi'] ?? '' }}</p>
<div class="flex items-center justify-center mb-space-lg">
<div class="relative w-44 h-44 flex items-center justify-center">
<svg class="w-full h-full transform -rotate-90" viewBox="0 0 100 100" aria-hidden="true">
<circle class="text-surface-container-high fill-none" cx="50" cy="50" r="38" stroke="currentColor" stroke-width="12"></circle>
@foreach ($potongan as $p)
<circle class="{{ $warnaRekap[$p['data']->warna]['lingkar'] ?? 'text-primary' }} fill-none transition-all duration-1000" cx="50" cy="50" r="38" stroke="currentColor" stroke-dasharray="{{ $p['panjang'] }} {{ $keliling }}" stroke-dashoffset="{{ $p['geser'] ? -$p['geser'] : 0 }}" stroke-width="12"></circle>
@endforeach
</svg>
<div class="absolute flex flex-col items-center justify-center text-center">
<span class="font-headline-md text-headline-md text-primary font-bold">{{ $totalTrofi }}</span>
<span class="font-label-sm text-[11px] text-on-surface-variant uppercase font-medium">{{ $pr['satuan'] ?? 'Trofi & Medali' }}</span>
</div>
</div>
</div>
<div class="space-y-space-sm mb-space-lg">
@foreach ($potongan as $p)
@php $w = $warnaRekap[$p['data']->warna] ?? $warnaRekap['primary']; @endphp
<div class="flex items-center justify-between text-on-surface-variant font-label-sm text-label-sm bg-surface-container-lowest p-2 rounded-lg">
<div class="flex items-center gap-2">
<span class="w-3 h-3 rounded-full {{ $w['titik'] }}"></span>
<span class="font-medium text-on-surface">{{ $p['data']->kategori }}</span>
</div>
<span class="font-bold {{ $w['angka'] }}">{{ $p['persen'] }}%</span>
</div>
@endforeach
</div>
@if ($prestasiTeranyar)
<div class="bg-surface-container-lowest p-space-md rounded-xl">
<span class="font-label-sm text-label-sm font-bold text-secondary block mb-1">Prestasi Teranyar {{ $prestasiTeranyar->tahun_ajaran }}</span>
<p class="font-body-sm text-body-sm text-on-surface font-semibold">{{ $prestasiTeranyar->judul }}</p>
<p class="font-label-sm text-label-sm text-on-surface-variant mt-1">Diraih oleh {{ $prestasiTeranyar->peraih }}.</p>
</div>
@endif
</div>
@endif
</div>
</div>
</section>
<!-- CTA PPDB Unit -->
<section class="w-full py-space-xl bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="bg-gradient-to-r from-primary to-primary-container text-on-primary rounded-xl p-space-lg md:p-space-xl shadow-lg relative overflow-hidden">
<div class="absolute -right-10 -bottom-10 opacity-10 pointer-events-none">
<span class="material-symbols-outlined text-[240px]">school</span>
</div>
<div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-7">
<span class="inline-flex items-center gap-1.5 px-space-sm py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold uppercase mb-space-sm">
<span class="material-symbols-outlined text-[15px]">verified</span> {{ $cta['lencana'] ?? '' }}
</span>
<h2 class="font-headline-md text-headline-md text-on-primary tracking-tight">
 {{ $cta['judul'] ?? '' }}
 </h2>
<p class="font-body-sm text-body-sm text-primary-fixed mt-space-xs max-w-xl">
 {{ $cta['deskripsi'] ?? '' }}
 </p>
</div>
<div class="lg:col-span-5 flex flex-col sm:flex-row lg:flex-col gap-space-sm w-full">
<a class="inline-flex items-center justify-center gap-2 px-space-lg py-3 rounded-lg bg-secondary-container text-on-secondary-container font-label-lg text-label-lg font-bold shadow-md hover:brightness-105 active:scale-95 transition-all text-center" href="{{ route('unit.ppdb', $unit) }}">
<span class="material-symbols-outlined text-[20px]">how_to_reg</span>
<span>{{ $cta['tombol_daftar'] ?? '' }}</span>
</a>
<a class="inline-flex items-center justify-center gap-2 px-space-lg py-3 rounded-lg bg-surface-container-lowest/15 backdrop-blur-md text-on-primary font-label-lg text-label-lg font-semibold hover:bg-surface-container-lowest/25 transition-all text-center" href="{{ Tautan::katalog() }}" target="_blank" rel="noopener">
<span class="material-symbols-outlined text-[20px]">picture_as_pdf</span>
<span>{{ $cta['tombol_brosur'] ?? '' }}</span>
</a>
<a class="inline-flex items-center justify-center gap-2 px-space-lg py-3 rounded-lg bg-tertiary-fixed text-on-tertiary-fixed font-label-lg text-label-lg font-bold hover:brightness-105 transition-all text-center" href="{{ Tautan::whatsapp($unit->nomorWhatsapp(), $cta['pesan_wa'] ?? null) }}" target="_blank" rel="noopener">
<span class="material-symbols-outlined text-[20px]">chat</span>
<span>WhatsApp Admisi: {{ Tautan::nomorTampil($unit->nomorWhatsapp()) }}</span>
</a>
</div>
</div>
</div>
</div>
</section>
</div>
<x-banner-ppdb />
@endsection
