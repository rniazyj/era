<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DataAkademik;
use App\Models\JadwalInterview;
use App\Models\Lamaran;
use App\Models\ProgramMagang;
use App\Models\LowonganKerja;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use App\Services\NotifikasiService;


class SeleksiController extends Controller
{
    private const STATUS = ['diajukan', 'diproses', 'diterima', 'ditolak'];

    // ---------- DAFTAR PELAMAR ----------
    public function index()
    {
        $items = Lamaran::with(['pelamar', 'lowongan', 'program'])
            ->orderByDesc('tgl_pengajuan')
            ->orderByDesc('id_lamaran')
            ->get()
            ->map(fn ($l) => [
                'id'     => $l->id_lamaran,
                'nama'   => $l->pelamar?->name ?? '-',
                'email'  => $l->pelamar?->email ?? '',
                'posisi' => $l->id_program
                    ? ($l->program?->nama_program ?? '-')
                    : ($l->lowongan?->judul ?? '-'),
                'jenis'  => $l->id_program ? 'Magang' : 'Kerja',
                'tgl'    => $l->tgl_pengajuan ? Carbon::parse($l->tgl_pengajuan)->format('Y-m-d') : '',
                'status' => $l->status_lamaran,
            ]);

        return view('admin.seleksi.index', [
            'items'      => $items,
            'statusList' => self::STATUS,
        ]);
    }

    // ---------- DETAIL PELAMAR ----------
    public function show(int $id)
    {
        $lamaran = Lamaran::with([
            'pelamar.profilPelamar.cv',
            'lowongan.persyaratan',
            'program.persyaratan',
            'berkas.persyaratan',
            'jadwal',
            'surat',
            'sertifikat',
            'anggotaTim.berkas.persyaratan',
        ])->findOrFail($id);

        $profil = $lamaran->pelamar?->profilPelamar;
        $cv = $profil?->cv;
        $anggotaTim = $lamaran->anggotaTim
    ->sortByDesc('is_ketua')
    ->values();

                
// ---------- SERTIFIKAT MAGANG ----------
$sertifikat = $lamaran->sertifikat;

$tanggalSelesaiMagang = $lamaran->tgl_selesai_magang
    ?? $lamaran->program?->tgl_selesai;

$sertifikatBisaDiterbitkan =
    $lamaran->id_program !== null
    && $lamaran->status_lamaran === 'diterima'
    && $tanggalSelesaiMagang !== null
    && Carbon::parse($tanggalSelesaiMagang)
        ->startOfDay()
        ->lte(now()->startOfDay())
    && $sertifikat->isEmpty();

        // Riwayat pendidikan dari CV
        $idCv     = $profil?->cv?->id_cv;
        $akademik = $idCv
            ? DataAkademik::where('id_cv', $idCv)->orderByDesc('tahun_masuk')->get()
            : collect();

        
// ---------- GABUNGKAN BERKAS LAMARAN KERJA DAN MAGANG ----------

// Berkas kerja: langsung terhubung ke lamaran (id_anggota NULL).
$berkasKerja = $lamaran->berkas
    ->whereNull('id_anggota');

// Berkas magang: terhubung ke masing-masing anggota tim.
$berkasMagang = $anggotaTim->flatMap(
    fn ($anggota) => $anggota->berkas
);

// Gabungkan keduanya tanpa mengambil berkas yang sama dua kali.
$berkasLamaran = $berkasKerja
    ->concat($berkasMagang)
    ->unique('id_berkas')
    ->values();

    // Ambil daftar persyaratan sesuai jenis lamaran.
$persyaratan = $lamaran->id_program
    ? ($lamaran->program?->persyaratan ?? collect())
    : ($lamaran->lowongan?->persyaratan ?? collect());

// Pasangkan setiap persyaratan dengan berkas yang sudah diunggah.
$daftarBerkas = $persyaratan->map(function ($syarat) use ($berkasLamaran) {
    return [
        'syarat' => $syarat,
        'berkas' => $berkasLamaran->firstWhere(
            'id_persyaratan',
            $syarat->id_persyaratan
        ),
    ];
});

// Catat berkas yang sudah ditampilkan pada daftar persyaratan.
$berkasTerpakai = $daftarBerkas
    ->pluck('berkas')
    ->filter()
    ->pluck('id_berkas');

// Berkas lain yang belum terpasangkan dengan persyaratan.
$berkasLain = $berkasLamaran
    ->reject(fn ($b) => $berkasTerpakai->contains($b->id_berkas))
    ->values();

// ---------- CEK INTEGRITAS BERKAS SHA-256 ----------
$hasilIntegritas = $berkasLamaran->mapWithKeys(function ($b) {

    // Hash belum tersedia (berkas lama)
    if (empty($b->hash_sha256)) {
        return [$b->id_berkas => 'hash_tidak_tersedia'];
    }

    // File tidak ditemukan di storage
    if (!Storage::disk('public')->exists($b->path_file)) {
        return [$b->id_berkas => 'file_tidak_ditemukan'];
    }

    // Hitung ulang hash dari file yang tersimpan
    $pathAktual = Storage::disk('public')->path($b->path_file);
    $hashAktual = hash_file('sha256', $pathAktual);

    // Jika proses perhitungan hash gagal
    if ($hashAktual === false) {
        return [$b->id_berkas => 'gagal_diperiksa'];
    }

    // Bandingkan hash database dengan hash aktual
    return [
        $b->id_berkas => hash_equals($b->hash_sha256, $hashAktual)
            ? 'sesuai'
            : 'tidak sesuai'
    ];
});

        return view('admin.seleksi.show', [
            'lamaran'      => $lamaran,
            'profil'       => $profil,
            'cv'           => $cv,
            'akademik'     => $akademik,
            'hasilIntegritas' => $hasilIntegritas,
            'berkasLamaran' => $berkasLamaran,
            'daftarBerkas'   => $daftarBerkas,
            'berkasLain'     => $berkasLain,
            'jadwal'       => $lamaran->jadwal,
            'sertifikat' => $sertifikat,
            'sertifikatBisaDiterbitkan' => $sertifikatBisaDiterbitkan,
            'tanggalSelesaiMagang' => $tanggalSelesaiMagang,
            'anggotaTim' => $anggotaTim,
        ]);
    }

    // ---------- LIHAT CV PELAMAR ----------
public function lihatCv(int $id)
{
    // Ambil lamaran beserta profil dan CV pelamar
    $lamaran = Lamaran::with([
        'pelamar.profilPelamar.cv',
    ])->findOrFail($id);

    $user = $lamaran->pelamar;
    $profil = $user?->profilPelamar;
    $cv = $profil?->cv;

    // Pastikan pelamar memiliki CV
    abort_unless($user && $profil && $cv, 404, 'CV pelamar belum tersedia.');

    // Ambil data CV, sama seperti CvController milik pelamar
    $data = [
        'user'        => $user,
        'profil'      => $profil,
        'cv'          => $cv,
        'kelengkapan' => $profil->kelengkapan(),

        'akademik' => $cv->dataAkademik()
            ->orderByDesc('tahun_masuk')
            ->get(),

        'profesional' => $cv->pengalamanProfesional()
            ->orderByDesc('tgl_mulai')
            ->get(),

        'organisasi' => $cv->pengalamanOrganisasi()
            ->orderByDesc('tgl_mulai')
            ->get(),

        'proyek' => $cv->proyek()
            ->orderByDesc('id_proyek')
            ->get(),

        'hard' => $cv->skill()
            ->where('kategori_skill', 'hard')
            ->orderBy('nama_skill')
            ->get(),

        'soft' => $cv->skill()
            ->where('kategori_skill', 'soft')
            ->orderBy('nama_skill')
            ->get(),

        'tools' => $cv->skill()
            ->where('kategori_skill', 'tools')
            ->orderBy('nama_skill')
            ->get(),

        'fotoData' => $this->fotoCvBase64($profil),
    ];

    // Buat PDF menggunakan template CV yang sama
    $pdf = Pdf::loadView('pelamar.profil.cv-pdf', $data)
        ->setPaper('a4', 'portrait');

    $namaFile = 'CV_' . str_replace(
        ' ',
        '_',
        trim(preg_replace('/[^A-Za-z0-9 ]/', '', $user->name))
    ) . '.pdf';

    return $pdf->stream($namaFile);
}

// Foto menjadi base64 agar DomPDF dapat membacanya
private function fotoCvBase64($profil): ?string
{
    if (
        blank($profil->foto) ||
        !Storage::disk('public')->exists($profil->foto)
    ) {
        return null;
    }

    $path = Storage::disk('public')->path($profil->foto);
    $mime = mime_content_type($path);

    if (!in_array($mime, ['image/jpeg', 'image/png'], true)) {
        return null;
    }

    return 'data:' . $mime . ';base64,' . base64_encode(
        file_get_contents($path)
    );
}

    
// ---------- UBAH STATUS LAMARAN ----------

public function updateStatus(Request $request, int $id)
{
    $data = $request->validate([
        'status'  => ['required', Rule::in(self::STATUS)],
        'catatan' => ['nullable', 'string', 'max:1000'],
    ], [
        'status.required' => 'Status wajib dipilih.',
        'status.in'       => 'Status tidak valid.',
        'catatan.max'     => 'Catatan maksimal :max karakter.',
    ]);

    DB::transaction(function () use ($data, $id) {

        // 1. Kunci lamaran agar tidak diproses bersamaan.
        $lamaran = Lamaran::where('id_lamaran', $id)
            ->lockForUpdate()
            ->firstOrFail();

        $status = $data['status'];

        // 2. Tentukan lowongan atau program magang terkait.
        if ($lamaran->id_program) {

            $target = ProgramMagang::where(
                'id_program',
                $lamaran->id_program
            )->lockForUpdate()->firstOrFail();

            $jenis = 'magang';

            $kolomRelasi = 'id_program';
            $idTarget = $lamaran->id_program;

        } else {

            $target = LowonganKerja::where(
                'id_lowongan',
                $lamaran->id_lowongan
            )->lockForUpdate()->firstOrFail();

            $jenis = 'kerja';

            $kolomRelasi = 'id_lowongan';
            $idTarget = $lamaran->id_lowongan;
        }

        // 3. Periksa kuota hanya jika status akan menjadi diterima.
        if ($status === 'diterima') {

            // Ambil lamaran lain yang sudah diterima.
            // Lamaran yang sedang diubah tidak ikut dihitung
            // agar tidak terjadi penghitungan dua kali.
            $lamaranDiterima = Lamaran::where($kolomRelasi, $idTarget)
                ->where('status_lamaran', 'diterima')
                ->where('id_lamaran', '!=', $lamaran->id_lamaran)
                ->withCount('anggotaTim')
                ->get();

            // 4. Hitung kuota yang sudah terpakai.
            if ($jenis === 'magang') {

                // Magang dihitung berdasarkan jumlah anggota tim.
                $kuotaTerpakai = $lamaranDiterima->sum(
                    fn ($item) => $item->anggota_tim_count > 0
                        ? $item->anggota_tim_count
                        : 1
                );

                // Hitung anggota tim dari lamaran yang akan diterima.
                $jumlahDiterima = $lamaran->anggotaTim()->count();

                // Jika lamaran lama tidak memiliki data anggota tim,
                // tetap hitung sebagai satu orang.
                if ($jumlahDiterima === 0) {
                    $jumlahDiterima = 1;
                }

            } else {

                // Lowongan kerja dihitung satu lamaran = satu orang.
                $kuotaTerpakai = $lamaranDiterima->count();
                $jumlahDiterima = 1;
            }

            // 5. Pastikan kuota masih mencukupi.
            $kuotaAwal = (int) ($target->kuota ?? 0);
            $sisaKuota = max(0, $kuotaAwal - $kuotaTerpakai);

            if (($kuotaTerpakai + $jumlahDiterima) > $kuotaAwal) {

                throw \Illuminate\Validation\ValidationException::withMessages([
                    'status' => [
                        'Kuota tidak mencukupi. Sisa kuota saat ini hanya '
                        . $sisaKuota
                        . ' orang, sedangkan lamaran ini membutuhkan '
                        . $jumlahDiterima
                        . ' orang.'
                    ],
                ]);
            }
        }

        // 6. Simpan perubahan status.
        $lamaran->status_lamaran = $status;

        if (in_array($status, ['diterima', 'ditolak'], true)) {

            $lamaran->hasil_seleksi = $status;
            $lamaran->tgl_keputusan = now();

            // Catatan lama tidak ditimpa jika input kosong.
            if (filled($data['catatan'] ?? null)) {
                $lamaran->catatan_seleksi = $data['catatan'];
            }

        } else {

            // Jika kembali ke diajukan/diproses,
            // keputusan akhir dibatalkan.
            $lamaran->hasil_seleksi = null;
            $lamaran->tgl_keputusan = null;
        }

        $lamaran->save();

        app(NotifikasiService::class)->untukPelamar(
            $lamaran->pelamar,
            'Status lamaran diperbarui',
            'Lamaran "' . ($lamaran->nama_posisi ?? '-') . '" sekarang berstatus ' . ucfirst($status) . '.',
            'lamaran',
            route('pelamar.profil.lamaran')
        );
    });

    return back()->with(
        'success',
        'Status lamaran berhasil diubah menjadi "' . ucfirst($data['status']) . '".'
    );
}

    // ---------- JADWAL INTERVIEW ----------
    public function simpanJadwal(Request $request, int $id)
    {
        $lamaran = Lamaran::findOrFail($id);

        $data = $request->validate([
            'tgl_interview'    => ['required', 'date', 'after_or_equal:today'],
            'jam_mulai'        => ['required', 'date_format:H:i'],
            'lokasi_atau_link' => ['required', 'string', 'max:255'],
            'catatan'          => ['nullable', 'string', 'max:1000'],
        ], [
            'required'                    => ':attribute wajib diisi.',
            'tgl_interview.date'          => 'Tanggal interview tidak valid.',
            'tgl_interview.after_or_equal' => 'Tanggal interview tidak boleh sebelum hari ini.',
            'jam_mulai.date_format'       => 'Jam mulai tidak valid.',
            'max'                         => ':attribute maksimal :max karakter.',
        ], [
            'tgl_interview'    => 'Tanggal interview',
            'jam_mulai'        => 'Jam mulai',
            'lokasi_atau_link' => 'Lokasi atau link',
            'catatan'          => 'Catatan',
        ]);

        JadwalInterview::updateOrCreate(
            ['id_lamaran' => $lamaran->id_lamaran],
            $data + ['status_jadwal' => 'terjadwal']
        );

        // Lamaran yang baru diajukan otomatis dianggap mulai diproses
        if ($lamaran->status_lamaran === 'diajukan') {
            $lamaran->status_lamaran = 'diproses';
            $lamaran->save();
        }

        return back()->with('success', 'Jadwal interview berhasil disimpan.');
    }
}