<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Angka ringkas tiap unit, dikelompokkan per halaman (home, profil, informasi, ppdb).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_statistik', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->string('halaman', 20)->index(); // home, profil, informasi, ppdb
            $table->string('nilai', 40);
            $table->string('label', 100);
            $table->string('keterangan', 160)->nullable();
            $table->string('ikon', 40)->nullable();
            $table->string('warna', 20)->default('primary'); // token palet: primary, secondary, tertiary, primary-fixed, netral
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_statistik');
    }
};
