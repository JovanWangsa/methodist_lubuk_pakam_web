<?php

namespace App\Support;

use App\Models\Guru;
use App\Models\InformasiUnit;
use App\Models\TahunAjaran;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Definisi satu sumber data dasbor (config/dasbor.php) beserta aturan aksesnya:
 * siapa yang boleh, baris mana yang terlihat, aturan validasi, dan cara menyimpan isian.
 */
class SumberData
{
    /** Nilai bawaan kolom NOT NULL bila isiannya dikosongkan. */
    private const BAWAAN = ['warna' => 'primary', 'urutan' => 0, 'rating' => 5, 'sasaran' => 'semua', 'status' => 'menunggu'];

    /** @param array<string, mixed> $def */
    private function __construct(public readonly string $kunci, public readonly array $def) {}

    public static function untuk(string $kunci): self
    {
        $def = config('dasbor')[$kunci] ?? abort(404);

        return new self($kunci, $def);
    }

    /** @return Collection<string, self> */
    public static function semua(): Collection
    {
        return collect(config('dasbor'))->map(fn ($def, $kunci) => new self($kunci, $def));
    }

    public function judul(): string
    {
        return $this->def['judul'];
    }

    public function bolehDibuka(User $user): bool
    {
        return $user->bisa(...$this->def['izin']);
    }

    public function pakaiUnit(): bool
    {
        return ($this->def['unit'] ?? false) !== false;
    }

    /** Query dasar: baris unit pengguna saja bila aksesnya terbatas unit. */
    public function query(User $user): Builder
    {
        /** @var class-string<Model> $model */
        $model = $this->def['model'];
        $query = $model::query();

        if ($this->pakaiUnit() && $user->terbatasUnit()) {
            $query->where('unit_id', $user->unit_id ?? 0);
        }

        return $query;
    }

    /**
     * Pilihan untuk isian jenis pilihan. Opsi bertipe string merujuk tabel lain.
     *
     * @return array<string|int, string>
     */
    public function opsi(string $kolom, User $user): array
    {
        $opsi = $this->def['isian'][$kolom]['opsi'] ?? [];

        return match ($opsi) {
            'guru' => Guru::query()->when($user->terbatasUnit(), fn ($q) => $q->where('unit_id', $user->unit_id))
                ->orderBy('nama')->pluck('nama', 'id')->all(),
            'tahun_ajaran' => TahunAjaran::query()->orderByDesc('mulai')->pluck('nama', 'id')->all(),
            default => $opsi,
        };
    }

    /** Unit yang boleh dipilih pengguna untuk baris baru/diubah. */
    public function unitTersedia(User $user): Collection
    {
        return Unit::query()->orderBy('urutan')
            ->when($user->terbatasUnit(), fn ($q) => $q->whereKey($user->unit_id ?? 0))
            ->get(['id', 'nama']);
    }

    /** @return array<string, array<int, mixed>> */
    public function aturan(User $user, ?Model $baris): array
    {
        $aturan = [];
        foreach ($this->def['isian'] as $kolom => $isian) {
            $wajib = ($isian['wajib'] ?? false) ? 'required' : 'nullable';
            $aturan[$kolom] = match ($isian['jenis']) {
                'teks' => [$wajib, 'string', 'max:255'],
                'email' => [$wajib, 'email', 'max:150'],
                'teksarea' => [$wajib, 'string', 'max:10000'],
                'angka' => [$wajib, 'integer', 'min:0', 'max:100000000'],
                'pilihan' => [$wajib, Rule::in(array_map('strval', array_keys($this->opsi($kolom, $user))))],
                'centang' => ['nullable', 'boolean'],
                'tanggal', 'waktu' => [$wajib, 'date'],
                'foto' => ['nullable', ...PengolahGambar::ATURAN],
                'baris' => [$wajib, 'string', 'max:5000'],
                'json' => [$wajib, 'json'],
                default => [$wajib],
            };
            $aturan[$kolom] = [...$aturan[$kolom], ...($isian['aturan'] ?? [])];
        }

        if ($this->pakaiUnit()) {
            $ids = $this->unitTersedia($user)->pluck('id')->all();
            $wajibUnit = $this->def['unit'] === 'wajib' || $user->terbatasUnit();
            $aturan['unit_id'] = [$wajibUnit ? 'required' : 'nullable', Rule::in($ids)];
        }

        return $aturan;
    }

    /**
     * Ubah isian formulir yang sudah divalidasi menjadi nilai kolom, termasuk menyimpan foto.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function nilai(Request $request, array $data, ?Model $baris): array
    {
        $hasil = [];
        foreach ($this->def['isian'] as $kolom => $isian) {
            $hasil[$kolom] = match ($isian['jenis']) {
                'centang' => $request->boolean($kolom),
                'baris' => array_values(array_filter(array_map('trim', preg_split('/\R/', (string) ($data[$kolom] ?? ''))))) ?: null,
                'json' => filled($data[$kolom] ?? null) ? json_decode($data[$kolom], true) : null,
                'foto' => $this->foto($request, $kolom, $baris),
                default => $data[$kolom] ?? null,
            };
        }

        // Kolom NOT NULL yang dikosongkan memakai nilai bawaan tabelnya.
        foreach (self::BAWAAN as $kolom => $bawaan) {
            if (array_key_exists($kolom, $hasil) && $hasil[$kolom] === null) {
                $hasil[$kolom] = $bawaan;
            }
        }

        if ($this->pakaiUnit()) {
            $hasil['unit_id'] = $data['unit_id'] ?? null;
        }
        if (! $baris && ($this->def['pembuat'] ?? null)) {
            $hasil[$this->def['pembuat']] = $request->user()->id;
        }
        if ($this->def['model'] === InformasiUnit::class && ! $baris) {
            $hasil['slug'] = Str::slug($data['judul']).'-'.Str::lower(Str::random(5));
        }

        return $hasil;
    }

    private function foto(Request $request, string $kolom, ?Model $baris): ?string
    {
        $lama = $baris?->{$kolom};
        if ($request->boolean("hapus_{$kolom}")) {
            PengolahGambar::hapus($lama);
            $lama = null;
        }
        if ($request->hasFile($kolom)) {
            PengolahGambar::hapus($lama);

            return PengolahGambar::simpan($request->file($kolom), Str::slug($this->kunci));
        }

        return $lama;
    }

    /** Teks yang ditampilkan untuk nilai kolom di tabel. */
    public function tampil(Model $baris, string $kolom): string
    {
        $jenis = $this->def['kolom'][$kolom][1] ?? 'teks';
        $nilai = $baris->{$kolom};
        $opsi = $this->def['isian'][$kolom]['opsi'] ?? null;

        return match (true) {
            $nilai === null || $nilai === '' => '–',
            $jenis === 'tanggal' => Carbon::parse($nilai)->locale('id')->translatedFormat('d M Y'),
            $jenis === 'rupiah' => 'Rp '.number_format((int) $nilai, 0, ',', '.'),
            is_array($opsi) && isset($opsi[$nilai]) => (string) $opsi[$nilai],
            is_array($nilai) => implode(', ', Arr::flatten($nilai)),
            default => (string) $nilai,
        };
    }

    /** Teks isian formulir untuk nilai yang tersimpan sebagai array. */
    public static function teksIsian(mixed $nilai, string $jenis): string
    {
        return match ($jenis) {
            'baris' => is_array($nilai) ? implode("\n", $nilai) : (string) $nilai,
            'json' => $nilai === null ? '' : json_encode($nilai, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            default => (string) $nilai,
        };
    }
}
