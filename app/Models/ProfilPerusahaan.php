<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Satu model untuk seluruh konten halaman Tentang. Jenisnya dibedakan oleh kolom "tipe".
 *
 *   Halaman "Galeri Magang"  (/tentang)          : hero, profil, visi, misi, nilai, tonggak, legalitas, cabang
 *   Halaman "Tim Kepompong"  (/tentang/tim)      : hero, tim, mentor (profil tambahan)
 *   Halaman "Kegiatan"       (/tentang/kegiatan) : hero, kegiatan
 *
 * Kolom umum dipakai berbeda per tipe. Supaya tampilan bisa memakai nama yang akrab
 * (mis. $cabang->kota, $tim->jabatan, $kegiatan->waktu), tersedia accessor alias di bawah.
 */
class ProfilPerusahaan extends Model
{
    protected $table = 'profil_perusahaan';
    protected $primaryKey = 'id_profil';

    protected $fillable = [
        'tipe', 'judul', 'label', 'kategori', 'deskripsi', 'alamat', 'telepon',
        'nomor', 'tautan', 'foto', 'is_utama', 'urutan', 'aktif',
    ];

    protected $casts = ['is_utama' => 'boolean', 'aktif' => 'boolean', 'urutan' => 'integer'];

    /*
    |--------------------------------------------------------------------------
    | HALAMAN: halaman situs yang diedit lewat admin, beserta bagian-bagiannya
    | (urutan = urutan tampil di halaman). Dipakai menu admin supaya jelas
    | "bagian ini ada di halaman mana".
    |--------------------------------------------------------------------------
    */
    public const HALAMAN = [
        'galeri' => [
            'nama'    => 'Halaman Galeri Magang',
            'route'   => 'tentang',
            'ringkas' => 'Profil Galeri Magang, visi & misi, nilai, sejarah, kegiatan, fun fact, mitra, dan lokasi.',
            'bagian'  => ['hero', 'profil', 'visi', 'misi', 'nilai', 'tonggak', 'kegiatan', 'fakta', 'mitra', 'legalitas', 'cabang'],
        ],
        'tim' => [
            'nama'    => 'Halaman Tim Kepompong',
            'route'   => 'tentang.tim',
            'ringkas' => 'Anggota Tim Kepompong dan mentor pembimbing program magang.',
            'bagian'  => ['hero', 'tim', 'mentor'],
        ],
        'kegiatan' => [
            'nama'    => 'Halaman Kegiatan',
            'route'   => 'tentang.kegiatan',
            'ringkas' => 'Kegiatan yang berlangsung selama program magang.',
            'bagian'  => ['hero', 'kegiatan'],
        ],
        'beranda' => [
            'nama'    => 'Halaman Beranda',
            'route'   => 'home',
            'ringkas' => 'Hero, pilihan magang dan lowongan, serta ajakan bergabung di halaman utama.',
            'bagian'  => ['hero', 'home_magang', 'home_kerja', 'home_cta'],
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | Konfigurasi tipe konten. Dipakai form admin untuk membuat input & validasi otomatis.
    |--------------------------------------------------------------------------
    | halaman : halaman situs tempat bagian ini tampil (hero = null, tergantung barisnya)
    | anchor  : id bagian di halaman situs (untuk tombol "Lihat di situs")
    | mode    : tunggal = hanya satu baris, langsung dibuka form edit
    |           tetap   = jumlah baris tetap (hero), hanya bisa diedit
    |           daftar  = banyak baris, bisa tambah / ubah / hapus (ada urutan & status tayang)
    | utama / sub / badge : kolom yang ditampilkan di tabel daftar admin
    | field   : kolom yang bisa diisi admin. tipe: teks | area | angka | url | foto | centang
    |           foto + 'gaya' => 'logo' = tampil persegi (untuk logo)
    */
    public const TIPE = [
        'hero' => [
            'nama' => 'Banner atas', 'halaman' => null, 'anchor' => null, 'mode' => 'tetap',
            'bantuan' => 'Judul besar dan foto latar di bagian paling atas halaman.',
            'utama' => 'judul', 'sub' => 'label',
            'field' => [
                'judul' => ['label' => 'Judul baris 1', 'tipe' => 'teks', 'aturan' => 'required|string|max:80'],
                'label' => ['label' => 'Judul baris 2', 'tipe' => 'teks', 'aturan' => 'required|string|max:80',
                            'bantuan' => 'Bungkus kata dengan tanda *bintang* supaya tampil oranye & tebal. Contoh: Bersama *Galeri Magang*'],
                'foto'  => ['label' => 'Foto latar banner', 'tipe' => 'foto',
                            'bantuan' => 'Foto lebar, disarankan 1920 × 1200 px. Kosongkan untuk memakai foto bawaan.'],
            ],
        ],

        'profil' => [
            'nama' => 'Profil Galeri Magang', 'halaman' => 'galeri', 'anchor' => 'profil', 'mode' => 'tunggal',
            'bantuan' => 'Teks pengenalan dan foto di bagian "Mengenal lebih dekat".',
            'utama' => 'deskripsi',
            'field' => [
                'deskripsi' => ['label' => 'Teks profil Galeri Magang', 'tipe' => 'area', 'aturan' => 'required|string|max:3000',
                                'bantuan' => 'Boleh beberapa paragraf (tekan Enter).'],
                'foto'      => ['label' => 'Foto profil', 'tipe' => 'foto',
                                'bantuan' => 'Foto lebar di bawah teks profil. Kosongkan kalau tidak ingin menampilkan foto.'],
            ],
        ],

        'visi' => [
            'nama' => 'Visi', 'halaman' => 'galeri', 'anchor' => 'fondasi', 'mode' => 'tunggal',
            'bantuan' => 'Kalimat visi di kartu oranye.',
            'utama' => 'deskripsi',
            'field' => [
                'deskripsi' => ['label' => 'Visi Galeri Magang', 'tipe' => 'area', 'aturan' => 'required|string|max:600'],
            ],
        ],

        'misi' => [
            'nama' => 'Misi', 'halaman' => 'galeri', 'anchor' => 'fondasi', 'mode' => 'tunggal',
            'bantuan' => 'Daftar misi bernomor.',
            'utama' => 'deskripsi',
            'field' => [
                'deskripsi' => ['label' => 'Misi Galeri Magang', 'tipe' => 'area', 'aturan' => 'required|string|max:3000',
                                'bantuan' => 'Tulis satu misi per baris.'],
            ],
        ],

        'nilai' => [
            'nama' => 'Nilai inti', 'halaman' => 'galeri', 'anchor' => 'nilai', 'mode' => 'daftar',
            'bantuan' => 'Kartu "Cara kami bekerja".',
            'utama' => 'judul', 'sub' => 'deskripsi',
            'field' => [
                'judul'     => ['label' => 'Judul nilai', 'tipe' => 'teks', 'aturan' => 'required|string|max:80'],
                'deskripsi' => ['label' => 'Penjelasan', 'tipe' => 'area', 'aturan' => 'required|string|max:400'],
            ],
        ],

        // Sejarah: tanpa foto
        'tonggak' => [
            'nama' => 'Sejarah', 'halaman' => 'galeri', 'anchor' => 'sejarah', 'mode' => 'daftar',
            'bantuan' => 'Tonggak sejarah di garis waktu. Diurutkan otomatis dari tahun terlama.',
            'utama' => 'judul', 'sub' => 'label',
            'field' => [
                'label'     => ['label' => 'Tahun', 'tipe' => 'angka', 'aturan' => 'required|digits:4'],
                'judul'     => ['label' => 'Judul tonggak', 'tipe' => 'teks', 'aturan' => 'required|string|max:120'],
                'deskripsi' => ['label' => 'Penjelasan', 'tipe' => 'area', 'aturan' => 'nullable|string|max:600'],
            ],
        ],

        // Legalitas: ada logo instansi
        'legalitas' => [
            'nama' => 'Legalitas', 'halaman' => 'galeri', 'anchor' => 'legalitas', 'mode' => 'daftar',
            'bantuan' => 'Izin, kemitraan, dan keanggotaan resmi, lengkap dengan logo instansinya.',
            'utama' => 'judul', 'sub' => 'nomor', 'badge' => 'label',
            'field' => [
                'judul'     => ['label' => 'Nama lembaga', 'tipe' => 'teks', 'aturan' => 'required|string|max:160'],
                'label'     => ['label' => 'Singkatan', 'tipe' => 'teks', 'aturan' => 'required|string|max:20'],
                'nomor'     => ['label' => 'Nomor izin', 'tipe' => 'teks', 'aturan' => 'required|string|max:160'],
                'deskripsi' => ['label' => 'Keterangan', 'tipe' => 'area', 'aturan' => 'nullable|string|max:500'],
                'foto'      => ['label' => 'Logo instansi', 'tipe' => 'foto', 'gaya' => 'logo',
                                'bantuan' => 'Disarankan PNG/WebP berlatar transparan, persegi (mis. 400 × 400 px). Kosong = tampil singkatan.'],
            ],
        ],

        'cabang' => [
            'nama' => 'Lokasi / kantor', 'halaman' => 'galeri', 'anchor' => 'cabang', 'mode' => 'daftar',
            'bantuan' => 'Kantor pusat dan lokasi lain. Hanya satu kantor yang bisa menjadi kantor pusat.',
            'utama' => 'judul', 'sub' => 'alamat', 'badge' => 'kategori',
            'field' => [
                'judul'    => ['label' => 'Nama kantor', 'tipe' => 'teks', 'aturan' => 'required|string|max:160'],
                'kategori' => ['label' => 'Kota', 'tipe' => 'teks', 'aturan' => 'required|string|max:80'],
                'alamat'   => ['label' => 'Alamat lengkap', 'tipe' => 'area', 'aturan' => 'required|string|max:500'],
                'telepon'  => ['label' => 'Telepon', 'tipe' => 'teks', 'aturan' => 'nullable|string|max:60'],
                'tautan'   => ['label' => 'Tautan Google Maps', 'tipe' => 'url', 'aturan' => 'nullable|url|max:500',
                               'bantuan' => 'Opsional. Kalau kosong, tautan dibuat otomatis dari nama kantor dan alamat.'],
                'is_utama' => ['label' => 'Jadikan kantor pusat', 'tipe' => 'centang'],
                'foto'     => ['label' => 'Foto kantor', 'tipe' => 'foto', 'bantuan' => 'Kosongkan untuk memakai foto bawaan.'],
            ],
        ],

        'tim' => [
            'nama' => 'Anggota Tim Kepompong', 'halaman' => 'tim', 'anchor' => 'tim', 'mode' => 'daftar',
            'bantuan' => 'Anggota Tim Kepompong yang tampil di halaman Tim. Filter divisi dibuat otomatis dari isian "Divisi".',
            'utama' => 'judul', 'sub' => 'label', 'badge' => 'kategori',
            'field' => [
                'judul'     => ['label' => 'Nama lengkap', 'tipe' => 'teks', 'aturan' => 'required|string|max:120'],
                'label'     => ['label' => 'Jabatan', 'tipe' => 'teks', 'aturan' => 'required|string|max:120'],
                'kategori'  => ['label' => 'Divisi', 'tipe' => 'teks', 'aturan' => 'required|string|max:80'],
                'deskripsi' => ['label' => 'Bio singkat', 'tipe' => 'area', 'aturan' => 'nullable|string|max:600'],
                'tautan'    => ['label' => 'Tautan LinkedIn', 'tipe' => 'url', 'aturan' => 'nullable|url|max:500'],
                'foto'      => ['label' => 'Foto', 'tipe' => 'foto',
                                'bantuan' => 'Disarankan rasio 4:5. Kosongkan untuk menampilkan inisial nama.'],
            ],
        ],

        // Mentor: daftar mentor OTOMATIS diambil dari program magang (kolom mentor/pembimbing).
        // Bagian ini hanya untuk MELENGKAPI profil mentor yang sudah ada di program.
        'mentor' => [
            'nama' => 'Profil mentor', 'halaman' => 'tim', 'anchor' => 'mentor', 'mode' => 'daftar',
            'bantuan' => 'Mentor otomatis tampil dari data program magang. Isi bagian ini hanya untuk melengkapi foto, jabatan, dan bio mentor.',
            'utama' => 'judul', 'sub' => 'label', 'badge' => 'kategori',
            'field' => [
                'judul'     => ['label' => 'Nama mentor', 'tipe' => 'teks', 'aturan' => 'required|string|max:120',
                                'bantuan' => 'Harus sama dengan nama mentor yang ditulis di program magang (huruf besar/kecil tidak berpengaruh).'],
                'label'     => ['label' => 'Jabatan', 'tipe' => 'teks', 'aturan' => 'nullable|string|max:120'],
                'kategori'  => ['label' => 'Bidang keahlian', 'tipe' => 'teks', 'aturan' => 'nullable|string|max:80'],
                'deskripsi' => ['label' => 'Bio singkat', 'tipe' => 'area', 'aturan' => 'nullable|string|max:600'],
                'tautan'    => ['label' => 'Tautan LinkedIn', 'tipe' => 'url', 'aturan' => 'nullable|url|max:500'],
                'foto'      => ['label' => 'Foto', 'tipe' => 'foto',
                                'bantuan' => 'Disarankan rasio 4:5. Kosongkan untuk menampilkan inisial nama.'],
            ],
        ],

        // Kegiatan (dulu: produk)
        'kegiatan' => [
            'nama' => 'Kegiatan', 'halaman' => 'galeri', 'anchor' => 'kegiatan', 'mode' => 'daftar',
            'bantuan' => 'Kegiatan selama program magang. Filter jenis kegiatan dibuat otomatis dari isian "Jenis kegiatan".',
            'utama' => 'judul', 'sub' => 'label', 'badge' => 'kategori',
            'field' => [
                'judul'     => ['label' => 'Nama kegiatan', 'tipe' => 'teks', 'aturan' => 'required|string|max:160'],
                'kategori'  => ['label' => 'Jenis kegiatan', 'tipe' => 'teks', 'aturan' => 'required|string|max:80',
                                'bantuan' => 'Contoh: Workshop, Kunjungan, Presentasi.'],
                'label'     => ['label' => 'Waktu / periode', 'tipe' => 'teks', 'aturan' => 'nullable|string|max:60',
                                'bantuan' => 'Contoh: Maret 2026, Setiap Jumat.'],
                'deskripsi' => ['label' => 'Penjelasan', 'tipe' => 'area', 'aturan' => 'nullable|string|max:600'],
                'tautan'    => ['label' => 'Tautan selengkapnya', 'tipe' => 'url', 'aturan' => 'nullable|url|max:500'],
                'foto'      => ['label' => 'Foto kegiatan', 'tipe' => 'foto', 'bantuan' => 'Foto lebar. Kosongkan untuk memakai foto contoh.'],
            ],
        ],

        'fakta' => [
            'nama' => 'Fun Fact', 'halaman' => 'galeri', 'anchor' => 'funfact', 'mode' => 'daftar',
            'bantuan' => 'Kalimat singkat menarik yang ditampilkan sebagai Fun Fact di halaman Tentang.',
            'utama' => 'deskripsi',
            'field' => [
                'deskripsi' => ['label' => 'Isi Fun Fact', 'tipe' => 'area', 'aturan' => 'required|string|max:600'],
            ],
        ],

        'mitra' => [
            'nama' => 'Mitra', 'halaman' => 'galeri', 'anchor' => 'mitra', 'mode' => 'daftar',
            'bantuan' => 'Daftar perusahaan atau lembaga mitra Galeri Magang.',
            'utama' => 'judul', 'sub' => 'kategori', 'badge' => 'label',
            'field' => [
                'judul'     => ['label' => 'Nama mitra', 'tipe' => 'teks', 'aturan' => 'required|string|max:160'],
                'kategori'  => ['label' => 'Jenis mitra', 'tipe' => 'teks', 'aturan' => 'nullable|string|max:80'],
                'label'     => ['label' => 'Keterangan singkat', 'tipe' => 'teks', 'aturan' => 'nullable|string|max:160'],
                'tautan'    => ['label' => 'Website mitra', 'tipe' => 'url', 'aturan' => 'nullable|url|max:500'],
                'foto'      => ['label' => 'Logo mitra', 'tipe' => 'foto', 'gaya' => 'logo',
                                'bantuan' => 'Disarankan logo transparan dengan rasio persegi.'],
            ],
        ],

        'home_magang' => [
            'nama' => 'Pilihan Program Magang', 'halaman' => 'beranda', 'anchor' => 'showcase', 'mode' => 'tunggal',
            'bantuan' => 'Judul dan teks penjelasan pada pilihan Program Magang di halaman Beranda.',
            'utama' => 'deskripsi',
            'field' => [
                'judul' => ['label' => 'Judul utama', 'tipe' => 'teks', 'aturan' => 'required|string|max:160'],
                'label' => ['label' => 'Kicker', 'tipe' => 'teks', 'aturan' => 'nullable|string|max:80'],
                'deskripsi' => ['label' => 'Penjelasan', 'tipe' => 'area', 'aturan' => 'required|string|max:1000'],
            ],
        ],

        'home_kerja' => [
            'nama' => 'Pilihan Lowongan Kerja', 'halaman' => 'beranda', 'anchor' => 'showcase', 'mode' => 'tunggal',
            'bantuan' => 'Judul dan teks penjelasan pada pilihan Lowongan Kerja di halaman Beranda.',
            'utama' => 'deskripsi',
            'field' => [
                'judul' => ['label' => 'Judul utama', 'tipe' => 'teks', 'aturan' => 'required|string|max:160'],
                'label' => ['label' => 'Kicker', 'tipe' => 'teks', 'aturan' => 'nullable|string|max:80'],
                'deskripsi' => ['label' => 'Penjelasan', 'tipe' => 'area', 'aturan' => 'required|string|max:1000'],
            ],
        ],

        'home_cta' => [
            'nama' => 'Ajakan Bergabung', 'halaman' => 'beranda', 'anchor' => 'showcase', 'mode' => 'tunggal',
            'bantuan' => 'Teks ajakan dan penjelasan akhir di bagian komunitas halaman Beranda.',
            'utama' => 'deskripsi',
            'field' => [
                'judul' => ['label' => 'Judul ajakan', 'tipe' => 'teks', 'aturan' => 'required|string|max:160'],
                'deskripsi' => ['label' => 'Penjelasan', 'tipe' => 'area', 'aturan' => 'required|string|max:1000'],
            ],
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | Scope
    |--------------------------------------------------------------------------
    */
    public function scopeTipe(Builder $q, string $tipe): Builder
    {
        return $q->where('tipe', $tipe);
    }

    // Yang tampil di situs, urut sesuai "urutan"
    public function scopeAktif(Builder $q): Builder
    {
        return $q->where('aktif', true)->orderBy('urutan')->orderBy('id_profil');
    }

    /*
    |--------------------------------------------------------------------------
    | Foto & teks
    |--------------------------------------------------------------------------
    */

    // URL foto: hasil unggahan, atau tautan luar, atau foto contoh kalau diminta ($seed) dan belum ada foto.
    public function fotoUrl(?string $seed = null, int $lebar = 800, int $tinggi = 600): ?string
    {
        if (filled($this->foto)) {
            return Str::startsWith($this->foto, ['http://', 'https://'])
                ? $this->foto
                : asset('storage/' . ltrim($this->foto, '/'));
        }

        return $seed ? "https://picsum.photos/seed/{$seed}/{$lebar}/{$tinggi}" : null;
    }

    // "Bersama *Galeri Magang*" -> "Bersama <em>Galeri Magang</em>" (aman: teks di-escape dulu)
    public static function tebal(?string $teks): string
    {
        return preg_replace('/\*(.+?)\*/u', '<em>$1</em>', e((string) $teks));
    }

    // Misi: satu butir per baris
    public static function daftarMisi(?string $teks): array
    {
        return $teks ? array_values(array_filter(array_map('trim', preg_split('/\R+/', $teks)))) : [];
    }

    // Pastikan baris hero tiap halaman (galeri, tim, kegiatan) selalu ada
    public static function pastikanHero(): void
    {
        $awal = [
            'beranda'  => ['Membangun Masa Depan', 'Karier & *Talenta.*'],
            'galeri'   => ['Tempat Bertumbuh', 'Bersama *Galeri Magang.*'],
            'tim'      => ['Mengenal', '*Tim Kepompong.*'],
            'kegiatan' => ['Belajar Lewat', '*Kegiatan Nyata.*'],
        ];

        foreach ($awal as $halaman => [$baris1, $baris2]) {
            static::firstOrCreate(
                ['tipe' => 'hero', 'kategori' => $halaman],
                ['judul' => $baris1, 'label' => $baris2, 'aktif' => true]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Navigasi admin: halaman -> bagian (dengan status & tautan), dipakai menu & halaman depan admin
    |--------------------------------------------------------------------------
    */
    public static function navigasi(): array
    {
        static::pastikanHero();

        $per = static::query()
            ->selectRaw("id_profil, tipe, kategori, aktif, CASE WHEN deskripsi IS NOT NULL AND deskripsi <> '' THEN 1 ELSE 0 END AS terisi")
            ->get()
            ->groupBy('tipe');

        $hasil = [];

        foreach (self::HALAMAN as $kode => $h) {
            $urlHalaman = route($h['route']);
            $bagian = [];

            foreach ($h['bagian'] as $i => $tipe) {
                $cfg = self::TIPE[$tipe];
                $set = $per->get($tipe, collect());

                if ($tipe === 'hero') {
                    $row    = $set->firstWhere('kategori', $kode);
                    $url    = route('admin.konten.edit', ['hero', $row?->id_profil ?? 0]);
                    $ok     = true;
                    $status = 'Judul & foto';
                } elseif ($cfg['mode'] === 'tunggal') {
                    $ok     = (bool) $set->first()?->terisi;
                    $url    = route('admin.konten.daftar', $tipe);
                    $status = $ok ? 'Terisi' : 'Belum diisi';
                } else {
                    $n      = $set->count();
                    $sembunyi = $n - $set->where('aktif', true)->count();
                    $ok     = $n > 0;
                    $url    = route('admin.konten.daftar', $tipe);
                    $status = $n === 0 ? 'Belum ada data' : $n . ' item' . ($sembunyi > 0 ? " · {$sembunyi} disembunyikan" : '');
                }

                $bagian[] = [
                    'tipe'    => $tipe,
                    'nama'    => $cfg['nama'],
                    'bantuan' => $cfg['bantuan'],
                    'nomor'   => $i + 1,
                    'url'     => $url,
                    'status'  => $status,
                    'ok'      => $ok,
                    'situs'   => $urlHalaman . (! empty($cfg['anchor']) ? '#' . $cfg['anchor'] : ''),
                ];
            }

            $hasil[$kode] = [
                'nama'    => $h['nama'],
                'ringkas' => $h['ringkas'],
                'url'     => $urlHalaman,
                'path'    => parse_url($urlHalaman, PHP_URL_PATH) ?: '/',
                'bagian'  => $bagian,
            ];
        }

        return $hasil;
    }

    /*
    |--------------------------------------------------------------------------
    | Accessor alias: nama akrab -> kolom sebenarnya (hanya untuk dibaca)
    |--------------------------------------------------------------------------
    */
    protected function nama(): Attribute        { return Attribute::make(get: fn () => $this->judul); }
    protected function namaKantor(): Attribute  { return Attribute::make(get: fn () => $this->judul); }
    protected function lembaga(): Attribute     { return Attribute::make(get: fn () => $this->judul); }
    protected function kota(): Attribute        { return Attribute::make(get: fn () => $this->kategori); }
    protected function divisi(): Attribute      { return Attribute::make(get: fn () => $this->kategori); }
    protected function bidang(): Attribute      { return Attribute::make(get: fn () => $this->kategori); }
    protected function jenis(): Attribute       { return Attribute::make(get: fn () => $this->kategori); }
    protected function jabatan(): Attribute     { return Attribute::make(get: fn () => $this->label); }
    protected function waktu(): Attribute       { return Attribute::make(get: fn () => $this->label); }
    protected function kode(): Attribute        { return Attribute::make(get: fn () => $this->label); }
    protected function singkatan(): Attribute   { return Attribute::make(get: fn () => $this->label); }
    protected function tahun(): Attribute       { return Attribute::make(get: fn () => $this->label); }
    protected function bio(): Attribute         { return Attribute::make(get: fn () => $this->deskripsi); }
    protected function isiKonten(): Attribute   { return Attribute::make(get: fn () => $this->deskripsi); }
    protected function nomorIzin(): Attribute   { return Attribute::make(get: fn () => $this->nomor); }
    protected function linkedinUrl(): Attribute { return Attribute::make(get: fn () => $this->tautan); }
    protected function isPusat(): Attribute     { return Attribute::make(get: fn () => (bool) $this->is_utama); }

    // Pakai tautan kalau diisi, kalau tidak buat otomatis dari nama kantor + alamat
    protected function linkPeta(): Attribute
    {
        return Attribute::make(get: fn () => filled($this->tautan)
            ? $this->tautan
            : 'https://www.google.com/maps/search/?api=1&query=' . urlencode(trim($this->judul . ' ' . $this->alamat)));
    }

    public static function logoUrl(): string
    {
        $logo = static::where('tipe', 'logo')->first();

        if ($logo && filled($logo->foto)) {
            return Str::startsWith($logo->foto, ['http://', 'https://'])
                ? $logo->foto
                : asset('storage/' . ltrim($logo->foto, '/'));
        }

        return asset('storage/logoGaleri.png');
    }
}