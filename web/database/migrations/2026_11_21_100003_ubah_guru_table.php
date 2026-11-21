<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Profil guru diperluas, ditautkan ke akun login, dan kepala sekolah unit dirujuk dari units.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('guru', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('unit_id')->constrained('users')->nullOnDelete(); // akun login guru
            $table->string('nuptk', 20)->nullable()->after('user_id');
            $table->string('jenis_kelamin', 1)->nullable()->after('nama'); // L, P
            $table->string('bidang', 120)->nullable()->after('jabatan'); // mapel / spesialisasi
            $table->string('label', 60)->nullable()->after('bidang'); // lencana di kartu: Kelas 1 - 3, Sains & OSN
            $table->string('pendidikan', 120)->nullable()->after('label'); // S1 PGSD Unimed
            $table->unsignedTinyInteger('pengalaman_tahun')->nullable()->after('pendidikan');
            $table->text('bio')->nullable()->after('pengalaman_tahun');
            $table->string('email', 120)->nullable()->after('bio');
            $table->string('warna', 20)->default('primary')->after('foto');
            $table->boolean('tampil')->default(true)->after('urutan');
        });

        Schema::table('units', function (Blueprint $table) {
            $table->foreignId('kepala_guru_id')->nullable()->after('visi')->constrained('guru')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->dropConstrainedForeignId('kepala_guru_id');
        });
        Schema::table('guru', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['nuptk', 'jenis_kelamin', 'bidang', 'label', 'pendidikan', 'pengalaman_tahun', 'bio', 'email', 'warna', 'tampil']);
        });
    }
};
