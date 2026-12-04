<?php

namespace App\Http\Controllers;

use App\Models\LowonganKerja;
use App\Models\ProfilPerusahaan;
use App\Models\ProgramMagang;
use App\Models\TimPerusahaan;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Halaman publik Tentang. Data dibaca dari tabel profil_perusahaan (diedit admin lewat /admin/konten),
 * ditambah daftar mentor yang diambil dari program_magang.nama_mentor dan dipadukan dengan tim_perusahaan.
 *
 *   /tentang           Galeri Magang   (dulu: Perusahaan)
 *   /tentang/tim       Tim Kepompong   (+ daftar mentor, foto bersama & anak magang per program)
 *   /tentang/kegiatan  Kegiatan        (dulu: Produk)
 */
class TentangController extends Controller
{
    // /tentang -> profil, visi & misi, nilai, sejarah, legalitas, lokasi, lowongan, program & mentor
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

        // Program magang & lowongan kerja yang dibuka (tidak membatasi tgl_tutup agar data tetap muncul)
        $program = ProgramMagang::where('status', 'dibuka')
            ->latest('id_program')
            ->get();

        $lowongan = LowonganKerja::whereIn('status', ['aktif', 'dibuka'])
            ->latest('id_lowongan')
            ->get();

        $mentor = $this->mentor();

        $stat = collect([
            ['angka' => ProgramMagang::count(),         'akhiran' => '', 'label' => 'Program magang'],
            ['angka' => $mentor->count(),              'akhiran' => '', 'label' => 'Mentor pembimbing'],
            ['angka' => $ambil('kegiatan')->count(),    'akhiran' => '', 'label' => 'Kegiatan'],
            ['angka' => $this->anggotaTim()->count(),  'akhiran' => '', 'label' => 'Anggota Tim Kepompong'],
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
            'program'    => $program,
            'lowongan'   => $lowongan,
            'mentor'     => $mentor,
        ]);
    }

    // /tentang/tim -> Tim Kepompong + mentor + foto bersama + anak magang per program
    public function tim()
    {
        $tim = $this->anggotaTim();

        return view('pages.tentang.tim', [
            'hero'             => $this->hero('tim', ['Mengenal', '*Tim Kepompong.*']),
            'tim'              => $tim,
            'divisi'           => $tim->pluck('divisi')->filter()->unique()->values(),
            'mentor'           => $this->mentor(),
            'fotoBersama'      => $this->fotoBersama(),
            'magangPerProgram' => $this->magangPerProgram(),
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

    private function anggotaTim(): Collection
    {
        $query = TimPerusahaan::aktif();

        if (Schema::hasColumn('tim_perusahaan', 'tipe')) {
            $query->where(function ($q) {
                $q->where('tipe', 'anggota')
                    ->orWhereNull('tipe')
                    ->orWhere('tipe', '');
            });
        }

        return $query->get();
    }

    private function fotoBersama(): Collection
    {
        if (! Schema::hasColumn('tim_perusahaan', 'tipe')) {
            return collect();
        }

        return TimPerusahaan::aktif()
            ->where('tipe', 'foto_bersama')
            ->get()
            ->map(function (TimPerusahaan $item) {
                $keterangan = Schema::hasColumn('tim_perusahaan', 'keterangan_foto')
                    ? ($item->keterangan_foto ?: $item->bio)
                    : $item->bio;

                return [
                    'judul'     => $item->nama ?: 'Foto Bersama Tim Kepompong',
                    'deskripsi' => $keterangan,
                    'foto'      => $item->fotoUrl(),
                ];
            })
            ->filter(fn ($item) => filled($item['foto']))
            ->values();
    }

    private function magangPerProgram(): Collection
    {
        $programs = ProgramMagang::orderBy('nama_program')
            ->orderByDesc('id_program')
            ->get();

        $hasil = collect();

        foreach ($programs as $prog) {
            $namaProgram = $prog->nama_program ?: 'Program Magang';
            $fotoProgram = method_exists($prog, 'fotoMagangUrl') ? $prog->fotoMagangUrl() : null;
            $luaran      = $prog->luaran_project ?? null;
            $pesertaRaw  = is_array($prog->peserta_magang ?? null) ? $prog->peserta_magang : [];

            $anggota = collect($pesertaRaw)
                ->map(function ($p, $idx) use ($namaProgram, $fotoProgram, $luaran) {
                    if (is_string($p)) {
                        $nama = trim($p);
                        if ($nama === '') {
                            return null;
                        }
                        $p = ['nama' => $nama];
                    }

                    if (! is_array($p)) {
                        return null;
                    }

                    $nama = trim((string) ($p['nama'] ?? $p['name'] ?? ''));
                    if ($nama === '') {
                        return null;
                    }

                    $foto = $p['foto'] ?? ($p['foto_url'] ?? ($p['avatar'] ?? $fotoProgram));
                    if (filled($foto) && ! Str::startsWith($foto, ['http://', 'https://'])) {
                        $clean = ltrim((string) $foto, '/');
                        if (Str::startsWith($clean, 'storage/')) {
                            $foto = asset($clean);
                        } else {
                            if (Str::startsWith($clean, 'public/')) {
                                $clean = Str::after($clean, 'public/');
                            }
                            $foto = asset('storage/' . $clean);
                        }
                    }

                    $bioParts = array_filter([
                        $p['bio'] ?? null,
                        filled($p['instansi'] ?? null) ? 'Asal: ' . $p['instansi'] : null,
                        filled($luaran) ? 'Luaran / Project: ' . $luaran : null,
                    ]);

                    return [
                        'nama'    => $nama,
                        'foto'    => $foto,
                        'periode' => $p['periode'] ?? ($p['batch'] ?? ($prog->nama_mentor ?: $namaProgram)),
                        'bio'     => implode("\n", $bioParts) ?: "Peserta magang program {$namaProgram}.",
                    ];
                })
                ->filter()
                ->values();

            // Jika daftar peserta JSON belum diisi tetapi foto_magang atau luaran_project sudah diisi,
            // tetap tampilkan 1 kartu dokumentasi program agar tidak kosong.
            if ($anggota->isEmpty() && (filled($fotoProgram) || filled($luaran))) {
                $anggota->push([
                    'nama'    => "Dokumentasi {$namaProgram}",
                    'foto'    => $fotoProgram,
                    'periode' => $prog->nama_mentor ?: $namaProgram,
                    'bio'     => filled($luaran)
                        ? "Luaran / Project:\n{$luaran}"
                        : "Dokumentasi anak magang program {$namaProgram}.",
                ]);
            }

            if ($anggota->isNotEmpty()) {
                $hasil->put($namaProgram, $anggota);
            }
        }

        return $hasil;
    }

    /**
     * Daftar mentor = mentor yang tertera di program magang (program_magang.nama_mentor), dikelompokkan per nama,
     * lengkap dengan program yang dibimbingnya dan profil dari tim_perusahaan.
     */
    private function mentor(): Collection
    {
        $tim = $this->anggotaTim()
            ->keyBy(fn ($t) => $this->kunci($t->nama));

        return ProgramMagang::adaMentor()
            ->orderBy('nama_program')
            ->get(['id_program', 'nama_program', 'nama_mentor'])
            ->groupBy(fn ($p) => $this->kunci($p->nama_mentor))
            ->map(function ($programs, $kunci) use ($tim) {
                $t = $tim->get($kunci);

                return [
                    'nama'    => $t?->nama ?: trim($programs->first()->nama_mentor),
                    'jabatan' => $t?->jabatan,
                    'bidang'  => $t?->divisi,
                    'bio'     => $t?->bio,
                    'foto'    => $t?->fotoUrl(),
                    'tautan'  => $t?->linkedin_url,
                    'program' => $programs->map(fn ($x) => [
                        'id'   => $x->id_program,
                        'nama' => $x->nama_program,
                    ])->values()->all(),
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