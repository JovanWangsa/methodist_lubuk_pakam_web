@extends('layouts.situs')

{{--
    Halaman Alumni (khusus unit yang punya_halaman_alumni, saat ini SMA). Markup persis desain Stitch
    "Hal 23: Alumni Khusus Unit SMA" tanpa navigasi kiri; navigasi memakai model TK.
    Formulir sensus benar-benar tersimpan ke tabel alumni dengan status "menunggu" verifikasi admin.
--}}
@section('judul', 'Alumni '.$unit->nama)
@section('deskripsi', 'Ikatan alumni, tokoh alumni, program, dan sensus alumni '.$unit->nama)
@section('main_kelas', 'w-full pt-20 lg:pt-[102px] bg-background min-h-screen')

@use('App\Support\TeksFormat')
@use('App\Support\Tautan')

@php
    $h = $k['hero'] ?? [];
    $so = $k['sorotan'] ?? [];
    $pg = $k['program'] ?? [];
    $pilar = $pg['pilar'] ?? [];
    $ss = $k['sensus'] ?? [];
    $cta = $k['cta'] ?? [];

    $warnaStat = ['primary' => 'text-on-primary', 'secondary' => 'text-secondary-fixed', 'tertiary' => 'text-tertiary-fixed'];
    $warnaBidang = ['tertiary' => 'text-tertiary-container', 'primary' => 'text-primary', 'secondary' => 'text-secondary'];
    $isian = 'w-full h-12 px-space-md rounded-lg bg-surface-container-lowest text-on-surface border-0 focus:outline-none focus:ring-2 focus:ring-primary shadow-sm font-body-sm';
    $label = 'font-label-md text-label-md text-on-surface font-semibold';
@endphp

@section('konten')
<div class="flex flex-col w-full">
<x-unit.subnav :unit="$unit" aktif="alumni" />
<div class="max-w-7xl mx-auto w-full px-margin-mobile md:px-margin-tablet lg:px-margin py-space-md">
<!-- Hero Alumni -->
<section class="w-full py-space-lg">
<div class="relative bg-primary text-on-primary rounded-xl overflow-hidden shadow-xl p-space-lg md:p-space-xl">
<div class="absolute -right-24 -bottom-24 w-96 h-96 bg-primary-container/40 rounded-full blur-3xl pointer-events-none"></div>
<div class="absolute right-12 top-10 opacity-10 pointer-events-none hidden lg:block">
<svg class="w-72 h-72 text-on-primary" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
<path d="M12 2L1 21h22L12 2zm0 4.12L19.46 19H4.54L12 6.12zM11 10h2v4h-2zm0 6h2v2h-2z"></path>
</svg>
</div>
<div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-space-lg items-center">
<div class="lg:col-span-8 space-y-space-md">
<div class="inline-flex items-center gap-space-xs px-3 py-1 rounded-full bg-surface-container-highest text-primary font-label-md text-label-md uppercase tracking-wider">
<span class="material-symbols-outlined text-[16px]">school</span>
<span>{{ $h['lencana'] ?? '' }}</span>
</div>
<h1 class="font-display-hero-mobile text-display-hero-mobile md:font-display-hero md:text-display-hero leading-tight tracking-tight text-on-primary">
 {{ $h['judul'] ?? '' }}
 </h1>
<p class="font-body-lg text-body-lg text-primary-fixed max-w-2xl leading-relaxed">
 {!! str_replace('<strong>', '<strong class="text-on-primary font-semibold">', TeksFormat::inline($h['deskripsi'] ?? '')->toHtml()) !!}
 </p>
<div class="pt-space-xs flex flex-wrap items-center gap-space-sm">
<a class="px-space-lg py-3 rounded-lg bg-secondary text-on-secondary font-label-lg text-label-lg hover:bg-on-secondary-container transition-all shadow-md flex items-center gap-2" href="#form-sensus">
<span class="material-symbols-outlined text-[18px]">how_to_reg</span>
<span>{{ $h['tombol_sensus'] ?? 'Daftar Sensus Alumni' }}</span>
</a>
<a class="px-space-lg py-3 rounded-lg bg-primary-container text-on-primary font-label-lg text-label-lg hover:bg-surface-tint transition-all flex items-center gap-2" href="#program-ikam">
<span class="material-symbols-outlined text-[18px]">volunteer_activism</span>
<span>{{ $h['tombol_program'] ?? 'Program Alumni' }}</span>
</a>
</div>
</div>
<div class="lg:col-span-4 flex flex-col gap-space-sm">
@foreach ($h['statistik'] ?? [] as $s)
<div class="bg-surface-container-lowest/10 backdrop-blur-md p-space-md rounded-xl space-y-space-xs">
<div class="flex items-baseline justify-between">
<span class="font-headline-lg text-headline-lg font-bold {{ $warnaStat[$s['warna'] ?? 'primary'] ?? 'text-on-primary' }}">{{ $s['nilai'] }}</span>
<span class="font-label-sm text-label-sm text-primary-fixed">{{ $s['periode'] }}</span>
</div>
<p class="font-body-sm text-body-sm text-inverse-on-surface">{{ $s['keterangan'] }}</p>
</div>
@endforeach
</div>
</div>
</div>
</section>
<!-- Sorotan Alumni -->
<section class="w-full py-space-lg">
<div class="flex flex-col md:flex-row md:items-end justify-between mb-space-lg gap-space-sm">
<div class="space-y-space-xs">
<div class="inline-flex items-center gap-1.5 text-secondary font-label-md text-label-md uppercase tracking-wider">
<span class="material-symbols-outlined text-[16px]">stars</span>
<span>{{ $so['label'] ?? '' }}</span>
</div>
<h2 class="font-headline-lg text-headline-lg text-primary">{{ $so['judul'] ?? '' }}</h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl">
 {{ $so['deskripsi'] ?? '' }}
 </p>
</div>
<div class="text-right">
<span class="font-label-sm text-label-sm text-outline">{{ $so['direktori'] ?? '' }}</span>
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-space-md">
@foreach ($sorotan as $a)
<div class="bg-surface-container-lowest rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between overflow-hidden group">
<div>
<div class="relative w-full h-52 overflow-hidden bg-surface-container">
<x-foto class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" :src="$a->foto" :alt="$a->nama" />
<div class="absolute top-space-sm left-space-sm px-3 py-1 rounded-full bg-primary text-on-primary font-label-sm text-label-sm">
 Alumni {{ $a->angkatan }}
 </div>
</div>
<div class="p-space-md space-y-space-xs">
<div class="flex items-center gap-1.5 {{ $warnaBidang[$a->warna] ?? 'text-primary' }} font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">{{ $a->ikon }}</span>
<span>{{ $a->bidang }}</span>
</div>
<h3 class="font-headline-sm text-headline-sm text-on-surface">{{ $a->nama }}</h3>
<p class="font-label-md text-label-md text-secondary font-semibold">{{ $a->profesi }}</p>
<p class="font-body-sm text-body-sm text-on-surface-variant pt-space-xs">
 {{ $a->testimoni }}
 </p>
</div>
</div>
<div class="px-space-md pb-space-md pt-space-xs">
<div class="p-2.5 rounded-lg bg-surface-container-low text-on-surface-variant text-label-sm font-label-sm flex items-center justify-between">
<span>{{ $a->pendidikan }}</span>
<span class="material-symbols-outlined text-primary text-[18px]">verified</span>
</div>
</div>
</div>
@endforeach
</div>
</section>
<!-- Program Alumni -->
<section class="w-full py-space-lg" id="program-ikam">
<div class="bg-surface-container-low rounded-xl p-space-lg md:p-space-xl shadow-sm">
<div class="max-w-3xl space-y-space-xs mb-space-lg">
<span class="px-3 py-1 rounded-full bg-primary-fixed text-primary font-label-md text-label-md uppercase tracking-wider">
 {{ $pg['label'] ?? '' }}
 </span>
<h2 class="font-headline-lg text-headline-lg text-primary">{{ $pg['judul'] ?? '' }}</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
 {{ $pg['deskripsi'] ?? '' }}
 </p>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-space-md">
@if ($p = $pilar[0] ?? null)
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col justify-between relative overflow-hidden group">
<div class="space-y-space-md">
<div class="w-12 h-12 rounded-xl bg-secondary-fixed text-secondary flex items-center justify-center">
<span class="material-symbols-outlined text-[28px]">{{ $p['ikon'] }}</span>
</div>
<div>
<span class="font-label-sm text-label-sm uppercase text-secondary font-bold tracking-wider">Pilar 01</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface mt-1">{{ $p['judul'] }}</h3>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
 {!! str_replace('<strong>', '<strong class="text-on-surface">', TeksFormat::inline($p['deskripsi'])->toHtml()) !!}
 </p>
<div class="space-y-space-xs pt-space-xs">
<div class="flex items-center justify-between text-label-sm font-label-sm text-on-surface-variant">
<span>{{ $p['progres_label'] }}</span>
<span class="font-bold text-primary">{{ $p['progres_nilai'] }}</span>
</div>
<div class="w-full bg-surface-container rounded-full h-2 overflow-hidden" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ (int) $p['progres_persen'] }}">
<div class="bg-secondary h-full rounded-full" style="width: {{ (int) $p['progres_persen'] }}%"></div>
</div>
<span class="font-label-sm text-label-sm text-outline">{{ $p['progres_catatan'] }}</span>
</div>
</div>
<div class="pt-space-md">
<div class="p-space-sm bg-surface-container-low rounded-lg text-body-sm font-body-sm text-on-surface flex items-center gap-space-xs">
<span class="material-symbols-outlined text-secondary text-[20px]">verified</span>
<span>{{ $p['catatan'] }}</span>
</div>
</div>
</div>
@endif
@if ($p = $pilar[1] ?? null)
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col justify-between relative overflow-hidden group">
<div class="space-y-space-md">
<div class="w-12 h-12 rounded-xl bg-surface-container text-primary flex items-center justify-center">
<span class="material-symbols-outlined text-[28px]">{{ $p['ikon'] }}</span>
</div>
<div>
<span class="font-label-sm text-label-sm uppercase text-primary font-bold tracking-wider">Pilar 02</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface mt-1">{{ $p['judul'] }}</h3>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
 {{ $p['deskripsi'] }}
 </p>
<div class="grid grid-cols-2 gap-space-xs pt-space-xs">
@foreach ($p['angka'] ?? [] as $i => $n)
<div class="p-space-xs bg-surface-container-low rounded-lg">
<span class="font-headline-sm text-headline-sm {{ $i === 0 ? 'text-primary' : 'text-secondary' }} font-bold">{{ $n['nilai'] }}</span>
<p class="font-label-sm text-label-sm text-on-surface-variant">{{ $n['label'] }}</p>
</div>
@endforeach
</div>
</div>
<div class="pt-space-md">
<div class="p-space-sm bg-surface-container-low rounded-lg text-body-sm font-body-sm text-on-surface flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[20px]">{{ $p['catatan_ikon'] ?? 'record_voice_over' }}</span>
<span>{{ $p['catatan'] }}</span>
</div>
</div>
</div>
@endif
@if ($p = $pilar[2] ?? null)
<div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col justify-between relative overflow-hidden group">
<div class="space-y-space-md">
<div class="w-12 h-12 rounded-xl bg-surface-container-high text-tertiary-container flex items-center justify-center">
<span class="material-symbols-outlined text-[28px]">{{ $p['ikon'] }}</span>
</div>
<div>
<span class="font-label-sm text-label-sm uppercase text-tertiary-container font-bold tracking-wider">Pilar 03</span>
<h3 class="font-headline-sm text-headline-sm text-on-surface mt-1">{{ $p['judul'] }}</h3>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant leading-relaxed">
 {{ $p['deskripsi'] }}
 </p>
<div class="space-y-space-xs pt-space-xs">
@foreach ($p['daftar'] ?? [] as $d)
<div class="flex items-center gap-2 text-label-sm font-label-sm text-on-surface">
<span class="material-symbols-outlined text-[16px] text-primary">{{ $d['ikon'] }}</span>
<span>{{ $d['teks'] }}</span>
</div>
@endforeach
</div>
</div>
<div class="pt-space-md">
<div class="p-space-sm bg-surface-container-low rounded-lg text-body-sm font-body-sm text-on-surface flex items-center gap-space-xs">
<span class="material-symbols-outlined text-primary text-[20px]">{{ $p['catatan_ikon'] ?? 'badge' }}</span>
<span>{{ $p['catatan'] }}</span>
</div>
</div>
</div>
@endif
</div>
</div>
</section>
<!-- Sensus Alumni -->
<section class="w-full py-space-lg" id="form-sensus">
<div class="bg-surface-container-lowest rounded-xl shadow-md p-space-lg md:p-space-xl">
<div class="grid grid-cols-1 lg:grid-cols-12 gap-space-xl">
<div class="lg:col-span-5 space-y-space-md flex flex-col justify-between">
<div class="space-y-space-sm">
<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container text-primary font-label-md text-label-md">
<span class="material-symbols-outlined text-[16px]">database</span>
<span>{{ $ss['lencana'] ?? '' }}</span>
</span>
<h2 class="font-headline-lg text-headline-lg text-primary">{{ $ss['judul'] ?? '' }}</h2>
<p class="font-body-md text-body-md text-on-surface-variant">
 {{ $ss['deskripsi'] ?? '' }}
 </p>
</div>
<div class="space-y-space-sm py-space-md">
@foreach ($ss['jaminan'] ?? [] as $i => $j)
<div class="flex items-start gap-space-sm">
<div class="w-8 h-8 rounded-lg {{ $i === 0 ? 'bg-surface-container text-primary' : 'bg-secondary-fixed text-secondary' }} flex items-center justify-center mt-1 shrink-0">
<span class="material-symbols-outlined text-[18px]">{{ $j['ikon'] }}</span>
</div>
<div>
<p class="font-label-lg text-label-lg text-on-surface font-semibold">{{ $j['judul'] }}</p>
<p class="font-body-sm text-body-sm text-on-surface-variant">{{ $j['isi'] }}</p>
</div>
</div>
@endforeach
</div>
<div class="p-space-md rounded-xl bg-surface-container-low text-on-surface space-y-space-xs">
<p class="font-body-sm text-body-sm italic">
 "{{ $ss['kutipan'] ?? '' }}"
 </p>
<div class="pt-space-xs flex items-center gap-space-xs">
<div class="w-7 h-7 rounded-full bg-primary text-on-primary flex items-center justify-center font-bold text-label-sm">
 {{ $ss['kutipan_inisial'] ?? '' }}
 </div>
<div>
<p class="font-label-sm text-label-sm font-bold text-primary">{{ $ss['kutipan_nama'] ?? '' }}</p>
<p class="text-[10px] text-outline">{{ $ss['kutipan_peran'] ?? '' }}</p>
</div>
</div>
</div>
</div>
<div class="lg:col-span-7 bg-surface-container-low p-space-md md:p-space-lg rounded-xl">
<form action="{{ route('unit.alumni.simpan', $unit) }}#form-sensus" class="space-y-space-md" id="alumni-registration-form" method="post" novalidate>
@csrf
@if (session('sensus_berhasil'))
<div class="p-space-md rounded-lg bg-surface-container-highest text-primary flex items-center gap-space-sm" role="status">
<span class="material-symbols-outlined text-[24px]">task_alt</span>
<div class="text-body-sm font-body-sm">
<strong>Terima kasih atas partisipasi Anda!</strong> {{ $ss['pesan_berhasil'] ?? 'Data sensus Anda telah tercatat dan akan diverifikasi pengurus.' }}
</div>
</div>
@endif
@if ($errors->any())
<div class="p-space-md bg-error-container text-on-error-container rounded-lg font-body-sm text-body-sm" role="alert">Data belum lengkap. Periksa kembali isian yang ditandai.</div>
@endif
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<div class="space-y-1.5">
<label class="{{ $label }}" for="nama-lengkap">Nama Lengkap &amp; Gelar *</label>
<input class="{{ $isian }}" id="nama-lengkap" name="nama" placeholder="Contoh: dr. Kevin Jonathan, Sp.JP" required type="text" value="{{ old('nama') }}" autocomplete="name"/>
@error('nama')<p class="font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
<div class="space-y-1.5">
<label class="{{ $label }}" for="tahun-lulus">Tahun Kelulusan {{ strtoupper($unit->kode) }} *</label>
<select class="{{ $isian }}" id="tahun-lulus" name="angkatan" required>
<option disabled @selected(! old('angkatan')) value="">Pilih Angkatan Kelulusan</option>
@for ($tahun = (int) now()->format('Y'); $tahun >= ($unit->tahun_berdiri ?? 1958); $tahun--)
<option value="{{ $tahun }}" @selected((int) old('angkatan') === $tahun)>Angkatan {{ $tahun }}</option>
@endfor
</select>
@error('angkatan')<p class="font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<div class="space-y-1.5">
<label class="{{ $label }}" for="profesi">Profesi / Instansi Saat Ini *</label>
<input class="{{ $isian }}" id="profesi" name="kampus_pekerjaan" placeholder="Contoh: Senior Engineer - PT Google / Wirausaha" required type="text" value="{{ old('kampus_pekerjaan') }}" autocomplete="organization"/>
@error('kampus_pekerjaan')<p class="font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
<div class="space-y-1.5">
<label class="{{ $label }}" for="kota">Kota / Negara Domisili Saat Ini *</label>
<input class="{{ $isian }}" id="kota" name="kota" placeholder="Contoh: Jakarta / Singapura" required type="text" value="{{ old('kota') }}"/>
@error('kota')<p class="font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<div class="space-y-1.5">
<label class="{{ $label }}" for="email">Alamat Email Aktif *</label>
<input class="{{ $isian }}" id="email" name="email" placeholder="nama@domain.com" required type="email" value="{{ old('email') }}" autocomplete="email"/>
@error('email')<p class="font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
<div class="space-y-1.5">
<label class="{{ $label }}" for="no-wa">No. WhatsApp *</label>
<input class="{{ $isian }}" id="no-wa" inputmode="tel" name="no_hp" placeholder="08xxxxxxxxxx" required type="tel" value="{{ old('no_hp') }}" autocomplete="tel"/>
@error('no_hp')<p class="font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
</div>
<div class="p-space-md rounded-xl bg-surface-container-lowest shadow-sm space-y-space-sm">
<p class="font-label-lg text-label-lg font-semibold text-primary">{{ $ss['opsi_judul'] ?? 'Keterlibatan Program Mentor' }}</p>
<label class="flex items-start gap-space-sm cursor-pointer select-none">
<input @checked(old('bersedia_mentor', ! $errors->any())) class="w-5 h-5 rounded mt-0.5 text-primary focus:ring-primary cursor-pointer" id="mentor-optin" name="bersedia_mentor" type="checkbox" value="1"/>
<span class="font-body-sm text-body-sm text-on-surface">
 {!! str_replace('<strong>', '<strong class="font-semibold text-on-surface">', TeksFormat::inline($ss['opsi_mentor'] ?? '')->toHtml()) !!}
 </span>
</label>
<label class="flex items-start gap-space-sm cursor-pointer select-none">
<input @checked(old('langganan_buletin', ! $errors->any())) class="w-5 h-5 rounded mt-0.5 text-primary focus:ring-primary cursor-pointer" id="newsletter-optin" name="langganan_buletin" type="checkbox" value="1"/>
<span class="font-body-sm text-body-sm text-on-surface">
 {{ $ss['opsi_buletin'] ?? '' }}
 </span>
</label>
</div>
<button class="w-full h-12 rounded-lg bg-primary text-on-primary font-label-lg text-label-lg hover:bg-primary-container transition-all shadow-md flex items-center justify-center gap-space-xs" type="submit">
<span class="material-symbols-outlined text-[20px]">send</span>
<span>{{ $ss['tombol'] ?? 'Kirimkan Data Sensus' }}</span>
</button>
</form>
</div>
</div>
</div>
</section>
<!-- CTA PPDB Unit -->
<section class="w-full py-space-lg">
<div class="bg-gradient-to-r from-primary to-primary-container text-on-primary rounded-xl p-space-lg shadow-lg">
<div class="flex flex-col lg:flex-row items-center justify-between gap-space-lg">
<div class="space-y-space-xs max-w-2xl text-center lg:text-left">
<div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary text-on-secondary font-label-sm text-label-sm">
<span class="material-symbols-outlined text-[16px]">how_to_vote</span>
<span>{{ $cta['lencana'] ?? '' }}</span>
</div>
<h3 class="font-headline-md text-headline-md font-bold text-on-primary">
 {{ $cta['judul'] ?? '' }}
 </h3>
<p class="font-body-sm text-body-sm text-primary-fixed leading-relaxed">
 {{ $cta['deskripsi'] ?? '' }}
 </p>
</div>
<div class="flex flex-wrap items-center justify-center gap-space-sm min-w-max">
<a class="px-space-md py-3 rounded-lg bg-secondary text-on-secondary font-label-md text-label-md hover:bg-on-secondary-container transition-all shadow-md flex items-center gap-1.5" href="{{ route('unit.ppdb', $unit) }}">
<span class="material-symbols-outlined text-[18px]">app_registration</span>
<span>{{ $cta['tombol_daftar'] ?? 'Daftar PPDB' }}</span>
</a>
<a class="px-space-md py-3 rounded-lg bg-surface text-primary font-label-md text-label-md hover:bg-surface-container transition-all flex items-center gap-1.5" href="{{ Tautan::katalog() }}" target="_blank" rel="noopener">
<span class="material-symbols-outlined text-[18px]">download_for_offline</span>
<span>{{ $cta['tombol_brosur'] ?? 'Unduh Brosur PDF' }}</span>
</a>
<a class="px-space-md py-3 rounded-lg bg-tertiary-container text-on-tertiary-container font-label-md text-label-md hover:bg-tertiary transition-all flex items-center gap-1.5" href="{{ Tautan::whatsapp($unit->nomorWhatsapp()) }}" target="_blank" rel="noopener">
<span class="material-symbols-outlined text-[18px]">chat</span>
<span>{{ $cta['tombol_wa'] ?? 'WhatsApp Admisi' }}</span>
</a>
</div>
</div>
</div>
</section>
</div>
</div>
<x-banner-ppdb />
@endsection
