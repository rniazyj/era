<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('program_magang', function (Blueprint $table) {
        $table->string('nama_mentor')->nullable()->after('nama_program');
    });
}

public function down(): void
{
    Schema::table('program_magang', function (Blueprint $table) {
        $table->dropColumn('nama_mentor');
    });
}
};
