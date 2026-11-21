<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Agenda/kalender kegiatan; unit_id kosong untuk agenda seluruh perguruan.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agenda', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->nullable()->constrained('units')->cascadeOnDelete();
            $table->date('tanggal')->index();
            $table->string('judul', 150);
            $table->string('kategori', 80)->nullable();
            $table->string('ikon', 40)->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('lokasi', 100)->nullable();
            $table->string('warna', 20)->default('primary'); // token palet: primary, secondary, tertiary, primary-fixed, netral
            $table->boolean('tampil')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agenda');
    }
};
