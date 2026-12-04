<?php

namespace App\Http\Controllers;

use App\Models\KontenWebsite;
use App\Models\Lamaran;
use App\Models\LowonganKerja;
use App\Models\ProfilPerusahaan;
use App\Models\ProgramMagang;

class HomeController extends Controller
{
    public function index()
    {
        $lowongan = LowonganKerja::whereIn('status', ['aktif', 'dibuka'])->latest('tgl_buka')->take(6)->get();
        $program = ProgramMagang::whereIn('status', ['aktif', 'dibuka'])->latest('tgl_buka')->take(6)->get();

        $semua = ProfilPerusahaan::aktif()->get()->groupBy('tipe');
        $ambil = fn (string $tipe) => $semua->get($tipe, collect())->values();

        $heroRow = ProfilPerusahaan::tipe('hero')->where('kategori', 'beranda')->aktif()->first()
            ?? ProfilPerusahaan::tipe('hero')->where('kategori', 'galeri')->aktif()->first();
        $profilRow = $ambil('profil')->first();

        $kegiatan = $ambil('kegiatan')->take(8);
        $mitra = $ambil('mitra')->take(12);
        $funfact = $ambil('fakta')->take(10);
        $tim = $ambil('tim')->take(12);
        $galeriBawah = $ambil('galeri_bawah')->filter(fn ($item) => filled($item->foto))->take(12)->values();

        $pesertaAktif = Lamaran::where('status_lamaran', 'diproses')->count();
        $pesertaMagang = Lamaran::whereNotNull('id_program')->count();
        $mentor = ProgramMagang::adaMentor()->distinct('nama_mentor')->count('nama_mentor');

        $mediaHome = $kegiatan->filter(fn ($item) => filled($item->foto))->take(8)
            ->concat($mitra->filter(fn ($item) => filled($item->foto))->take(8))
            ->concat($tim->filter(fn ($item) => filled($item->foto))->take(8));

        // Foto orang transparan di hero (maks. 5 slot utama dari tipe "hero_foto").
        $heroFoto = $ambil('hero_foto')->filter(fn ($item) => filled($item->foto));

        $kandidatOrang = $tim->concat($kegiatan)->filter(fn ($item) => filled($item->foto));
        $khususOrang = $kandidatOrang->filter(function ($item) {
            return in_array(strtolower(trim((string) $item->kategori)), ['hero-orang', 'cutout', 'orang'], true);
        });

        $heroOrang = ($heroFoto->isNotEmpty()
            ? $heroFoto
            : ($khususOrang->isNotEmpty() ? $khususOrang : $kandidatOrang)
        )->take(5)->values();

        // Fakta: kategori "benefit" jadi pill "Yang Kamu Dapat", sisanya jadi fun fact.
        $benefit = $funfact->filter(fn ($i) => strtolower(trim((string) $i->kategori)) === 'benefit')
            ->pluck('judul')->filter()->values();
        $faktaBiasa = $funfact->reject(fn ($i) => strtolower(trim((string) $i->kategori)) === 'benefit')->values();

        // Foto kepala/wajah transparan untuk section "Gabung" (kategori: kepala / wajah / head). Maks. 6.
        $kepala = $semua->flatten(1)
            ->filter(fn ($i) => filled($i->foto) && in_array(strtolower(trim((string) $i->kategori)), ['kepala', 'wajah', 'head'], true))
            ->values()->take(6);

        // Review alumni (diisi melalui Konten Website dengan jenis_konten = 'review').
        $reviewAlumni = KontenWebsite::tayang()
            ->where('jenis_konten', 'review')
            ->latest('id_konten')
            ->take(12)
            ->get()
            ->map(fn ($r) => [
                'nama'   => $r->judul ?: 'Alumni Galeri Magang',
                'peran'  => null,
                'isi'    => $r->isi_konten,
                'rating' => 5,
            ])
            ->values();

        $hero = [
            'baris1' => $heroRow?->judul ?: 'Galeri Magang',
            'baris2' => $heroRow?->label,
            'foto' => $heroRow?->fotoUrl(),
            'deskripsi' => $heroRow?->deskripsi ?: 'Akses peluang karir profesional serta program magang bersertifikat nasional untuk membentuk talenta masa depan.',
        ];

        // Section "Tentang" singkat di bawah hero (data profil "Tentang Galeri Magang").
        $paragrafProfil = collect(preg_split('/\r\n|\r|\n/', (string) $profilRow?->deskripsi))
            ->map(fn ($p) => trim($p))
            ->filter()
            ->values();

        $tentang = [
            'judul' => $profilRow?->judul ?: 'Cari magang & kerja itu melelahkan, banyak info tapi bingung mulai dari mana...',
            'label' => $profilRow?->label ?: 'Nah, di mana tempat kamu di antara semua ini?',
            'paragraf' => $paragrafProfil->isNotEmpty() ? $paragrafProfil : collect([
                'Kami paham, mencari kesempatan yang tepat itu tidak mudah. Informasinya tersebar dan prosesnya sering tidak jelas.',
                'Galeri Magang hadir mengumpulkan program magang dan lowongan kerja dalam satu tempat, dengan alur seleksi yang transparan.',
                'Saatnya membuat proses mencari karier bekerja untuk kamu, bukan melawan kamu.',
            ]),
            'foto' => $profilRow?->fotoUrl(),
        ];

        $semuaMitra = $ambil('mitra')->filter(fn ($item) => filled($item->foto))->values();
        $mitraKampusSaja = $semuaMitra->filter(
            fn ($item) => preg_match('/kampus|universitas|politeknik|institut|sekolah tinggi|stmik|perguruan/i', trim($item->kategori . ' ' . $item->judul))
        );
        $mitraKampus = ($mitraKampusSaja->isNotEmpty() ? $mitraKampusSaja : $semuaMitra)->take(24)->values();

        return view('home', compact(
            'lowongan', 'program', 'hero', 'heroOrang', 'profilRow', 'kegiatan', 'mitra',
            'funfact', 'tim', 'pesertaAktif', 'pesertaMagang', 'mentor', 'mediaHome',
            'tentang', 'mitraKampus', 'benefit', 'faktaBiasa', 'kepala', 'reviewAlumni',
            'galeriBawah'
        ));
    }
}