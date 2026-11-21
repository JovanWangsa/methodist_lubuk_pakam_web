<?php

namespace App\Console\Commands;

use App\Models\InstagramToken;
use App\Models\User;
use App\Services\Instagram;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

/**
 * Dijalankan scheduler tiap minggu. Token long-lived Instagram berlaku 60 hari dan bisa
 * diperpanjang bila sudah berumur 24 jam. Bila gagal, semua Super Admin dikirimi email.
 */
class PerpanjangTokenInstagram extends Command
{
    protected $signature = 'instagram:perpanjang-token';

    protected $description = 'Memperpanjang token Instagram 60 hari lagi dan mengirim email ke admin bila gagal';

    public function handle(Instagram $instagram): int
    {
        if (! InstagramToken::aktif()) {
            $this->components->warn('Akun Instagram belum disambungkan.');

            return self::SUCCESS;
        }

        try {
            $token = $instagram->perpanjang();
        } catch (RuntimeException $e) {
            Log::error('Perpanjangan token Instagram gagal: '.$e->getMessage());
            $this->kabariAdmin($e->getMessage());
            $this->components->error($e->getMessage());

            return self::FAILURE;
        }

        $this->components->info($token
            ? 'Token diperpanjang sampai '.$token->expires_at?->locale('id')->translatedFormat('d F Y').'.'
            : 'Token belum berumur 24 jam, perpanjangan dilewati.');

        return self::SUCCESS;
    }

    private function kabariAdmin(string $pesan): void
    {
        $penerima = User::query()->where('role', User::ROLE_SUPER_ADMIN)->where('is_active', true)->pluck('email')->all();
        if (! $penerima) {
            return;
        }

        $sisa = InstagramToken::aktif()?->sisaHari();
        $isi = "Perpanjangan otomatis token Instagram website sekolah gagal.\n\n"
            ."Alasan: {$pesan}\n"
            .($sisa !== null ? "Sisa masa berlaku token: {$sisa} hari.\n" : '')
            ."\nBuat token baru di App Dashboard Meta, lalu simpan di dasbor website, menu Instagram:\n"
            .route('admin.instagram.edit')."\n";

        try {
            Mail::raw($isi, fn ($m) => $m->to($penerima)->subject('[Website Sekolah] Token Instagram perlu diperbarui'));
        } catch (\Throwable $e) {
            Log::error('Email peringatan token Instagram gagal dikirim: '.$e->getMessage());
        }
    }
}
