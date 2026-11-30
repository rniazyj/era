<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sertifikat_magang', function (Blueprint $table) {
            $table->id('id_sertifikat');

            $table->unsignedBigInteger('id_lamaran')->unique();

            $table->string('nomor_sertifikat')->unique();

            $table->date('tgl_terbit');

            $table->string('file_sertifikat')->nullable();

            $table->timestamps();

            $table->foreign('id_lamaran')
                ->references('id_lamaran')
                ->on('lamaran')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sertifikat_magang');
    }
};