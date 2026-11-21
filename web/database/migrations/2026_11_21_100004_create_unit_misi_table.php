<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Butir misi tiap unit (Visi & Misi di halaman Profil).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_misi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->string('judul', 150);
            $table->text('deskripsi');
            $table->string('ikon', 40)->nullable(); // nama ikon Material Symbols
            $table->json('catatan')->nullable(); // [{ikon, teks}] baris kecil di bawah kartu
            $table->string('warna', 20)->default('primary'); // token palet: primary, secondary, tertiary, primary-fixed, netral
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_misi');
    }
};
