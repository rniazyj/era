<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Satu tabel untuk semua konten halaman "Galeri Magang".
        //
        // jenis     | judul            | isi               | foto        | tautan | tanggal | peserta_id | rating
        // galeri    | keterangan foto  | -                 | foto        | -      | -       | -          | -
        // kegiatan  | nama kegiatan    | deskripsi         | foto        | -      | tanggal | -          | -
        // mitra     | nama mitra       | -                 | logo        | situs  | -       | -          | -
        // fakta     | -                | teks fun fact     | -           | -      | -       | -          | -
        // obrolan   | -                | pertanyaan santai | -           | -      | -       | -          | -
        // review    | -                | isi review        | -           | -      | -       | alumni     | 1-5
        Schema::create('konten_tentang', function (Blueprint $t) {
            $t->id();
            $t->enum('jenis', ['galeri', 'kegiatan', 'mitra', 'fakta', 'obrolan', 'review'])->index();
            $t->string('judul')->nullable();
            $t->text('isi')->nullable();
            $t->string('foto')->nullable();            // path di disk "public"
            $t->string('tautan')->nullable();
            $t->date('tanggal')->nullable();
            $t->unsignedBigInteger('peserta_id')->nullable();   // khusus review (alumni penulisnya)
            $t->unsignedTinyInteger('rating')->nullable();      // khusus review, 1-5
            $t->unsignedInteger('urutan')->default(0);
            $t->boolean('tampil')->default(true);
            $t->timestamps();

            // Satu alumni hanya boleh punya satu review (baris non-review punya peserta_id null).
            $t->unique(['jenis', 'peserta_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('konten_tentang');
    }
};