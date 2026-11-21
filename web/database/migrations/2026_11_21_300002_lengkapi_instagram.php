<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Sinkron Instagram (Sprint 4): jumlah suka dan komentar per unggahan untuk kartu Homepage,
| serta status sinkron terakhir di baris token supaya terlihat di dasbor admin.
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('instagram_posts', function (Blueprint $table) {
            $table->unsignedInteger('suka')->nullable()->after('permalink');
            $table->unsignedInteger('komentar')->nullable()->after('suka');
        });

        Schema::table('instagram_token', function (Blueprint $table) {
            $table->string('username', 100)->nullable()->after('token');
            $table->timestamp('sinkron_at')->nullable()->after('refreshed_at');
            $table->text('galat')->nullable()->after('sinkron_at');
            $table->timestamp('galat_at')->nullable()->after('galat');
        });
    }

    public function down(): void
    {
        Schema::table('instagram_token', function (Blueprint $table) {
            $table->dropColumn(['username', 'sinkron_at', 'galat', 'galat_at']);
        });

        Schema::table('instagram_posts', function (Blueprint $table) {
            $table->dropColumn(['suka', 'komentar']);
        });
    }
};
