{{--
    Isian Langkah 1 PPDB (data calon siswa), markup persis desain Stitch "Hal. 26 PPDB Step 1".
    Dipakai di halaman PPDB utama (/daftar) dan di halaman PPDB khusus unit, jadi data yang diminta
    selalu sama. Di halaman unit, pilihan "Naik ke Jenjang / Kelas" dimatikan dan sudah terisi jenjang
    unit tersebut; nilainya dikirim lewat input tersembunyi dan dikunci lagi di server.

    Variabel: $units (unit aktif), $pendaftar (draf atau null), $unitTerkunci (Unit atau null),
    $k1 (blok konten ppdb.langkah1), $denganKepala (judul "Identitas Pribadi" di dalam formulir, bawaan true),
    $kelasForm (class elemen form; di halaman unit tanpa kartu karena sudah berada di dalam kartu).
--}}
@use('App\Http\Controllers\PendaftaranController')
@php
    $denganKepala ??= true;
    $kelasForm ??= 'bg-surface-container-lowest p-space-lg md:p-space-xl rounded-2xl shadow-sm flex flex-col gap-space-xl';
    $nilai = fn (string $kolom, $bawaan = null) => old($kolom, $pendaftar?->{$kolom} ?? $bawaan);
    $jenjangTerpilih = $unitTerkunci?->kode ?? $nilai('naik_ke_kelas');
    $labelJenjang = collect($k1['jenjang'] ?? [])->pluck('teks', 'jenis');
    $hp = old('no_hp', PendaftaranController::tanpaKodeNegara($pendaftar?->no_hp));
    $isian = 'w-full h-12 px-4 bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-inner';
    $isianIkon = 'w-full h-12 pl-11 pr-4 bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-inner';
    $label = 'font-label-lg text-label-lg text-on-surface';
    $galat = 'font-label-sm text-label-sm text-error';
@endphp
<form action="{{ route('ppdb.langkah1.simpan') }}" class="{{ $kelasForm }}" id="ppdb-step1-form" method="post" novalidate data-ppdb-langkah1>
@csrf
@if ($unitTerkunci)
<input name="unit_terkunci" type="hidden" value="{{ $unitTerkunci->kode }}"/>
<input name="naik_ke_kelas" type="hidden" value="{{ $unitTerkunci->kode }}"/>
@endif
@if ($denganKepala)
<!-- Section Header -->
<div class="flex flex-col gap-space-xs pb-space-sm">
<div class="flex items-center gap-space-sm text-primary">
<span class="material-symbols-outlined text-[28px]">person</span>
<h2 class="font-headline-md text-headline-md font-bold">{{ $k1['identitas_judul'] ?? 'Identitas Pribadi Calon Siswa' }}</h2>
</div>
<p class="font-body-sm text-body-sm text-on-surface-variant">
 {{ $k1['identitas_deskripsi'] ?? '' }}
 </p>
</div>
@endif
@if ($errors->any())
<div class="p-space-md bg-error-container text-on-error-container rounded-xl font-body-sm text-body-sm" role="alert">
<p class="font-bold">Data belum lengkap. Periksa kembali isian yang ditandai.</p>
</div>
@endif
<!-- Field 1: Email -->
<div class="flex flex-col gap-space-xs">
<label class="{{ $label }} flex items-center justify-between" for="email">
<span>Email Aktif Calon Siswa / Orang Tua <span class="text-error">*</span></span>
<span class="text-label-sm text-on-surface-variant font-normal">Digunakan untuk akses E-Learning &amp; verifikasi</span>
</label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3.5 top-3 text-outline text-[20px]">mail</span>
<input autocomplete="email" class="{{ $isianIkon }}" id="email" name="email" placeholder="contoh: orangtua.siswa@gmail.com" required type="email" value="{{ $nilai('email') }}"/>
</div>
@error('email')<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
<!-- Field 2 & 3: Nama Depan & Belakang -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-space-xs">
<label class="{{ $label }}" for="nama_depan">Nama Depan Siswa <span class="text-error">*</span></label>
<input autocomplete="given-name" class="{{ $isian }}" id="nama_depan" name="nama_depan" placeholder="cth: Daniel" required type="text" value="{{ $nilai('nama_depan') }}"/>
@error('nama_depan')<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
<div class="flex flex-col gap-space-xs">
<label class="{{ $label }}" for="nama_belakang">Nama Belakang Siswa <span class="text-error">*</span></label>
<input autocomplete="family-name" class="{{ $isian }}" id="nama_belakang" name="nama_belakang" placeholder="cth: Simanjuntak" required type="text" value="{{ $nilai('nama_belakang') }}"/>
@error('nama_belakang')<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
</div>
<!-- Field 4 & 5: Tempat Lahir & Tanggal Lahir -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-space-xs">
<label class="{{ $label }}" for="tempat_lahir">Tempat Lahir <span class="text-error">*</span></label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3.5 top-3 text-outline text-[20px]">location_on</span>
<input class="{{ $isianIkon }}" id="tempat_lahir" name="tempat_lahir" placeholder="cth: Lubuk Pakam / Medan" required type="text" value="{{ $nilai('tempat_lahir') }}"/>
</div>
@error('tempat_lahir')<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
<div class="flex flex-col gap-space-xs">
<label class="{{ $label }}" for="tanggal_lahir">Tanggal Lahir <span class="text-error">*</span></label>
<div class="relative">
<input class="{{ $isian }}" id="tanggal_lahir" max="{{ now()->subDay()->format('Y-m-d') }}" name="tanggal_lahir" required type="date" value="{{ old('tanggal_lahir', $pendaftar?->tanggal_lahir?->format('Y-m-d')) }}"/>
</div>
@error('tanggal_lahir')<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
</div>
<!-- Field 6: Alamat Lengkap -->
<div class="flex flex-col gap-space-xs">
<label class="{{ $label }}" for="alamat">Alamat Lengkap Domisili Siswa <span class="text-error">*</span></label>
<textarea autocomplete="street-address" class="w-full p-4 bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-inner resize-y" id="alamat" name="alamat" placeholder="Tuliskan nama jalan, nomor rumah, RT/RW, lingkungan, kelurahan, dan kecamatan..." required rows="3">{{ $nilai('alamat') }}</textarea>
@error('alamat')<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
<!-- Field 7: No HP / WA -->
<div class="flex flex-col gap-space-xs">
<label class="{{ $label }}" for="no_hp">No. HP / WhatsApp Siswa <span class="text-error">*</span></label>
<div class="relative">
<span class="absolute left-4 top-3 text-on-surface-variant font-label-md text-label-md">+62</span>
<input autocomplete="tel-national" class="w-full h-12 pl-14 pr-4 bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:bg-surface-container-lowest focus:outline-none focus:ring-2 focus:ring-primary shadow-inner" id="no_hp" inputmode="tel" name="no_hp" placeholder="812-3456-7890" required type="tel" value="{{ $hp }}"/>
</div>
@error('no_hp')<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
<!-- Physical & Medical Attributes -->
<div class="bg-surface-container-low p-space-md rounded-xl">
<h3 class="font-headline-sm text-headline-sm text-primary mb-space-sm flex items-center gap-space-xs">
<span class="material-symbols-outlined text-[20px]">monitor_heart</span>
<span>Fisik &amp; Kesehatan Siswa</span>
</h3>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-md">
<div class="flex flex-col gap-space-xs">
<label class="font-label-sm text-label-sm text-on-surface" for="golongan_darah">Golongan Darah</label>
<select class="w-full h-11 px-3 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm text-on-surface focus:ring-2 focus:ring-primary" id="golongan_darah" name="golongan_darah">
<option value="" @selected(! $nilai('golongan_darah'))>Pilih Golongan</option>
@foreach (['A', 'B', 'AB', 'O'] as $gol)
<option value="{{ $gol }}" @selected($nilai('golongan_darah') === $gol)>{{ $gol }}</option>
@endforeach
</select>
@error('golongan_darah')<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-sm text-label-sm text-on-surface" for="tinggi_cm">Tinggi Badan (cm)</label>
<input class="w-full h-11 px-3 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm text-on-surface focus:ring-2 focus:ring-primary" id="tinggi_cm" inputmode="numeric" max="230" min="50" name="tinggi_cm" placeholder="cth: 155" type="number" value="{{ $nilai('tinggi_cm') }}"/>
@error('tinggi_cm')<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
<div class="flex flex-col gap-space-xs">
<label class="font-label-sm text-label-sm text-on-surface" for="berat_kg">Berat Badan (kg)</label>
<input class="w-full h-11 px-3 bg-surface-container-lowest rounded-lg font-body-sm text-body-sm text-on-surface focus:ring-2 focus:ring-primary" id="berat_kg" inputmode="numeric" max="180" min="10" name="berat_kg" placeholder="cth: 48" type="number" value="{{ $nilai('berat_kg') }}"/>
@error('berat_kg')<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
</div>
</div>
<!-- Living Condition & School Destination -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
<div class="flex flex-col gap-space-xs">
<label class="{{ $label }}" for="tinggal_bersama">Tinggal Bersama <span class="text-error">*</span></label>
<select class="w-full h-12 px-4 bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary" id="tinggal_bersama" name="tinggal_bersama" required>
<option value="" @selected(! $nilai('tinggal_bersama'))>Pilih Status Tinggal</option>
@foreach (['orang_tua' => 'Orang Tua Kandung', 'wali' => 'Wali / Keluarga', 'lainnya' => 'Lainnya (Asrama / Mandiri)'] as $kode => $teks)
<option value="{{ $kode }}" @selected($nilai('tinggal_bersama') === $kode)>{{ $teks }}</option>
@endforeach
</select>
@error('tinggal_bersama')<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
<div class="flex flex-col gap-space-xs">
<label class="{{ $label }}" for="naik_ke_kelas">Naik ke Jenjang / Kelas <span class="text-error">*</span></label>
<select class="w-full h-12 px-4 bg-surface-container-low rounded-lg font-body-md text-body-md text-on-surface focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary font-semibold text-primary disabled:opacity-100 disabled:cursor-not-allowed" id="naik_ke_kelas" @if ($unitTerkunci) disabled aria-describedby="jenjang-terkunci" @else name="naik_ke_kelas" required @endif>
<option value="" @selected(! $jenjangTerpilih)>Pilih Jenjang Pendaftaran</option>
@foreach ($units as $u)
<option value="{{ $u->kode }}" @selected($jenjangTerpilih === $u->kode)>{{ $labelJenjang[$u->kode] ?? $u->nama }}</option>
@endforeach
</select>
@if ($unitTerkunci)
<p class="font-label-sm text-label-sm text-on-surface-variant" id="jenjang-terkunci">Jenjang mengikuti halaman {{ $unitTerkunci->nama }}.</p>
@endif
@error('naik_ke_kelas')<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
</div>
<!-- Field: Asal Sekolah -->
<div class="flex flex-col gap-space-xs">
<label class="{{ $label }}" for="asal_sekolah">Lulusan dari Sekolah Asal <span class="text-error">*</span></label>
<div class="relative">
<span class="material-symbols-outlined absolute left-3.5 top-3 text-outline text-[20px]">school</span>
<input class="{{ $isianIkon }}" id="asal_sekolah" name="asal_sekolah" placeholder="cth: SD Negeri 105283 Lubuk Pakam / TK Methodist" required type="text" value="{{ $nilai('asal_sekolah') }}"/>
</div>
<p class="font-label-sm text-label-sm text-on-surface-variant">
 {{ $k1['asal_sekolah_bantuan'] ?? '' }}
 </p>
@error('asal_sekolah')<p class="{{ $galat }}">{{ $message }}</p>@enderror
</div>
<!-- Action Buttons -->
<div class="pt-space-md flex flex-col-reverse sm:flex-row items-center justify-between gap-space-md">
<button class="w-full sm:w-auto px-space-lg py-3 rounded-lg bg-surface-container-high text-primary hover:bg-surface-container-highest font-label-lg text-label-lg transition-colors flex items-center justify-center gap-space-xs shadow-sm" type="button" data-simpan-draf>
<span class="material-symbols-outlined text-[20px]">bookmark</span>
<span>Simpan Draf</span>
</button>
<button class="w-full sm:w-auto px-space-xl py-3.5 rounded-lg bg-secondary-container text-on-secondary hover:brightness-105 font-label-lg text-label-lg font-bold shadow-md hover:shadow-lg transition-all flex items-center justify-center gap-space-sm group" type="submit">
<span>Lanjut ke Langkah 2: Data Orang Tua Siswa</span>
<span class="material-symbols-outlined text-[20px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
</button>
</div>
<p class="hidden font-label-sm text-label-sm text-tertiary text-center sm:text-left -mt-space-md" data-pesan-draf role="status">Draf formulir tersimpan di peramban ini dan akan terisi kembali saat Anda membuka halaman ini lagi.</p>
</form>
