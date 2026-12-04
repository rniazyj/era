<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ganti 'tim_perusahaan' sesuai nama tabel tim yang kamu pakai
        Schema::table('tim_perusahaan', function (Blueprint $table) {
            if (! Schema::hasColumn('tim_perusahaan', 'tipe')) {
                $table->string('tipe', 40)->default('anggota'); // 'anggota' | 'foto_bersama'
            }
            if (! Schema::hasColumn('tim_perusahaan', 'keterangan_foto')) {
                $table->text('keterangan_foto')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('tim_perusahaan', function (Blueprint $table) {
            $kolom = array_filter([
                Schema::hasColumn('tim_perusahaan', 'tipe') ? 'tipe' : null,
                Schema::hasColumn('tim_perusahaan', 'keterangan_foto') ? 'keterangan_foto' : null,
            ]);

            if (! empty($kolom)) {
                $table->dropColumn($kolom);
            }
        });
    }
};