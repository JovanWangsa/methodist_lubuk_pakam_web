<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Prestasi siswa (rincian) dan rekap jumlah trofi per kategori (diagram lingkaran di Informasi).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->string('judul', 200);
            $table->string('peraih', 150)->nullable();
            $table->string('tingkat', 30)->nullable(); // kabupaten, provinsi, nasional, internasional
            $table->string('kategori', 100)->nullable();
            $table->string('tahun_ajaran', 9)->nullable();
            $table->date('tanggal')->nullable();
            $table->boolean('sorot')->default(false); // tampil sebagai Prestasi Teranyar
            $table->timestamps();
        });

        Schema::create('rekap_prestasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->string('kategori', 120);
            $table->unsignedSmallInteger('jumlah');
            $table->string('periode', 40)->nullable(); // 3 tahun akademik terakhir
            $table->string('warna', 20)->default('primary'); // token palet: primary, secondary, tertiary, primary-fixed, netral
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekap_prestasi');
        Schema::dropIfExists('prestasi');
    }
};
