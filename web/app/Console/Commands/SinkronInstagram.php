<?php

namespace App\Console\Commands;

use App\Services\Instagram;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Dijalankan scheduler tiap 30 menit (routes/console.php). Bila akun belum disambungkan, perintah
 * selesai tanpa galat supaya Cron cPanel tidak terus mencatat kegagalan.
 */
class SinkronInstagram extends Command
{
    protected $signature = 'instagram:sinkron';

    protected $description = 'Mengambil 5 unggahan terbaru Instagram sekolah dan menyimpan gambarnya di server';

    public function handle(Instagram $instagram): int
    {
        try {
            $jumlah = $instagram->sinkron();
        } catch (RuntimeException $e) {
            if (str_contains($e->getMessage(), 'belum disambungkan')) {
                $this->components->warn($e->getMessage());

                return self::SUCCESS;
            }
            Log::warning('Sinkron Instagram gagal: '.$e->getMessage());
            $this->components->error($e->getMessage());

            return self::FAILURE;
        }

        $this->components->info("{$jumlah} unggahan Instagram tersimpan.");

        return self::SUCCESS;
    }
}
