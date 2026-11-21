<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fasilitas per unit; unit_id kosong berarti fasilitas kampus bersama (halaman Unit Pendidikan).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fasilitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->nullable()->constrained('units')->cascadeOnDelete();
            $table->string('nama', 150);
            $table->text('deskripsi');
            $table->string('ikon', 40)->nullable();
            $table->string('foto')->nullable();
            $table->string('keterangan_1', 100)->nullable(); // baris bawah kiri
            $table->string('keterangan_2', 100)->nullable(); // baris bawah kanan
            $table->string('ikon_keterangan', 40)->nullable();
            $table->string('warna', 20)->default('primary'); // token palet: primary, secondary, tertiary, primary-fixed, netral
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('tampil')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fasilitas');
    }
};
