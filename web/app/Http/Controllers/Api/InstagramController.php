<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InstagramPost;
use Illuminate\Http\JsonResponse;

/** GET /api/v1/instagram: 5 unggahan terbaru hasil sinkron (gambar dari server sendiri). */
class InstagramController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $posts = InstagramPost::query()->latest('posted_at')->limit((int) config('services.instagram.jumlah', 5))->get()
            ->map(fn (InstagramPost $p) => [
                'id' => $p->ig_media_id,
                'caption' => $p->caption,
                'jenis' => $p->media_type,
                'gambar' => $p->gambar_lokal ? asset($p->gambar_lokal) : null,
                'tautan' => $p->permalink,
                'suka' => $p->suka,
                'komentar' => $p->komentar,
                'waktu' => $p->posted_at?->toIso8601String(),
            ]);

        return response()->json(['data' => $posts]);
    }
}
