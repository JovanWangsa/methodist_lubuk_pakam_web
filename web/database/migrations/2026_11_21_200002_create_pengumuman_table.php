<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pengumuman di dasbor. unit_id kosong = semua unit; sasaran menentukan peran yang melihatnya.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->nullable()->constrained('units')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // pembuat
            $table->string('judul', 150);
            $table->text('isi');
            $table->string('sasaran', 20)->default('semua')->index(); // semua, siswa, guru
            $table->boolean('penting')->default(false);
            $table->timestamp('terbit_at')->nullable()->index();
            $table->timestamp('berakhir_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengumuman');
    }
};
