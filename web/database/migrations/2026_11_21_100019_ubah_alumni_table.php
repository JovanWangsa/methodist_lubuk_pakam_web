<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Alumni menampung data sensus IKAM dan tokoh sorotan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alumni', function (Blueprint $table) {
            $table->foreignId('unit_id')->nullable()->after('id')->constrained('units')->nullOnDelete();
            $table->string('bidang', 100)->nullable()->after('angkatan'); // Kesehatan & Kedokteran
            $table->string('ikon', 40)->nullable()->after('bidang');
            $table->string('profesi', 150)->nullable()->after('ikon');
            $table->string('pendidikan', 150)->nullable()->after('kampus_pekerjaan');
            $table->string('kota', 120)->nullable()->after('pendidikan');
            $table->string('email', 150)->nullable()->after('kota');
            $table->string('no_hp', 20)->nullable()->after('email');
            $table->boolean('bersedia_mentor')->default(false)->after('testimoni');
            $table->boolean('langganan_buletin')->default(false)->after('bersedia_mentor');
            $table->string('status', 20)->default('menunggu')->index()->after('langganan_buletin'); // menunggu, terverifikasi, ditolak
            $table->boolean('sorot')->default(false)->after('status'); // tampil di Sorotan Jejak Sukses
            $table->string('warna', 20)->default('primary')->after('sorot');
            $table->unsignedSmallInteger('urutan')->default(0)->after('warna');
        });
    }

    public function down(): void
    {
        Schema::table('alumni', function (Blueprint $table) {
            $table->dropConstrainedForeignId('unit_id');
            $table->dropColumn(['bidang', 'ikon', 'profesi', 'pendidikan', 'kota', 'email', 'no_hp', 'bersedia_mentor',
                'langganan_buletin', 'status', 'sorot', 'warna', 'urutan']);
        });
    }
};
