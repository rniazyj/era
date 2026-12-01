<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lamaran;
use App\Models\LowonganKerja;
use App\Models\ProgramMagang;
use App\Models\ProfilPerusahaan;

class HomeController extends Controller
{
    public function index()
    {
        $lowongan = LowonganKerja::whereIn('status', ['aktif', 'dibuka'])->latest('tgl_buka')->take(6)->get();
        $program = ProgramMagang::whereIn('status', ['aktif', 'dibuka'])->latest('tgl_buka')->take(6)->get();

        $semua = ProfilPerusahaan::aktif()->get()->groupBy('tipe');
        $ambil = fn (string $tipe) => $semua->get($tipe, collect())->values();

        $heroRow = ProfilPerusahaan::tipe('hero')->where('kategori', 'galeri')->aktif()->first();
        $profilRow = $ambil('profil')->first();

        $kegiatan = $ambil('kegiatan')->take(8);
        $mitra = $ambil('mitra')->take(12);
        $funfact = $ambil('fakta')->take(10);
        $tim = $ambil('tim')->take(12);

        $pesertaAktif = Lamaran::where('status_lamaran', 'diproses')->count();
        $pesertaMagang = Lamaran::whereNotNull('id_program')->count();
        $mentor = ProgramMagang::adaMentor()->distinct('nama_mentor')->count('nama_mentor');

        $mediaHome = $kegiatan->filter(fn ($item) => filled($item->foto))->take(8)
            ->concat($mitra->filter(fn ($item) => filled($item->foto))->take(8))
            ->concat($tim->filter(fn ($item) => filled($item->foto))->take(8));

        $hero = [
            'baris1' => $heroRow?->judul ?: 'Membangun Masa Depan Karier & Talenta',
            'baris2' => $heroRow?->label,
            'foto' => $heroRow?->fotoUrl(),
            'deskripsi' => $heroRow?->deskripsi ?: 'Akses peluang karir profesional serta program magang bersertifikat nasional untuk membentuk talenta masa depan.',
        ];

        return view('home', compact(
            'lowongan', 'program', 'hero', 'profilRow', 'kegiatan', 'mitra',
            'funfact', 'tim', 'pesertaAktif', 'pesertaMagang', 'mentor', 'mediaHome'
        ));
    }
}