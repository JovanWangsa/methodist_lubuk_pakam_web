<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Jam masuk-pulang per kelompok kelas (Informasi).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_operasional', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->string('kode', 10); // lencana: 1-2, 3-6
            $table->string('judul', 120);
            $table->string('subjudul', 160)->nullable();
            $table->string('hari', 60); // Senin - Jumat
            $table->json('waktu'); // [{label, jam}] satu atau dua rentang jam
            $table->json('poin')->nullable(); // daftar keterangan
            $table->string('catatan', 200)->nullable();
            $table->string('warna', 20)->default('primary'); // token palet: primary, secondary, tertiary, primary-fixed, netral
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_operasional');
    }
};
