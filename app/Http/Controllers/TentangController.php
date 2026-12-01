<?php

namespace App\Http\Controllers;

use App\Models\ProfilPerusahaan;
use App\Models\ProgramMagang;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * Halaman publik Tentang. Data dibaca dari tabel profil_perusahaan (diedit admin lewat /admin/konten),
 * ditambah daftar mentor yang diambil langsung dari program_magang.nama_mentor.
 *
 *   /tentang           Galeri Magang   (dulu: Perusahaan)
 *   /tentang/tim       Tim Kepompong   (+ daftar mentor)
 *   /tentang/kegiatan  Kegiatan        (dulu: Produk)
 */
class TentangController extends Controller
{
    // /tentang -> profil, visi & misi, nilai, sejarah, legalitas, lokasi
    public function perusahaan()
    {
        $semua = ProfilPerusahaan::aktif()->get()->groupBy('tipe');
        $ambil = fn (string $tipe) => $semua->get($tipe, collect());

        $profilRow = $ambil('profil')->first();
        $visiRow   = $ambil('visi')->first();
        $misiRow   = $ambil('misi')->first();

        // Sejarah urut tahun terlama -> terbaru
        $tonggak   = $ambil('tonggak')->sortBy([['label', 'asc'], ['urutan', 'asc']])->values();
        $legalitas = $ambil('legalitas')->values();
        $nilai     = $ambil('nilai')->values();

        // Kantor pusat paling depan, sisanya mengikuti urutan
        $cabang = $ambil('cabang')->sortByDesc(fn ($c) => (int) $c->is_utama)->values();

        $stat = collect([
            ['angka' => ProgramMagang::count(),      'akhiran' => '', 'label' => 'Program magang'],
            ['angka' => $this->mentor()->count(),    'akhiran' => '', 'label' => 'Mentor pembimbing'],
            ['angka' => $ambil('kegiatan')->count(), 'akhiran' => '', 'label' => 'Kegiatan'],
            ['angka' => $ambil('tim')->count(),      'akhiran' => '', 'label' => 'Anggota Tim Kepompong'],
        ])->filter(fn ($s) => $s['angka'] > 0)->values();

        return view('pages.tentang.perusahaan', [
            'hero'       => $this->hero('galeri', ['Tempat Bertumbuh', 'Bersama *Galeri Magang.*']),
            'profil'     => $profilRow?->deskripsi,
            'profilFoto' => $profilRow?->fotoUrl(),
            'visi'       => $visiRow?->deskripsi,
            'misi'       => ProfilPerusahaan::daftarMisi($misiRow?->deskripsi),
            'nilai'      => $nilai,
            'tonggak'    => $tonggak,
            'stat'       => $stat,
            'legalitas'  => $legalitas,
            'cabang'     => $cabang,
            'kota'       => $cabang->pluck('kategori')->filter()->unique()->values(),
            'kegiatan'   => $ambil('kegiatan')->values(),
            'mitra'      => $ambil('mitra')->values(),
            'funfact'    => $ambil('fakta')->values(),
        ]);
    }

    // /tentang/tim -> Tim Kepompong + mentor
    public function tim()
    {
        $tim = ProfilPerusahaan::tipe('tim')->aktif()->get();

        return view('pages.tentang.tim', [
            'hero'   => $this->hero('tim', ['Mengenal', '*Tim Kepompong.*']),
            'tim'    => $tim,
            'divisi' => $tim->pluck('kategori')->filter()->unique()->values(),
            'mentor' => $this->mentor(),
        ]);
    }

    // /tentang/kegiatan
    public function kegiatan()
    {
        $kegiatan = ProfilPerusahaan::tipe('kegiatan')->aktif()->get();

        return view('pages.tentang.kegiatan', [
            'hero'     => $this->hero('kegiatan', ['Belajar Lewat', '*Kegiatan Nyata.*']),
            'kegiatan' => $kegiatan,
            'jenis'    => $kegiatan->pluck('kategori')->filter()->unique()->values(),
        ]);
    }

    /**
     * Daftar mentor = mentor yang tertera di program magang (program_magang.nama_mentor), dikelompokkan per nama,
     * lengkap dengan program yang dibimbingnya. Kalau admin mengisi profil mentor (profil_perusahaan tipe "mentor",
     * judul = nama mentor yang sama), foto/jabatan/bio-nya ikut ditampilkan.
     */
    private function mentor(): Collection
    {
        $profil = ProfilPerusahaan::tipe('mentor')->aktif()->get()
            ->keyBy(fn ($m) => $this->kunci($m->judul));

        return ProgramMagang::adaMentor()
            ->orderBy('nama_program')
            ->get(['id_program', 'nama_program', 'nama_mentor'])
            ->groupBy(fn ($p) => $this->kunci($p->nama_mentor))
            ->map(function ($programs, $kunci) use ($profil) {
                $p = $profil->get($kunci);

                return [
                    'nama'    => $p?->judul ?: trim($programs->first()->nama_mentor),
                    'jabatan' => $p?->label,
                    'bidang'  => $p?->kategori,
                    'bio'     => $p?->deskripsi,
                    'foto'    => $p?->fotoUrl(),
                    'tautan'  => $p?->tautan,
                    'program' => $programs->map(fn ($x) => ['id' => $x->id_program, 'nama' => $x->nama_program])->values()->all(),
                ];
            })
            ->sortBy('nama', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }

    // Kunci pencocokan nama: huruf kecil, spasi ganda dirapikan ("Budi  Santoso" = "budi santoso")
    private function kunci(?string $nama): string
    {
        return Str::lower(preg_replace('/\s+/u', ' ', trim((string) $nama)));
    }

    // Judul 2 baris + foto hero tiap halaman (diedit di admin: Konten Website > Banner atas)
    private function hero(string $halaman, array $awal): array
    {
        $h = ProfilPerusahaan::tipe('hero')->where('kategori', $halaman)->first();

        return [
            'baris1' => $h?->judul ?: $awal[0],
            'baris2' => ProfilPerusahaan::tebal($h?->label ?: $awal[1]),   // *kata* -> <em>kata</em>
            'foto'   => $h?->fotoUrl(),                                     // null = pakai foto bawaan
        ];
    }
}