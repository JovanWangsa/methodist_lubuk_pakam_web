@extends('layouts.situs')

{{--
    Profil unit: identitas, sambutan kepala sekolah, visi & misi, kurikulum, jajaran guru, fase pembelajaran.
    Satu model untuk empat unit, markup persis desain Stitch "Hal 11: Profil Unit SD".
--}}
@section('judul', 'Profil '.$unit->nama)
@section('deskripsi', 'Profil, visi misi, kurikulum, dan jajaran guru '.$unit->nama)
@section('main_kelas', 'w-full pt-20 lg:pt-[102px] bg-background min-h-screen')

@use('App\Support\TeksFormat')
@use('App\Support\Tautan')

@php
    $h = $k['hero'] ?? [];
    $kp = $k['kampus'] ?? [];
    $sb = $k['sambutan'] ?? [];
    $vs = $k['visi'] ?? [];
    $kr = $k['kurikulum'] ?? [];
    $gr = $k['guru'] ?? [];
    $fs = $k['fase'] ?? [];
    $cta = $k['cta'] ?? [];

    $warnaStat = [
        'secondary' => ['nilai' => 'text-primary', 'label' => 'text-secondary'],
        'primary' => ['nilai' => 'text-primary', 'label' => 'text-primary'],
        'tertiary' => ['nilai' => 'text-tertiary-container', 'label' => 'text-tertiary-container'],
        'aksen' => ['nilai' => 'text-secondary-container', 'label' => 'text-secondary'],
    ];
    $warnaMisi = [
        'secondary' => ['lencana' => 'bg-secondary-fixed text-on-secondary-fixed', 'teks' => 'text-secondary'],
        'primary' => ['lencana' => 'bg-primary-fixed text-on-primary-fixed-variant', 'teks' => 'text-primary'],
        'tertiary' => ['lencana' => 'bg-tertiary-fixed text-on-tertiary-fixed', 'teks' => 'text-tertiary-container'],
    ];
    $warnaKurikulum = [
        'secondary' => ['ikon' => 'bg-secondary-fixed text-on-secondary-fixed', 'label' => 'text-secondary'],
        'primary' => ['ikon' => 'bg-primary-fixed text-on-primary-fixed-variant', 'label' => 'text-primary'],
        'tertiary' => ['ikon' => 'bg-tertiary-fixed text-on-tertiary-fixed', 'label' => 'text-tertiary-container'],
    ];
    $warnaGuru = [
        'primary' => 'bg-primary text-on-primary',
        'secondary' => 'bg-secondary text-on-secondary',
        'tertiary-container' => 'bg-tertiary-container text-on-tertiary',
        'primary-container' => 'bg-primary-container text-on-primary',
        'secondary-container' => 'bg-secondary-container text-on-secondary-container',
        'tertiary' => 'bg-tertiary text-on-tertiary',
    ];
    $warnaFase = ['secondary' => 'bg-secondary-fixed text-on-secondary-fixed', 'primary' => 'bg-primary-fixed text-on-primary-fixed-variant', 'tertiary' => 'bg-tertiary-fixed text-on-tertiary-fixed'];

    // Kartu terakhir dibuat dua kolom bila jumlah kartu tidak habis dibagi tiga (seperti Misi 05 di desain).
    $lebar = fn (int $i, int $jumlah) => $i === $jumlah - 1 && $jumlah % 3 === 2;
    $jumlahMisi = $unit->misi->count();
    $jumlahKurikulum = $kurikulum->count();
@endphp

@section('konten')
<div class="flex flex-col w-full">
<x-unit.subnav :unit="$unit" aktif="profil" />
<!-- Page Header / Institutional Hero Identity Banner -->
<section class="w-full bg-gradient-to-b from-surface-container-high/60 via-background to-background py-space-xl">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
<div class="lg:col-span-8 flex flex-col gap-space-md">
<div class="flex flex-wrap items-center gap-space-xs">
<span class="px-space-md py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-md text-label-md font-bold uppercase tracking-wider">
 Jenjang {{ $unit->label_jenjang }}
 </span>
<span class="px-space-md py-1 rounded-full bg-surface-container-highest text-primary font-label-md text-label-md font-semibold flex items-center gap-1">
<span class="material-symbols-outlined text-[15px] text-secondary">verified</span> NPSN {{ $unit->npsn }}
 </span>
@if (! empty($h['lencana']))
<span class="px-space-md py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-md text-label-md font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[15px]">{{ $h['lencana_ikon'] ?? 'child_care' }}</span> {{ $h['lencana'] }}
 </span>
@endif
</div>
<div class="space-y-space-xs">
<span class="font-label-lg text-label-lg text-secondary font-bold uppercase tracking-wider">{{ $h['label'] ?? 'Profil Resmi Satuan Pendidikan' }}</span>
<h1 class="font-headline-lg text-headline-lg text-primary tracking-tight">
 {{ $unit->nama }}
 </h1>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-3xl leading-relaxed">
 {{ $h['deskripsi'] ?? $unit->deskripsi_singkat }}
 </p>
</div>
<!-- Official Stats Grid -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-space-sm pt-space-xs">
@foreach ($statistik as $s)
@php $w = $warnaStat[$s->warna] ?? $warnaStat['primary']; @endphp
<div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm flex flex-col">
<span class="font-headline-md text-headline-md {{ $w['nilai'] }} font-bold">{{ $s->nilai }}</span>
<span class="font-label-sm text-label-sm {{ $w['label'] }} font-semibold uppercase">{{ $s->label }}</span>
<span class="font-body-sm text-body-sm text-on-surface-variant mt-1 text-[12px]">{{ $s->keterangan }}</span>
</div>
@endforeach
</div>
</div>
<!-- Campus & Building Showcase Card -->
<div class="lg:col-span-4">
<div class="bg-surface-container-lowest rounded-2xl overflow-hidden shadow-md flex flex-col group">
<div class="relative h-60 w-full overflow-hidden">
<x-foto class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" :src="$kp['foto'] ?? $unit->gambar" :alt="$kp['judul'] ?? $unit->nama" />
<div class="absolute inset-0 bg-gradient-to-t from-primary/80 via-transparent to-transparent"></div>
<div class="absolute bottom-3 left-4 right-4 text-on-primary">
<span class="font-label-sm text-label-sm uppercase bg-secondary px-2.5 py-0.5 rounded-full font-bold">{{ $kp['label'] ?? 'Kampus Utama' }}</span>
<p class="font-headline-sm text-headline-sm mt-1 text-on-primary">{{ $kp['judul'] ?? '' }}</p>
</div>
</div>
<div class="p-space-md space-y-space-xs bg-surface-container-lowest">
<div class="flex items-start gap-2 text-on-surface-variant font-body-sm text-body-sm">
<span class="material-symbols-outlined text-primary text-[18px] shrink-0 mt-0.5">place</span>
<span>{{ $unit->alamat }}</span>
</div>
<div class="pt-space-xs flex items-center justify-between text-on-surface-variant font-label-sm text-label-sm">
<span class="inline-flex items-center gap-1 text-tertiary font-semibold">
<span class="material-symbols-outlined text-[15px]">{{ $kp['lencana_ikon'] ?? 'eco' }}</span> {{ $kp['lencana'] ?? '' }}
 </span>
<span class="text-primary font-bold">{{ $kp['status'] ?? '' }}</span>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Sambutan Kepala Sekolah -->
<section class="w-full py-space-xl bg-surface-container-lowest">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="rounded-2xl bg-surface-container p-space-lg md:p-space-xl shadow-sm">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
<div class="lg:col-span-5 flex flex-col items-center sm:items-start text-center sm:text-left">
<div class="relative w-64 h-80 sm:w-72 sm:h-96 rounded-2xl overflow-hidden shadow-md">
<x-foto class="w-full h-full object-cover" :src="$kepsek?->foto" :alt="$kepsek?->nama ?? ''" />
<div class="absolute bottom-0 inset-x-0 p-space-md bg-gradient-to-t from-primary/90 via-primary/50 to-transparent text-on-primary">
<p class="font-headline-sm text-headline-sm text-on-primary font-bold">{{ $kepsek?->nama }}</p>
<p class="font-label-sm text-label-sm text-secondary-fixed">Kepala Sekolah {{ $unit->nama }}</p>
</div>
</div>
<div class="mt-space-md flex flex-wrap gap-space-xs justify-center sm:justify-start">
@foreach ($sb['kualifikasi'] ?? [] as $kualifikasi)
<span class="px-space-md py-1 rounded-full bg-surface-container-lowest text-primary font-label-sm text-label-sm font-semibold shadow-xs">
 {{ $kualifikasi }}
 </span>
@endforeach
</div>
</div>
<div class="lg:col-span-7 flex flex-col gap-space-md">
<div class="inline-flex items-center gap-2 px-space-md py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold w-fit">
<span class="material-symbols-outlined text-[16px]">record_voice_over</span>
 {{ $sb['lencana'] ?? '' }}
 </div>
<h2 class="font-headline-md text-headline-md text-primary leading-tight">
 {{ $sb['judul'] ?? '' }}
 </h2>
<div class="space-y-space-sm font-body-md text-body-md text-on-surface-variant leading-relaxed">
@foreach ($sb['paragraf'] ?? [] as $paragraf)
<p>
 {{ TeksFormat::inline($paragraf) }}
 </p>
@endforeach
</div>
<div class="pt-space-sm flex items-center justify-between">
<div>
<p class="font-headline-sm text-headline-sm text-primary">{{ $kepsek?->nama }}</p>
<p class="font-label-sm text-label-sm text-on-surface-variant">Kepala Sekolah {{ $unit->nama }}</p>
</div>
<div class="w-12 h-12 rounded-xl bg-surface-container-highest flex items-center justify-center text-primary">
<span class="material-symbols-outlined text-2xl">format_quote</span>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- Visi & Misi Strategis -->
<section class="w-full py-space-xl bg-background">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="text-center max-w-3xl mx-auto mb-space-xl">
<span class="font-label-md text-label-md font-bold text-secondary uppercase tracking-widest">{{ $vs['label'] ?? '' }}</span>
<h2 class="font-headline-lg text-headline-lg text-primary mt-space-xs">{{ $vs['judul'] ?? '' }}</h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-xs">
 {{ $vs['deskripsi'] ?? '' }}
 </p>
</div>
<!-- Visi Banner Card -->
<div class="mb-space-lg p-space-lg md:p-space-xl rounded-2xl bg-primary text-on-primary shadow-lg relative overflow-hidden">
<div class="absolute -right-12 -top-12 w-64 h-64 rounded-full bg-primary-container/40 blur-2xl pointer-events-none"></div>
<div class="relative z-10 max-w-4xl">
<div class="inline-flex items-center gap-2 px-space-md py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold uppercase mb-space-sm">
<span class="material-symbols-outlined text-[15px]">lightbulb</span> {{ $vs['lencana'] ?? 'Visi Utama' }}
 </div>
<p class="font-headline-md text-headline-md sm:text-[32px] sm:leading-[40px] text-on-primary font-bold tracking-tight">
 “{{ $unit->visi }}”
 </p>
<div class="mt-space-md pt-space-md flex flex-wrap gap-space-lg text-primary-fixed font-label-sm text-label-sm">
@foreach ($vs['poin'] ?? [] as $poin)
<span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px] text-secondary-container">check_circle</span> {{ $poin }}</span>
@endforeach
</div>
</div>
</div>
<!-- Misi Strategis Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-md">
@foreach ($unit->misi as $i => $m)
@php $w = $warnaMisi[$m->warna] ?? $warnaMisi['primary']; $catatan = $m->catatan ?? []; @endphp
<div @class(['p-space-lg rounded-2xl bg-surface-container-lowest shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between', 'lg:col-span-2' => $lebar($i, $jumlahMisi)])>
<div class="space-y-space-sm">
<div class="flex items-center justify-between">
<span class="font-label-md text-label-md font-bold px-3 py-1 rounded-full {{ $w['lencana'] }}">
 Misi {{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}
 </span>
<span class="material-symbols-outlined {{ $w['teks'] }} text-2xl">{{ $m->ikon }}</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-primary">{{ $m->judul }}</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
 {{ $m->deskripsi }}
 </p>
</div>
@if (count($catatan) > 1)
<div class="mt-space-md pt-space-sm flex flex-wrap gap-space-md {{ $w['teks'] }} font-label-sm text-label-sm font-semibold">
@foreach ($catatan as $c)
<span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[15px]">{{ $c['ikon'] }}</span> {{ $c['teks'] }}</span>
@endforeach
</div>
@elseif (count($catatan) === 1)
<div class="mt-space-md pt-space-sm flex items-center gap-1.5 {{ $w['teks'] }} font-label-sm text-label-sm font-semibold">
<span class="material-symbols-outlined text-[15px]">{{ $catatan[0]['ikon'] }}</span> {{ $catatan[0]['teks'] }}
 </div>
@endif
</div>
@endforeach
</div>
</div>
</section>
<!-- Kurikulum -->
<section class="w-full py-space-xl bg-surface-container-low" id="kurikulum-{{ $unit->kode }}">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="flex flex-col md:flex-row md:items-end justify-between gap-space-md mb-space-xl">
<div class="max-w-2xl">
<span class="font-label-md text-label-md font-bold text-secondary uppercase tracking-widest">{{ $kr['label'] ?? '' }}</span>
<h2 class="font-headline-lg text-headline-lg text-primary mt-space-xs">{{ $kr['judul'] ?? '' }}</h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-xs">
 {{ $kr['deskripsi'] ?? '' }}
 </p>
</div>
<div class="flex items-center gap-space-xs">
<span class="px-space-md py-1.5 rounded-full bg-primary text-on-primary font-label-sm text-label-sm font-bold flex items-center gap-1">
<span class="material-symbols-outlined text-[16px]">school</span> {{ $kr['lencana'] ?? '' }}
 </span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-space-lg">
@foreach ($kurikulum as $i => $p)
@php $w = $warnaKurikulum[$p->warna] ?? $warnaKurikulum['primary']; $kartuLebar = $lebar($i, $jumlahKurikulum); @endphp
<div @class(['bg-surface-container-lowest rounded-2xl p-space-lg shadow-sm flex flex-col justify-between', 'lg:col-span-2' => $kartuLebar])>
<div>
<div class="w-12 h-12 rounded-xl {{ $w['ikon'] }} flex items-center justify-center mb-space-md">
<span class="material-symbols-outlined text-2xl">{{ $p->ikon }}</span>
</div>
<span class="font-label-sm text-label-sm font-bold {{ $w['label'] }} uppercase">{{ $p->kategori }}</span>
<h3 class="font-headline-sm text-headline-sm text-primary mt-1">{{ $p->judul }}</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs leading-relaxed">
 {{ TeksFormat::inline($p->deskripsi) }}
 </p>
</div>
@if ($kartuLebar)
<div class="mt-space-md pt-space-sm flex flex-wrap items-center justify-between gap-space-sm bg-surface-container-low p-space-sm rounded-lg text-on-surface-variant font-label-sm text-label-sm">
<span class="font-semibold text-primary">{{ $p->catatan_label }}</span>
<span class="px-2.5 py-0.5 rounded-full bg-surface-container-highest text-primary font-bold">{{ $p->catatan }}</span>
</div>
@else
<div class="mt-space-md pt-space-sm bg-surface-container-low p-space-sm rounded-lg flex items-center justify-between text-on-surface-variant font-label-sm text-label-sm">
<span>{{ $p->catatan_label }}</span>
<span class="font-bold text-primary">{{ $p->catatan }}</span>
</div>
@endif
</div>
@endforeach
</div>
</div>
</section>
<!-- Jajaran Guru & Pendidik -->
<section class="w-full py-space-xl bg-surface-container-lowest" id="guru-{{ $unit->kode }}">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="text-center max-w-3xl mx-auto mb-space-xl">
<span class="font-label-md text-label-md font-bold text-secondary uppercase tracking-widest">{{ $gr['label'] ?? '' }}</span>
<h2 class="font-headline-lg text-headline-lg text-primary mt-space-xs">{{ $gr['judul'] ?? '' }}</h2>
<p class="font-body-md text-body-md text-on-surface-variant mt-space-xs">
 {{ $gr['deskripsi'] ?? '' }}
 </p>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-space-lg">
@foreach ($guru as $g)
<div class="bg-surface-container rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col">
<div class="h-64 w-full relative">
<x-foto class="w-full h-full object-cover" :src="$g->foto" :alt="$g->nama" />
@if ($g->label)
<span class="absolute top-3 right-3 px-3 py-1 rounded-full {{ $warnaGuru[$g->warna] ?? $warnaGuru['primary'] }} font-label-sm text-label-sm font-bold shadow-sm">
 {{ $g->label }}
 </span>
@endif
</div>
<div class="p-space-lg flex-1 flex flex-col justify-between">
<div>
<h3 class="font-headline-sm text-headline-sm text-primary font-bold">{{ $g->nama }}</h3>
<p class="font-label-sm text-label-sm text-secondary font-semibold mt-0.5">{{ $g->jabatan }}</p>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-space-xs">
 {{ $g->bio }}
 </p>
</div>
<div class="mt-space-md pt-space-xs flex items-center justify-between text-on-surface-variant font-label-sm text-label-sm">
<span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[15px] text-primary">school</span> {{ $g->pendidikan }}</span>
@if ($g->pengalaman_tahun)
<span class="text-primary font-semibold">{{ $g->pengalaman_tahun }} Th Pengalaman</span>
@endif
</div>
</div>
</div>
@endforeach
</div>
</div>
</section>
<!-- Fase Pembelajaran -->
<section class="w-full py-space-xl bg-background">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="p-space-lg md:p-space-xl rounded-2xl bg-surface-container shadow-sm">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
<div class="lg:col-span-5 space-y-space-sm">
<span class="font-label-md text-label-md font-bold text-secondary uppercase tracking-widest">{{ $fs['label'] ?? '' }}</span>
<h2 class="font-headline-md text-headline-md text-primary leading-tight">
 {{ $fs['judul'] ?? '' }}
 </h2>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed">
 {{ $fs['deskripsi'] ?? '' }}
 </p>
<div class="pt-space-sm space-y-space-sm">
@foreach ($unit->fase as $f)
<div class="p-space-md rounded-xl bg-surface-container-lowest shadow-xs">
<div class="flex items-center gap-2">
<span class="w-7 h-7 rounded-full {{ $warnaFase[$f->warna] ?? $warnaFase['primary'] }} flex items-center justify-center font-bold text-xs">{{ $f->kode }}</span>
<h4 class="font-headline-sm text-headline-sm text-primary">{{ $f->nama }}</h4>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
 {{ $f->deskripsi }}
 </p>
</div>
@endforeach
</div>
</div>
<div class="lg:col-span-7">
<div class="rounded-2xl overflow-hidden shadow-md relative h-96">
<x-foto class="w-full h-full object-cover" :src="$fs['foto'] ?? null" :alt="$fs['foto_judul'] ?? ''" />
<div class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent"></div>
<div class="absolute bottom-6 left-6 right-6 text-on-primary flex flex-col gap-2">
<span class="px-3 py-1 rounded-full bg-secondary text-on-secondary text-xs font-bold uppercase w-fit">{{ $fs['foto_label'] ?? '' }}</span>
<p class="font-headline-sm text-headline-sm text-on-primary">
 {{ $fs['foto_judul'] ?? '' }}
 </p>
<div class="flex flex-wrap gap-x-4 gap-y-1 text-primary-fixed font-label-sm text-label-sm pt-1">
@foreach ($fs['foto_poin'] ?? [] as $poin)
<span>• {{ $poin }}</span>
@endforeach
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</section>
<!-- PPDB Conversion Section Unit -->
<section class="w-full py-space-xl bg-primary text-on-primary">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl items-center">
<div class="lg:col-span-7 space-y-space-sm">
<div class="inline-flex items-center gap-2 px-space-md py-1 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold uppercase">
<span class="material-symbols-outlined text-[16px]">campaign</span> {{ $cta['lencana'] ?? '' }}
 </div>
<h2 class="font-headline-lg text-headline-lg text-on-primary tracking-tight">
 {{ $cta['judul'] ?? '' }}
 </h2>
<p class="font-body-md text-body-md text-primary-fixed leading-relaxed">
 {{ $cta['deskripsi'] ?? '' }}
 </p>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm pt-space-xs">
@foreach ($cta['poin'] ?? [] as $poin)
<div class="flex items-center gap-2.5 text-on-primary font-body-sm text-body-sm">
<span class="material-symbols-outlined text-secondary-container text-xl">done_all</span>
<span>{{ $poin }}</span>
</div>
@endforeach
</div>
</div>
<div class="lg:col-span-5">
<div class="p-space-lg md:p-space-xl rounded-2xl bg-surface-container-lowest text-on-surface shadow-xl flex flex-col gap-space-md">
<div>
<span class="font-label-sm text-label-sm font-bold text-secondary uppercase">{{ $cta['kartu_label'] ?? '' }}</span>
<h3 class="font-headline-sm text-headline-sm text-primary mt-1">{{ $cta['kartu_judul'] ?? '' }}</h3>
<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
 {{ $cta['kartu_isi'] ?? '' }}
 </p>
</div>
<div class="flex flex-col gap-space-xs">
<a class="w-full py-3.5 px-space-md rounded-xl bg-secondary-container text-on-secondary-container font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 hover:brightness-105 active:scale-98 transition-all shadow-md" href="{{ route('unit.ppdb', $unit) }}">
<span class="material-symbols-outlined text-[20px]">how_to_reg</span>
 {{ $cta['tombol_daftar'] ?? '' }}
 </a>
<a class="w-full py-3.5 px-space-md rounded-xl bg-surface-container text-primary font-label-lg text-label-lg font-bold flex items-center justify-center gap-2 hover:bg-surface-container-high transition-all" href="{{ Tautan::katalog() }}" target="_blank" rel="noopener">
<span class="material-symbols-outlined text-[20px]">file_download</span>
 {{ $cta['tombol_brosur'] ?? '' }}
 </a>
<a class="w-full py-3 px-space-md rounded-xl bg-surface-container-low text-on-surface-variant font-label-md text-label-md font-semibold flex items-center justify-center gap-2 hover:text-primary hover:bg-surface-container transition-all" href="{{ Tautan::whatsapp($unit->nomorWhatsapp(), $cta['pesan_wa'] ?? null) }}" target="_blank" rel="noopener">
<span class="material-symbols-outlined text-[18px] text-tertiary-container">chat</span>
 {{ $cta['tombol_wa'] ?? '' }} ({{ Tautan::nomorTampil($unit->nomorWhatsapp()) }})
 </a>
</div>
<div class="pt-space-xs text-center border-t-0 font-label-sm text-label-sm text-on-surface-variant">
<span>{{ $cta['jam_layanan'] ?? '' }}</span>
</div>
</div>
</div>
</div>
</div>
</section>
</div>
<x-banner-ppdb />
@endsection
