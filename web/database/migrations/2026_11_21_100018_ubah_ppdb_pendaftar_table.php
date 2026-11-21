<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pendaftar ditautkan ke tahun ajaran, gelombang, jalur, dan akun siswa.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ppdb_pendaftar', function (Blueprint $table) {
            $table->foreignId('tahun_ajaran_id')->nullable()->after('unit_id')->constrained('tahun_ajaran')->nullOnDelete();
            $table->foreignId('gelombang_id')->nullable()->after('tahun_ajaran_id')->constrained('ppdb_gelombang')->nullOnDelete();
            $table->foreignId('jalur_id')->nullable()->after('gelombang_id')->constrained('ppdb_jalur')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->after('jalur_id')->constrained('users')->nullOnDelete(); // akun siswa setelah diterima
            $table->string('sumber', 10)->default('utama')->after('asal_sekolah'); // utama, unit
            $table->unsignedTinyInteger('langkah')->default(1)->after('status'); // langkah terakhir yang selesai
            $table->text('catatan_admin')->nullable()->after('submitted_at');
            $table->timestamp('diverifikasi_at')->nullable()->after('catatan_admin');
        });
    }

    public function down(): void
    {
        Schema::table('ppdb_pendaftar', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tahun_ajaran_id');
            $table->dropConstrainedForeignId('gelombang_id');
            $table->dropConstrainedForeignId('jalur_id');
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['sumber', 'langkah', 'catatan_admin', 'diverifikasi_at']);
        });
    }
};
