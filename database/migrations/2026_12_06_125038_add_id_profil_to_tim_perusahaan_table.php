<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('tim_perusahaan', function (Blueprint $table) {
        $table->unsignedBigInteger('id_profil')
            ->nullable()
            ->unique()
            ->after('id_tim');
    });
}

public function down(): void
{
    Schema::table('tim_perusahaan', function (Blueprint $table) {
        $table->dropUnique(['id_profil']);
        $table->dropColumn('id_profil');
    });
}
};
