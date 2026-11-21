{{--
    Isian Langkah 1 PPDB (data calon siswa). Dipakai di halaman PPDB utama (/daftar) dan di
    halaman PPDB khusus unit. Di halaman unit, pilihan "Naik ke Kelas" dimatikan dan sudah terisi
    jenjang unit tersebut; nilainya dikirim lewat input tersembunyi dan dikunci lagi di server.

    Variabel: $units (semua unit aktif), $jalur (jalur PPDB aktif), $pendaftar (draf yang sedang diisi atau null),
    $unitTerkunci (Unit atau null).
--}}
@php
    $isian = 'w-full h-12 px-4 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary transition-all';
    $label = 'block font-label-md text-label-md text-on-surface font-semibold mb-1';
    $nilai = fn (string $kolom, $bawaan = null) => old($kolom, $pendaftar?->{$kolom} ?? $bawaan);
    $jenjangTerpilih = $unitTerkunci?->kode ?? $nilai('naik_ke_kelas');
    $tinggal = $nilai('tinggal_bersama');
@endphp
<form action="{{ route('ppdb.langkah1.simpan') }}" class="space-y-space-md" method="post" novalidate data-form-ppdb>
@csrf
@if ($unitTerkunci)
<input name="unit_terkunci" type="hidden" value="{{ $unitTerkunci->kode }}"/>
<input name="naik_ke_kelas" type="hidden" value="{{ $unitTerkunci->kode }}"/>
@endif
@if ($errors->any())
<div class="p-space-md bg-error-container text-on-error-container rounded-xl font-body-sm text-body-sm" role="alert">
<p class="font-bold">Data belum lengkap. Periksa kembali isian yang ditandai.</p>
</div>
@endif
<div>
<label class="{{ $label }}" for="email">Email Aktif *</label>
<input class="{{ $isian }}" id="email" name="email" placeholder="nama@email.com" required type="email" value="{{ $nilai('email') }}" autocomplete="email"/>
@error('email')<p class="mt-1 font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div>
<label class="{{ $label }}" for="nama_depan">Nama Depan Calon Siswa *</label>
<input class="{{ $isian }}" id="nama_depan" name="nama_depan" placeholder="Contoh: Samuel" required type="text" value="{{ $nilai('nama_depan') }}" autocomplete="given-name"/>
@error('nama_depan')<p class="mt-1 font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
<div>
<label class="{{ $label }}" for="nama_belakang">Nama Belakang</label>
<input class="{{ $isian }}" id="nama_belakang" name="nama_belakang" placeholder="Contoh: Jonathan Sinaga" type="text" value="{{ $nilai('nama_belakang') }}" autocomplete="family-name"/>
@error('nama_belakang')<p class="mt-1 font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div>
<label class="{{ $label }}" for="tempat_lahir">Tempat Lahir *</label>
<input class="{{ $isian }}" id="tempat_lahir" name="tempat_lahir" placeholder="Contoh: Lubuk Pakam" required type="text" value="{{ $nilai('tempat_lahir') }}"/>
@error('tempat_lahir')<p class="mt-1 font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
<div>
<label class="{{ $label }}" for="tanggal_lahir">Tanggal Lahir *</label>
<input class="{{ $isian }}" id="tanggal_lahir" max="{{ now()->subDay()->format('Y-m-d') }}" name="tanggal_lahir" required type="date" value="{{ old('tanggal_lahir', $pendaftar?->tanggal_lahir?->format('Y-m-d')) }}"/>
@error('tanggal_lahir')<p class="mt-1 font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
</div>
<div>
<label class="{{ $label }}" for="alamat">Alamat Tempat Tinggal *</label>
<textarea class="w-full min-h-24 px-4 py-3 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-primary transition-all" id="alamat" name="alamat" placeholder="Nama jalan, nomor rumah, kelurahan, kecamatan" required rows="3" autocomplete="street-address">{{ $nilai('alamat') }}</textarea>
@error('alamat')<p class="mt-1 font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
<div>
<label class="{{ $label }}" for="no_hp">Nomor HP / WhatsApp Aktif *</label>
<input class="{{ $isian }}" id="no_hp" inputmode="tel" name="no_hp" placeholder="08xxxxxxxxxx" required type="tel" value="{{ $nilai('no_hp') }}" autocomplete="tel"/>
@error('no_hp')<p class="mt-1 font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-space-md">
<div>
<label class="{{ $label }}" for="golongan_darah">Golongan Darah</label>
<select class="{{ $isian }}" id="golongan_darah" name="golongan_darah">
<option value="">Pilih</option>
@foreach (['A', 'B', 'AB', 'O'] as $gol)
<option value="{{ $gol }}" @selected($nilai('golongan_darah') === $gol)>{{ $gol }}</option>
@endforeach
</select>
@error('golongan_darah')<p class="mt-1 font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
<div>
<label class="{{ $label }}" for="tinggi_cm">Tinggi Badan (cm)</label>
<input class="{{ $isian }}" id="tinggi_cm" inputmode="numeric" max="220" min="50" name="tinggi_cm" placeholder="Contoh: 120" type="number" value="{{ $nilai('tinggi_cm') }}"/>
@error('tinggi_cm')<p class="mt-1 font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
<div>
<label class="{{ $label }}" for="berat_kg">Berat Badan (kg)</label>
<input class="{{ $isian }}" id="berat_kg" inputmode="numeric" max="150" min="10" name="berat_kg" placeholder="Contoh: 25" type="number" value="{{ $nilai('berat_kg') }}"/>
@error('berat_kg')<p class="mt-1 font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div>
<label class="{{ $label }}" for="tinggal_bersama">Tinggal Bersama *</label>
<select class="{{ $isian }}" id="tinggal_bersama" name="tinggal_bersama" required data-tinggal-bersama>
<option value="">Pilih</option>
<option value="orang_tua" @selected($tinggal === 'orang_tua')>Orang Tua</option>
<option value="wali" @selected($tinggal === 'wali')>Wali</option>
<option value="lainnya" @selected($tinggal === 'lainnya')>Lainnya</option>
</select>
@error('tinggal_bersama')<p class="mt-1 font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
<div @class(['hidden' => $tinggal !== 'lainnya']) data-tinggal-lainnya>
<label class="{{ $label }}" for="tinggal_bersama_ket">Keterangan Tinggal Bersama *</label>
<input class="{{ $isian }}" id="tinggal_bersama_ket" name="tinggal_bersama_ket" placeholder="Contoh: Kakek dan nenek" type="text" value="{{ $nilai('tinggal_bersama_ket') }}"/>
@error('tinggal_bersama_ket')<p class="mt-1 font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-space-md">
<div>
<label class="{{ $label }}" for="naik_ke_kelas">Naik ke Jenjang *</label>
<select class="{{ $isian }} disabled:opacity-100 disabled:cursor-not-allowed" id="naik_ke_kelas" @if ($unitTerkunci) disabled aria-describedby="jenjang-terkunci" @else name="naik_ke_kelas" required @endif data-pilih-jenjang>
<option value="">Pilih Jenjang</option>
@foreach ($units as $u)
<option value="{{ $u->kode }}" @selected($jenjangTerpilih === $u->kode)>{{ $u->nama }}</option>
@endforeach
</select>
@if ($unitTerkunci)
<p class="mt-1 font-label-sm text-label-sm text-on-surface-variant" id="jenjang-terkunci">Jenjang mengikuti halaman {{ $unitTerkunci->nama }}.</p>
@endif
@error('naik_ke_kelas')<p class="mt-1 font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
<div>
<label class="{{ $label }}" for="jalur_id">Jalur Pendaftaran yang Dituju *</label>
<select class="{{ $isian }}" id="jalur_id" name="jalur_id" required data-pilih-jalur>
<option value="">Pilih Jalur</option>
@foreach ($jalur as $j)
<option data-unit="{{ $j->unit->kode }}" value="{{ $j->id }}" @selected((string) $nilai('jalur_id') === (string) $j->id) @if ($jenjangTerpilih && $jenjangTerpilih !== $j->unit->kode) hidden disabled @endif>{{ $j->nama }}</option>
@endforeach
</select>
@error('jalur_id')<p class="mt-1 font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
</div>
<div>
<label class="{{ $label }}" for="asal_sekolah">Lulusan dari Sekolah</label>
<input class="{{ $isian }}" id="asal_sekolah" name="asal_sekolah" placeholder="Nama sekolah asal (kosongkan bila belum bersekolah)" type="text" value="{{ $nilai('asal_sekolah') }}"/>
@error('asal_sekolah')<p class="mt-1 font-label-sm text-label-sm text-error">{{ $message }}</p>@enderror
</div>
<div class="pt-space-sm">
<button class="w-full py-3.5 px-space-lg rounded-xl bg-primary text-on-primary font-label-lg text-label-lg font-bold shadow-md hover:bg-primary-container active:scale-[0.99] transition-all flex items-center justify-center gap-2" type="submit">
 Lanjut ke Langkah 2: Data Orang Tua
<span class="material-symbols-outlined text-[20px]">arrow_forward</span>
</button>
<p class="mt-space-sm text-center font-label-sm text-label-sm text-on-surface-variant">Langkah 1 dari 3. Berikutnya: data orang tua/wali, lalu unggah dokumen.</p>
</div>
</form>
