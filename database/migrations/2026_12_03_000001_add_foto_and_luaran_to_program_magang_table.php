<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ganti 'program_magang' sesuai nama tabel program magang di database-mu
        Schema::table('program_magang', function (Blueprint $table) {
            if (! Schema::hasColumn('program_magang', 'foto_magang')) {
                $table->string('foto_magang')->nullable();
            }
            if (! Schema::hasColumn('program_magang', 'luaran_project')) {
                $table->text('luaran_project')->nullable();
            }
            if (! Schema::hasColumn('program_magang', 'peserta_magang')) {
                $table->json('peserta_magang')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('program_magang', function (Blueprint $table) {
            $kolom = array_filter([
                Schema::hasColumn('program_magang', 'foto_magang') ? 'foto_magang' : null,
                Schema::hasColumn('program_magang', 'luaran_project') ? 'luaran_project' : null,
                Schema::hasColumn('program_magang', 'peserta_magang') ? 'peserta_magang' : null,
            ]);

            if (! empty($kolom)) {
                $table->dropColumn($kolom);
            }
        });
    }
};