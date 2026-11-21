<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Hak akses berbasis peran (RBAC): peran -> banyak izin. users.role berisi kode peran.
 * users.unit_id membatasi guru (dan admin unit) hanya pada unitnya sendiri.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 30)->unique(); // super_admin, admin_konten, admin_ppdb, guru, siswa
            $table->string('nama', 60);
            $table->string('deskripsi')->nullable();
            $table->boolean('terbatas_unit')->default(false); // data hanya unit milik pengguna
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 60)->unique(); // ppdb.verifikasi, unit.kelola, ...
            $table->string('nama', 120);
            $table->string('grup', 40)->index();
            $table->timestamps();
        });

        Schema::create('permission_role', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->primary(['role_id', 'permission_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('unit_id')->nullable()->after('role')->constrained('units')->nullOnDelete();
            $table->timestamp('terakhir_masuk_at')->nullable()->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('unit_id');
            $table->dropColumn('terakhir_masuk_at');
        });
        Schema::dropIfExists('permission_role');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');
    }
};
