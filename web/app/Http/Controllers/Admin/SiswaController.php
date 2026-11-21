<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Halaman siswa: status pendaftaran PPDB miliknya beserta pengumuman unitnya.
 */
class SiswaController extends Controller
{
    public function status(Request $request): View
    {
        $user = $request->user();

        return view('admin.siswa.status', [
            'p' => $user->pendaftaran()->with(['unit', 'jalur', 'orangTua', 'dokumen'])->first(),
            'pengumuman' => Pengumuman::query()->untuk('siswa', $user->unit_id)->limit(10)->get(),
        ]);
    }
}
