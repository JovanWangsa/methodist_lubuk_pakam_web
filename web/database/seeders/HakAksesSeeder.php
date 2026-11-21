<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

/**
 * Peran dan izin dari config/izin.php. Aman dijalankan ulang.
 */
class HakAksesSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('izin.izin') as $kode => [$nama, $grup]) {
            Permission::query()->updateOrCreate(['kode' => $kode], ['nama' => $nama, 'grup' => $grup]);
        }

        foreach (config('izin.peran') as $kode => $p) {
            $role = Role::query()->updateOrCreate(['kode' => $kode], [
                'nama' => $p['nama'], 'deskripsi' => $p['deskripsi'], 'terbatas_unit' => $p['terbatas_unit'],
            ]);
            $izin = $p['izin'] === ['*'] ? Permission::query()->pluck('id') : Permission::query()->whereIn('kode', $p['izin'])->pluck('id');
            $role->permissions()->sync($izin);
        }
    }
}
