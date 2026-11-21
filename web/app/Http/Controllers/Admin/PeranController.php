<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\View\View;

/**
 * Matriks peran x izin (hanya baca). Perubahan izin dilakukan di config/izin.php lalu HakAksesSeeder,
 * supaya hak akses tercatat di kode dan bisa ditinjau.
 */
class PeranController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.peran', [
            'peran' => Role::query()->withCount('users')->with('permissions:id')->orderBy('id')->get(),
            'izin' => Permission::query()->orderBy('id')->get()->groupBy('grup'),
        ]);
    }
}
