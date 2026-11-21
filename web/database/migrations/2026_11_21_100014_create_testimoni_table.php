<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Testimoni orang tua/siswa per unit.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimoni', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->string('nama', 150);
            $table->string('peran', 150); // Orang Tua Siswa Kelas 3 SD
            $table->string('inisial', 3)->nullable(); // lingkaran inisial bila tanpa foto
            $table->text('isi');
            $table->unsignedTinyInteger('rating')->default(5);
            $table->string('foto')->nullable();
            $table->string('warna', 20)->default('primary'); // token palet: primary, secondary, tertiary, primary-fixed, netral
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('tampil')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimoni');
    }
};
