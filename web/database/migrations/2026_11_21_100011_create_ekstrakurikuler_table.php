<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Ekstrakurikuler tiap unit dengan jadwal dan pembina.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ekstrakurikuler', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->foreignId('pembina_guru_id')->nullable()->constrained('guru')->nullOnDelete();
            $table->string('nama', 120);
            $table->string('kategori', 100);
            $table->text('deskripsi');
            $table->string('ikon', 40)->nullable();
            $table->string('peserta', 100)->nullable(); // Kelas 2 – 6
            $table->string('hari', 20)->nullable();
            $table->string('jam', 20)->nullable();
            $table->boolean('wajib')->default(false);
            $table->string('warna', 20)->default('primary'); // token palet: primary, secondary, tertiary, primary-fixed, netral
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('tampil')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ekstrakurikuler');
    }
};
