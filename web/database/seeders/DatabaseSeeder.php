<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Support\KontenPublik;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class DatabaseSeeder extends Seeder
{
    /**
     * Data awal website. Semua teks berasal dari desain Stitch dan menunggu validasi
     * pihak sekolah; ubah file di database/data/ lalu jalankan `php artisan db:seed`.
     */
    public function run(): void
    {
        $this->call([
            HakAksesSeeder::class,
            AdminSeeder::class,
            SettingSeeder::class,
            UnitSeeder::class,
            SlideSeeder::class,
            KontenBlokSeeder::class,
        ]);

        // Cache lama (CACHE_STORE=file tidak ikut terhapus oleh migrate:fresh) dikosongkan
        // agar halaman langsung memakai data hasil seed.
        Cache::forget(Setting::CACHE_KEY);
        KontenPublik::lupakan();
    }
}
