<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Alur kegiatan harian siswa (Informasi).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_harian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->string('jam', 30); // 07.15 – 07.45
            $table->string('judul', 120);
            $table->text('deskripsi');
            $table->string('lokasi', 100)->nullable();
            $table->string('ikon', 40)->nullable();
            $table->boolean('sorot')->default(false); // kartu berwarna (istirahat)
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_harian');
    }
};
