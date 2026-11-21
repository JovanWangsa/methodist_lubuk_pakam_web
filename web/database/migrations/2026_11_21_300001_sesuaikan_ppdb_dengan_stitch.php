<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Formulir PPDB disamakan dengan desain Stitch Hal. 26-28:
| - wali punya isian "Hubungan Keluarga dengan Siswa" (kakek/nenek, paman/bibi, dst.);
| - dua pernyataan di Langkah 3 dicatat waktunya sebagai bukti persetujuan.
| Dokumen tambahan (ijazah/SKL dan sertifikat prestasi) cukup memakai kolom jenis yang sudah ada.
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ppdb_orang_tua', function (Blueprint $table) {
            $table->string('hubungan_keluarga', 30)->nullable()->after('hubungan');
        });

        Schema::table('ppdb_pendaftar', function (Blueprint $table) {
            $table->timestamp('pernyataan_at')->nullable()->after('submitted_at');
        });
    }

    public function down(): void
    {
        Schema::table('ppdb_pendaftar', function (Blueprint $table) {
            $table->dropColumn('pernyataan_at');
        });

        Schema::table('ppdb_orang_tua', function (Blueprint $table) {
            $table->dropColumn('hubungan_keluarga');
        });
    }
};
