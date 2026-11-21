<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Informasi PPDB per unit: jalur, gelombang, biaya, dan dokumen persyaratan. Menggantikan ppdb_unit_info.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('ppdb_unit_info');

        Schema::create('ppdb_jalur', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->string('kode', 30); // reguler, mutasi, prestasi, afiliasi
            $table->string('label', 60); // Kelas 1 Baru
            $table->string('nama', 150);
            $table->text('deskripsi');
            $table->string('ikon', 40)->nullable();
            $table->json('poin')->nullable();
            $table->string('catatan_label', 60)->nullable();
            $table->string('catatan', 160)->nullable();
            $table->unsignedSmallInteger('kuota')->nullable();
            $table->string('warna', 20)->default('primary'); // token palet: primary, secondary, tertiary, primary-fixed, netral
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
            $table->unique(['unit_id', 'kode']);
        });

        Schema::create('ppdb_gelombang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->foreignId('tahun_ajaran_id')->nullable()->constrained('tahun_ajaran')->nullOnDelete();
            $table->string('nama', 120);
            $table->date('mulai');
            $table->date('selesai');
            $table->string('keterangan', 200)->nullable();
            $table->string('warna', 20)->default('primary'); // token palet: primary, secondary, tertiary, primary-fixed, netral
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('ppdb_biaya', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->foreignId('tahun_ajaran_id')->nullable()->constrained('tahun_ajaran')->nullOnDelete();
            $table->string('komponen', 150);
            $table->string('deskripsi', 255)->nullable();
            $table->unsignedInteger('nominal')->nullable(); // kosong bila belum ditetapkan sekolah
            $table->string('satuan', 60)->nullable(); // Satu kali bayar, per bulan
            $table->string('ikon', 40)->nullable();
            $table->json('rincian')->nullable(); // poin cakupan atau tahapan cicilan [{label, nilai}]
            $table->string('label_rincian', 60)->nullable(); // Skema Cicilan 3x
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('ppdb_syarat_dokumen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->string('nama', 150);
            $table->string('keterangan', 255)->nullable();
            $table->string('ikon', 40)->nullable();
            $table->boolean('wajib')->default(true);
            $table->boolean('khusus')->default(false); // disorot, mis. khusus siswa mutasi
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppdb_syarat_dokumen');
        Schema::dropIfExists('ppdb_biaya');
        Schema::dropIfExists('ppdb_gelombang');
        Schema::dropIfExists('ppdb_jalur');

        Schema::create('ppdb_unit_info', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->unique()->constrained('units')->cascadeOnDelete();
            $table->longText('syarat')->nullable();
            $table->longText('jadwal')->nullable();
            $table->longText('alur')->nullable();
            $table->timestamps();
        });
    }
};
