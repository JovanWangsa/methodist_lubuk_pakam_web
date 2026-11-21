<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Identitas resmi unit dilengkapi; isi naratif dipindah ke tabel dan blok konten tersendiri.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->string('nama_singkat', 30)->nullable()->after('nama'); // SD Methodist
            $table->string('jenjang', 10)->nullable()->after('nama_singkat'); // PAUD/TK, SD, SMP, SMA
            $table->string('label_jenjang', 60)->nullable()->after('jenjang'); // Kelas 1 - 6
            $table->string('rentang_usia', 40)->nullable()->after('label_jenjang');
            $table->string('nilai_akreditasi', 10)->nullable()->after('akreditasi');
            $table->unsignedSmallInteger('tahun_berdiri')->nullable()->after('nilai_akreditasi');
            $table->string('telepon', 30)->nullable()->after('alamat');
            $table->string('whatsapp', 20)->nullable()->after('telepon'); // format 62xxxxxxxxxx
            $table->string('email', 120)->nullable()->after('whatsapp');
            $table->string('jam_operasional', 120)->nullable()->after('email');
            $table->unsignedTinyInteger('kuota_per_kelas')->nullable()->after('jam_operasional');
            $table->boolean('punya_halaman_alumni')->default(false)->after('kuota_per_kelas');
            $table->boolean('aktif')->default(true)->after('punya_halaman_alumni');
        });

        // Kolom lama diganti tabel tersendiri: misi -> unit_misi, kurikulum -> program_pembelajaran,
        // kepala sekolah -> guru (units.kepala_guru_id), sambutan -> konten_blok unit.{kode}.profil.
        Schema::table('units', function (Blueprint $table) {
            $table->dropColumn(['misi', 'kurikulum', 'sambutan', 'nama_kepsek', 'foto_kepsek']);
        });
    }

    public function down(): void
    {
        Schema::table('units', function (Blueprint $table) {
            $table->dropColumn(['nama_singkat', 'jenjang', 'label_jenjang', 'rentang_usia', 'nilai_akreditasi', 'tahun_berdiri',
                'telepon', 'whatsapp', 'email', 'jam_operasional', 'kuota_per_kelas', 'punya_halaman_alumni', 'aktif']);
            $table->text('misi')->nullable();
            $table->longText('kurikulum')->nullable();
            $table->text('sambutan')->nullable();
            $table->string('nama_kepsek', 150)->nullable();
            $table->string('foto_kepsek')->nullable();
        });
    }
};
