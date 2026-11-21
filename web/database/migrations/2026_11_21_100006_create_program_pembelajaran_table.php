<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Program/metode pembelajaran: sorotan di Home dan pilar kurikulum di Profil.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_pembelajaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->string('jenis', 20)->index(); // sorotan, kurikulum
            $table->string('kategori', 100); // label kecil di atas judul
            $table->string('judul', 150);
            $table->text('deskripsi');
            $table->string('ikon', 40)->nullable();
            $table->string('catatan_label', 60)->nullable(); // Hasil Belajar:, Fasilitas:
            $table->string('catatan', 160)->nullable();
            $table->string('warna', 20)->default('primary'); // token palet: primary, secondary, tertiary, primary-fixed, netral
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_pembelajaran');
    }
};
