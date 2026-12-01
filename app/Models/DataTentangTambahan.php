<?php

namespace App\Support;

use App\Models\KontenTentang;
use App\Models\Mentor;     // ASUMSI: model mentor kamu. Hapus baris ini + bagian 'mentor' jika tidak ada.
use App\Models\Peserta;    // ASUMSI: kolom nama, peran, asal, foto, status (aktif|alumni), mulai, selesai, user_id

/**
 * Semua data tambahan halaman "Galeri Magang". Dipanggil dari controller halaman tentang:
 *
 *   return view('pages.tentang.perusahaan', array_merge($dataLama, DataTentangTambahan::ambil()));
 */
class DataTentangTambahan
{
    public static function ambil(): array
    {
        $peserta = class_exists(Peserta::class)
            ? Peserta::query()->orderByRaw("status = 'aktif' desc")->orderBy('nama')->get()
            : collect();

        $user = auth()->user();
        $alumniSaya = ($user && class_exists(Peserta::class))
            ? Peserta::where('user_id', $user->getKey())->where('status', 'alumni')->first()
            : null;

        // Satu query untuk semua jenis konten, lalu dipisah per jenis.
        $semua = KontenTentang::with('peserta')
            ->tampil()
            ->orderBy('urutan')
            ->orderByDesc('id')
            ->get()
            ->groupBy('jenis');

        $ambil = fn (string $jenis) => $semua->get($jenis, collect())->values();

        return [
            'peserta'     => $peserta,
            'jumlahAktif' => $peserta->where('status', 'aktif')->count(),

            'galeri'      => $ambil('galeri'),
            'kegiatan'    => $ambil('kegiatan'),
            'mitra'       => $ambil('mitra'),
            'funfact'     => $ambil('fakta'),
            'obrolan'     => $ambil('obrolan'),

            'reviews'     => $ambil('review')->sortByDesc('created_at')->values(),
            'alumniSaya'  => $alumniSaya,
            'reviewSaya'  => $alumniSaya
                ? KontenTentang::jenis('review')->where('peserta_id', $alumniSaya->getKey())->first()
                : null,

            'mentor'      => class_exists(Mentor::class) ? Mentor::query()->orderBy('nama')->get() : collect(),
        ];
    }
}