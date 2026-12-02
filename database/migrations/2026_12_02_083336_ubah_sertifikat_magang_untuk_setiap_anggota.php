<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sertifikat_magang', function (Blueprint $table) {
            $table->index(
                'id_lamaran',
                'sertifikat_magang_id_lamaran_index'
            );
        });

        Schema::table('sertifikat_magang', function (Blueprint $table) {
            $table->dropUnique(
                'sertifikat_magang_id_lamaran_unique'
            );

            $table->unsignedBigInteger('id_anggota')
                ->nullable()
                ->after('id_lamaran');

            $table->foreign('id_anggota')
                ->references('id_anggota')
                ->on('anggota_tim_lamaran')
                ->cascadeOnDelete();
        });

        DB::statement("
            UPDATE sertifikat_magang s
            INNER JOIN anggota_tim_lamaran a
                ON a.id_lamaran = s.id_lamaran
                AND a.is_ketua = 1
            SET s.id_anggota = a.id_anggota
        ");

        Schema::table('sertifikat_magang', function (Blueprint $table) {
            $table->unique('id_anggota');
        });
    }

    public function down(): void
    {
        Schema::table('sertifikat_magang', function (Blueprint $table) {
            $table->dropUnique(['id_anggota']);
            $table->dropForeign(['id_anggota']);
            $table->dropColumn('id_anggota');

            $table->unique('id_lamaran');
        });
    }
};
