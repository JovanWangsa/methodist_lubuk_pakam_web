<?php

namespace App\Models;

use App\Models\Concerns\MenghapusCacheKonten;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Satuan pendidikan: TK, SD, SMP, SMA. Rute publik memakai kode (tk, sd, smp, sma).
 */
class Unit extends Model
{
    use MenghapusCacheKonten;

    protected $table = 'units';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'punya_halaman_alumni' => 'boolean',
            'aktif' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'kode';
    }

    public function kepalaSekolah(): BelongsTo
    {
        return $this->belongsTo(Guru::class, 'kepala_guru_id');
    }

    public function guru(): HasMany
    {
        return $this->hasMany(Guru::class)->orderBy('urutan');
    }

    public function misi(): HasMany
    {
        return $this->hasMany(UnitMisi::class)->orderBy('urutan');
    }

    public function statistik(): HasMany
    {
        return $this->hasMany(UnitStatistik::class)->orderBy('urutan');
    }

    public function program(): HasMany
    {
        return $this->hasMany(ProgramPembelajaran::class)->orderBy('urutan');
    }

    public function fase(): HasMany
    {
        return $this->hasMany(FasePembelajaran::class)->orderBy('urutan');
    }

    public function jadwalOperasional(): HasMany
    {
        return $this->hasMany(JadwalOperasional::class)->orderBy('urutan');
    }

    public function jadwalHarian(): HasMany
    {
        return $this->hasMany(JadwalHarian::class)->orderBy('urutan');
    }

    public function fasilitas(): HasMany
    {
        return $this->hasMany(Fasilitas::class)->orderBy('urutan');
    }

    public function ekstrakurikuler(): HasMany
    {
        return $this->hasMany(Ekstrakurikuler::class)->orderBy('urutan');
    }

    public function agenda(): HasMany
    {
        return $this->hasMany(Agenda::class)->orderBy('tanggal');
    }

    public function prestasi(): HasMany
    {
        return $this->hasMany(Prestasi::class);
    }

    public function rekapPrestasi(): HasMany
    {
        return $this->hasMany(RekapPrestasi::class)->orderBy('urutan');
    }

    public function testimoni(): HasMany
    {
        return $this->hasMany(Testimoni::class)->orderBy('urutan');
    }

    public function galeri(): HasMany
    {
        return $this->hasMany(Galeri::class)->orderBy('urutan');
    }

    public function informasi(): HasMany
    {
        return $this->hasMany(InformasiUnit::class);
    }

    public function alumni(): HasMany
    {
        return $this->hasMany(Alumni::class);
    }

    public function slides(): HasMany
    {
        return $this->hasMany(Slide::class);
    }

    public function ppdbJalur(): HasMany
    {
        return $this->hasMany(PpdbJalur::class)->orderBy('urutan');
    }

    public function ppdbGelombang(): HasMany
    {
        return $this->hasMany(PpdbGelombang::class)->orderBy('urutan');
    }

    public function ppdbBiaya(): HasMany
    {
        return $this->hasMany(PpdbBiaya::class)->orderBy('urutan');
    }

    public function ppdbSyarat(): HasMany
    {
        return $this->hasMany(PpdbSyaratDokumen::class)->orderBy('urutan');
    }

    public function pendaftar(): HasMany
    {
        return $this->hasMany(PpdbPendaftar::class);
    }

    /**
     * Nomor WhatsApp unit, atau nomor admin sekolah bila unit belum punya nomor sendiri.
     */
    public function nomorWhatsapp(): ?string
    {
        return $this->whatsapp ?: Setting::ambil('no_admin_wa');
    }
}
