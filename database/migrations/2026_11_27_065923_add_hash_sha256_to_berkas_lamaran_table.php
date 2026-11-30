<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('berkas_lamaran', function (Blueprint $table) {
            $table->char('hash_sha256', 64)->nullable()->after('path_file');
        });
    }

    public function down(): void
    {
        Schema::table('berkas_lamaran', function (Blueprint $table) {
            $table->dropColumn('hash_sha256');
        });
    }
};