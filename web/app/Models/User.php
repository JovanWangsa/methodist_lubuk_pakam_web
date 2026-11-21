<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\AturUlangPassword;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'unit_id', 'is_active', 'terakhir_masuk_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_SUPER_ADMIN = 'super_admin';

    public const ROLE_ADMIN_KONTEN = 'admin_konten';

    public const ROLE_ADMIN_PPDB = 'admin_ppdb';

    public const ROLE_GURU = 'guru';

    public const ROLE_SISWA = 'siswa';

    /** @var list<string>|null Kode izin peran, dimuat sekali per objek. */
    private ?array $daftarIzin = null;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'terakhir_masuk_at' => 'datetime',
        ];
    }

    /** Nama peran untuk ditampilkan. */
    public const NAMA_PERAN = [
        self::ROLE_SUPER_ADMIN => 'Super Admin',
        self::ROLE_ADMIN_KONTEN => 'Admin Konten',
        self::ROLE_ADMIN_PPDB => 'Admin PPDB',
        self::ROLE_GURU => 'Guru',
        self::ROLE_SISWA => 'Siswa',
    ];

    public function namaPeran(): string
    {
        return self::NAMA_PERAN[$this->role] ?? $this->role;
    }

    /**
     * Kirim email atur ulang password dalam Bahasa Indonesia.
     */
    public function sendPasswordResetNotification(#[\SensitiveParameter] $token): void
    {
        $this->notify(new AturUlangPassword($token));
    }

    public function punyaPeran(string ...$peran): bool
    {
        return in_array($this->role, $peran, true);
    }

    public function peran(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role', 'kode');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    /** Profil guru yang ditautkan ke akun ini. */
    public function guru(): HasOne
    {
        return $this->hasOne(Guru::class);
    }

    /** Data pendaftaran PPDB milik akun siswa. */
    public function pendaftaran(): HasOne
    {
        return $this->hasOne(PpdbPendaftar::class)->latestOfMany();
    }

    /**
     * Apakah peran pengguna memiliki izin tertentu (lihat config/izin.php).
     * Super Admin selalu boleh. Bisa juga dipakai lewat Gate: @can('ppdb.verifikasi').
     */
    public function bisa(string ...$izin): bool
    {
        if ($this->role === self::ROLE_SUPER_ADMIN) {
            return true;
        }

        $this->daftarIzin ??= Permission::query()
            ->whereHas('roles', fn ($q) => $q->where('kode', $this->role))
            ->pluck('kode')->all();

        return array_intersect($izin, $this->daftarIzin) !== [];
    }

    /**
     * Pengguna yang datanya dibatasi pada unitnya sendiri (guru, siswa).
     */
    public function terbatasUnit(): bool
    {
        return in_array($this->role, [self::ROLE_GURU, self::ROLE_SISWA], true);
    }

    /** Pengguna boleh mengelola data unit ini? */
    public function bolehKelolaUnit(?int $unitId): bool
    {
        if ($this->bisa('unit.kelola')) {
            return true;
        }

        return $unitId !== null && $this->bisa('unit.kelola_sendiri') && $this->unit_id === $unitId;
    }
}
