<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Matriks kontinum kurikulum antarjenjang (halaman Unit Pendidikan): dimensi x unit.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kurikulum_dimensi', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('kurikulum_capaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dimensi_id')->constrained('kurikulum_dimensi')->cascadeOnDelete();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->string('isi', 255);
            $table->timestamps();
            $table->unique(['dimensi_id', 'unit_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kurikulum_capaian');
        Schema::dropIfExists('kurikulum_dimensi');
    }
};
