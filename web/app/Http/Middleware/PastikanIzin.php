<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Rute dasbor yang butuh izin tertentu, misalnya izin:ppdb.lihat atau izin:unit.kelola,unit.kelola_sendiri
 * (cukup salah satu). Dipasang setelah middleware peran yang memastikan akun aktif.
 */
class PastikanIzin
{
    public function handle(Request $request, Closure $next, string ...$izin): Response
    {
        /** @var User $user */
        $user = $request->user();

        abort_unless($user && $user->bisa(...$izin), 403, 'Peran Anda tidak memiliki akses ke halaman ini.');

        return $next($request);
    }
}
