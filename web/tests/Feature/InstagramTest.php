<?php

namespace Tests\Feature;

use App\Models\InstagramPost;
use App\Models\InstagramToken;
use App\Models\Setting;
use App\Models\User;
use App\Services\Instagram;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Tests\TestCase;

class InstagramTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected function tearDown(): void
    {
        File::deleteDirectory(public_path('unggahan/instagram'));
        parent::tearDown();
    }

    public function test_sinkron_menyimpan_lima_unggahan_terbaru_dan_gambar_webp(): void
    {
        $this->tokenAktif();
        $lama = InstagramPost::query()->create([
            'ig_media_id' => 'lama', 'media_type' => 'IMAGE', 'permalink' => 'https://www.instagram.com/p/lama/', 'posted_at' => now()->subYear(),
        ]);
        $this->palsukanInstagram();

        $this->artisan('instagram:sinkron')->assertSuccessful();

        $posts = InstagramPost::query()->latest('posted_at')->get();
        $this->assertCount(5, $posts);
        $this->assertNull(InstagramPost::query()->find($lama->id), 'Unggahan lama yang tidak termasuk 5 terbaru dihapus.');
        $this->assertSame('unggahan/instagram/ig-1-1920.webp', $posts->first()->gambar_lokal);
        $this->assertFileExists(public_path('unggahan/instagram/ig-1-640.webp'));
        $this->assertSame(12, $posts->first()->suka);
        // Video memakai thumbnail.
        Http::assertSent(fn ($r) => str_contains($r->url(), 'cdn.contoh/thumb-2.jpg'));
        $this->assertNotNull(InstagramToken::aktif()->sinkron_at);

        $this->get('/beranda')->assertSee('https://www.instagram.com/p/1/', false)->assertSee('Ibadah syukur awal tahun ajaran');
        $this->getJson('/api/v1/instagram')->assertOk()->assertJsonCount(5, 'data')->assertJsonPath('data.0.tautan', 'https://www.instagram.com/p/1/');
    }

    public function test_sinkron_gagal_dicatat_tanpa_membocorkan_token(): void
    {
        $this->tokenAktif('RAHASIA123456789012345');
        Http::fake(['*' => Http::response(['error' => ['message' => 'Invalid OAuth access token for access_token=RAHASIA123456789012345']], 400)]);

        $this->artisan('instagram:sinkron')->assertFailed();

        $galat = InstagramToken::aktif()->galat;
        $this->assertStringContainsString('Invalid OAuth', $galat);
        $this->assertStringNotContainsString('RAHASIA', $galat);
    }

    public function test_sinkron_tanpa_akun_tidak_dianggap_gagal(): void
    {
        Http::fake();
        $this->artisan('instagram:sinkron')->assertSuccessful();
        Http::assertNothingSent();
    }

    public function test_perpanjangan_token_mingguan(): void
    {
        $token = $this->tokenAktif();
        $token->update(['refreshed_at' => now()->subDays(8), 'expires_at' => now()->addDays(52)]);
        Http::fake(['graph.instagram.com/refresh_access_token*' => Http::response(['access_token' => 'TOKENBARU1234567890ABCDEF', 'token_type' => 'bearer', 'expires_in' => 5183944])]);

        $this->artisan('instagram:perpanjang-token')->assertSuccessful();

        $token->refresh();
        $this->assertSame('TOKENBARU1234567890ABCDEF', $token->token);
        $this->assertTrue($token->expires_at->between(now()->addDays(59), now()->addDays(61)));
        Http::assertSent(fn ($r) => str_contains($r->url(), 'grant_type=ig_refresh_token'));
        // Token tersimpan terenkripsi, bukan teks biasa.
        $this->assertStringNotContainsString('TOKENBARU', (string) DB::table('instagram_token')->value('token'));
    }

    public function test_token_baru_belum_diperpanjang_dan_kegagalan_dikirim_ke_admin(): void
    {
        Http::fake(['*' => Http::response(['error' => ['message' => 'Session has expired']], 400)]);
        $this->tokenAktif()->update(['refreshed_at' => now()->subHours(2)]);
        $this->artisan('instagram:perpanjang-token')->expectsOutputToContain('belum berumur 24 jam')->assertSuccessful();
        Http::assertNothingSent();

        Mail::fake();
        InstagramToken::aktif()->update(['refreshed_at' => now()->subDays(8)]);
        $this->artisan('instagram:perpanjang-token')->assertFailed();
        $this->assertStringContainsString('Perpanjangan token gagal: Instagram menolak permintaan: Session has expired', InstagramToken::aktif()->galat);
    }

    public function test_admin_menyimpan_token_lalu_sinkron(): void
    {
        $admin = User::query()->where('role', User::ROLE_SUPER_ADMIN)->first();
        $this->palsukanInstagram();

        $this->actingAs($admin)->get('/admin/instagram')->assertOk()->assertSee('Sambungkan akun');
        $this->actingAs($admin)->put('/admin/instagram', ['token' => 'ada spasi di sini 12345678901'])->assertSessionHasErrors('token');
        $this->actingAs($admin)->put('/admin/instagram', ['token' => 'IGAAtokenpanjang1234567890'])
            ->assertRedirect('/admin/instagram')->assertSessionHas('status', fn ($s) => str_contains($s, '@methodistlubukpakam') && str_contains($s, '5 unggahan'));

        $this->assertSame('methodistlubukpakam', InstagramToken::aktif()->username);
        $this->assertSame('https://www.instagram.com/methodistlubukpakam/', Setting::ambil('instagram_url'));
        $this->actingAs($admin)->get('/admin/instagram')->assertSee('@methodistlubukpakam')->assertDontSee('IGAAtokenpanjang');

        $this->actingAs($admin)->delete('/admin/instagram')->assertRedirect('/admin/instagram');
        $this->assertNull(InstagramToken::aktif());
        $this->assertSame(0, InstagramPost::query()->count());
        $this->assertFileDoesNotExist(public_path('unggahan/instagram/ig-1-640.webp'));
    }

    public function test_guru_tidak_bisa_membuka_pengaturan_instagram(): void
    {
        $guru = User::query()->create(['name' => 'Guru', 'email' => 'guru@contoh.id', 'password' => 'Rahasia12345', 'role' => User::ROLE_GURU, 'unit_id' => 1, 'is_active' => true]);
        $this->actingAs($guru)->get('/admin/instagram')->assertForbidden();
    }

    public function test_layanan_menolak_tanpa_token(): void
    {
        $this->expectException(RuntimeException::class);
        app(Instagram::class)->sinkron();
    }

    private function tokenAktif(string $isi = 'IGAAtokenlama1234567890'): InstagramToken
    {
        return InstagramToken::query()->create(['token' => $isi, 'expires_at' => now()->addDays(50), 'refreshed_at' => now()->subDays(10)]);
    }

    private function palsukanInstagram(): void
    {
        $gambar = imagecreatetruecolor(1080, 1080);
        ob_start();
        imagejpeg($gambar);
        $jpeg = (string) ob_get_clean();

        $media = [];
        foreach (range(1, 6) as $i) {
            $media[] = [
                'id' => (string) $i,
                'caption' => $i === 1 ? 'Ibadah syukur awal tahun ajaran' : "Kegiatan {$i}",
                'media_type' => $i === 2 ? 'VIDEO' : 'IMAGE',
                'media_url' => "https://cdn.contoh/media-{$i}.jpg",
                'thumbnail_url' => "https://cdn.contoh/thumb-{$i}.jpg",
                'permalink' => "https://www.instagram.com/p/{$i}/",
                'timestamp' => now()->subDays($i)->toIso8601String(),
                'like_count' => 10 + $i * 2,
                'comments_count' => $i,
            ];
        }

        Http::fake([
            'graph.instagram.com/v26.0/me/media*' => Http::response(['data' => $media]),
            'graph.instagram.com/v26.0/me?*' => Http::response(['user_id' => '17841400000000000', 'username' => 'methodistlubukpakam']),
            'cdn.contoh/*' => Http::response($jpeg, 200, ['Content-Type' => 'image/jpeg']),
        ]);
    }
}
