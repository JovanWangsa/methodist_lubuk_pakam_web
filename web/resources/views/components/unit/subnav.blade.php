@props(['unit', 'aktif'])

@php
    // Warna aksen tiap unit. Model navigasi mengikuti Sub-Navigasi Internal TK (Stitch Hal. 6):
    // identitas unit di kiri, tombol halaman di kanan, bisa digeser di layar kecil.
    $tema = [
        'tk' => ['ikon' => 'child_care', 'bulat' => 'bg-tertiary text-on-tertiary', 'aktif' => 'bg-tertiary-fixed text-on-tertiary-fixed'],
        'sd' => ['ikon' => 'menu_book', 'bulat' => 'bg-secondary text-on-secondary', 'aktif' => 'bg-secondary-fixed text-on-secondary-fixed'],
        'smp' => ['ikon' => 'psychology', 'bulat' => 'bg-primary-container text-on-primary', 'aktif' => 'bg-primary-fixed text-on-primary-fixed-variant'],
        'sma' => ['ikon' => 'school', 'bulat' => 'bg-primary text-on-primary', 'aktif' => 'bg-primary text-on-primary'],
    ][$unit->kode] ?? ['ikon' => 'school', 'bulat' => 'bg-primary text-on-primary', 'aktif' => 'bg-primary text-on-primary'];

    $singkat = strtoupper($unit->kode);
    $menu = [
        ['kunci' => 'home', 'teks' => "Home {$singkat}", 'rute' => route('unit.home', $unit)],
        ['kunci' => 'profil', 'teks' => "Profil {$singkat}", 'rute' => route('unit.profil', $unit)],
        ['kunci' => 'informasi', 'teks' => "Informasi {$singkat}", 'rute' => route('unit.informasi', $unit)],
    ];
    if ($unit->punya_halaman_alumni) {
        $menu[] = ['kunci' => 'alumni', 'teks' => "Alumni {$singkat}", 'rute' => route('unit.alumni', $unit)];
    }
    $biasa = 'px-space-md py-2 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-primary hover:bg-surface-container-low transition-all whitespace-nowrap';
@endphp

<section class="w-full bg-surface-container-lowest sticky top-20 lg:top-[102px] z-30 shadow-[0_4px_16px_-4px_rgba(30,58,138,0.06)]">
<div class="max-w-7xl mx-auto px-margin-mobile md:px-margin-tablet lg:px-margin">
<div class="flex items-center justify-between py-space-sm gap-space-sm md:gap-space-md">
<div class="flex items-center gap-space-xs shrink-0">
<a aria-label="Kembali ke Unit Pendidikan" class="inline-flex items-center gap-1 pl-space-xs pr-space-xs sm:pr-space-sm py-2 rounded-lg font-label-md text-label-md text-on-surface-variant hover:text-primary hover:bg-surface-container-low transition-all whitespace-nowrap" href="{{ route('unit.index') }}">
<span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span><span class="hidden sm:inline">Unit Pendidikan</span>
</a>
<span class="hidden sm:inline text-outline-variant" aria-hidden="true">/</span>
<span class="hidden sm:inline-flex items-center justify-center w-8 h-8 rounded-full {{ $tema['bulat'] }}">
<span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $tema['ikon'] }}</span>
</span>
<span class="font-headline-sm text-headline-sm text-primary font-bold sm:pr-space-md whitespace-nowrap">Unit {{ $singkat }}</span>
</div>
<nav aria-label="Halaman {{ $unit->nama }}" class="flex items-center gap-space-xs min-w-0 overflow-x-auto" data-geser-aktif>
@foreach ($menu as $item)
<a @class([$biasa => $aktif !== $item['kunci'], "px-space-md py-2 rounded-lg font-label-md text-label-md {$tema['aktif']} font-bold shadow-sm whitespace-nowrap" => $aktif === $item['kunci']]) @if ($aktif === $item['kunci']) aria-current="page" data-aktif @endif href="{{ $item['rute'] }}">
 {{ $item['teks'] }}
</a>
@endforeach
<a @class(['px-space-md py-2 rounded-lg font-label-md text-label-md text-secondary font-bold hover:bg-secondary-fixed/30 transition-all flex items-center gap-1 whitespace-nowrap' => $aktif !== 'ppdb', 'px-space-md py-2 rounded-lg font-label-md text-label-md bg-secondary-fixed text-on-secondary-fixed font-bold shadow-sm flex items-center gap-1 whitespace-nowrap' => $aktif === 'ppdb']) @if ($aktif === 'ppdb') aria-current="page" data-aktif @endif href="{{ route('unit.ppdb', $unit) }}">
<span class="material-symbols-outlined text-[16px]" aria-hidden="true">stars</span> PPDB Khusus {{ $singkat }}
</a>
</nav>
</div>
</div>
</section>
