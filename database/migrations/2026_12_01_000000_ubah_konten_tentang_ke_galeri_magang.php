<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Revisi halaman Tentang:
 *   Perusahaan -> Galeri Magang   (kunci halaman hero: perusahaan -> galeri)
 *   Tim        -> Tim Kepompong   (kunci tetap: tim)
 *   Produk     -> Kegiatan        (tipe & kunci hero: produk -> kegiatan)
 *
 * Tidak ada tabel baru. Mentor DIAMBIL OTOMATIS dari program_magang.nama_mentor (yang sudah tampil di
 * detail program), jadi tidak perlu input ulang. Profil tambahan mentor (foto/jabatan/bio) boleh disimpan
 * sebagai baris profil_perusahaan bertipe "mentor" tanpa perubahan struktur tabel.
 *
 * Migration ini hanya:
 *   1. memastikan kolom "tipe" berupa string (kalau dulu ENUM, tipe baru "kegiatan"/"mentor" akan ditolak),
 *   2. mengganti nama kunci data lama,
 *   3. menyembunyikan (aktif = false) baris produk lama yang kini jadi "kegiatan", supaya isi lama tentang
 *      produk perusahaan tidak tampil sebagai kegiatan magang. Datanya TIDAK dihapus; admin bisa edit atau hapus.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('profil_perusahaan')) {
            return;
        }

        // 1. Kolom tipe: ubah ENUM menjadi string agar bebas menambah jenis konten
        try {
            $jenis = strtolower((string) Schema::getColumnType('profil_perusahaan', 'tipe'));
            if (in_array($jenis, ['enum', 'set'], true)) {
                Schema::table('profil_perusahaan', function (Blueprint $t) {
                    $t->string('tipe', 30)->change();
                });
            }
        } catch (\Throwable $e) {
            // Kalau pengecekan gagal, lanjut saja; kolom string biasa memang tidak perlu diubah.
        }

        // 2a. Banner atas halaman
        DB::table('profil_perusahaan')->where('tipe', 'hero')->where('kategori', 'perusahaan')->update(['kategori' => 'galeri']);
        DB::table('profil_perusahaan')->where('tipe', 'hero')->where('kategori', 'produk')->update(['kategori' => 'kegiatan']);

        // 2b. Produk lama -> kegiatan (disembunyikan dulu)
        DB::table('profil_perusahaan')->where('tipe', 'produk')->update(['tipe' => 'kegiatan', 'aktif' => false]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('profil_perusahaan')) {
            return;
        }

        DB::table('profil_perusahaan')->where('tipe', 'hero')->where('kategori', 'galeri')->update(['kategori' => 'perusahaan']);
        DB::table('profil_perusahaan')->where('tipe', 'hero')->where('kategori', 'kegiatan')->update(['kategori' => 'produk']);
        DB::table('profil_perusahaan')->where('tipe', 'kegiatan')->update(['tipe' => 'produk']);
        DB::table('profil_perusahaan')->where('tipe', 'mentor')->delete();
    }
};