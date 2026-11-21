<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fase/tahapan kelas tiap unit (Profil).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fase_pembelajaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->string('kode', 5); // A, B
            $table->string('nama', 120); // Fase A & B (Kelas 1 - 4 SD)
            $table->text('deskripsi');
            $table->string('warna', 20)->default('primary'); // token palet: primary, secondary, tertiary, primary-fixed, netral
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fase_pembelajaran');
    }
};
