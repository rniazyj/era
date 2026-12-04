<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\LowonganController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\BantuanController;
use App\Http\Controllers\ReviewAlumniController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Pelamar\ProfilController as PelamarProfilController;
use App\Http\Controllers\Pelamar\ProgramMagangController;
use App\Http\Controllers\Pelamar\AkademikController;
use App\Http\Controllers\Pelamar\PengalamanController;
use App\Http\Controllers\Pelamar\SkillController;
use App\Http\Controllers\Pelamar\CvController;
use App\Http\Controllers\Pelamar\PelamarDashboardController;
use App\Http\Controllers\Pelamar\ProgramController as PelamarProgramController;
use App\Http\Controllers\Pelamar\LowonganController as PelamarLowonganController;
use App\Http\Controllers\Pelamar\LamaranController as PelamarLamaranController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminLowonganController;
use App\Http\Controllers\Admin\AdminKontenController;
use App\Http\Controllers\Admin\AdminJadwalController;
use App\Http\Controllers\Admin\SeleksiController;
use App\Http\Controllers\Admin\SertifikatMagangController;
use App\Http\Controllers\Admin\AdminProfilController;
use App\Http\Controllers\Admin\KelolaAdminController;
use App\Http\Controllers\Admin\LogAktivitasController;
use App\Http\Controllers\Admin\SuratPenerimaanMagangController;
use App\Http\Controllers\Admin\LaporanSqlController;
use App\Http\Controllers\Pimpinan\PimpinanDashboardController;
use App\Http\Controllers\Pimpinan\PimpinanProfilController;
use App\Http\Controllers\Pimpinan\PimpinanAnalisisController;
use App\Http\Middleware\CatatAktivitas;

// 1. RUTE PUBLIK
Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman Tentang (isi dikelola admin di Admin > Konten Website, tabel profil_perusahaan;
// galeri foto, kegiatan, mitra, mentor, fun fact & review alumni dikelola di Admin > Konten Galeri Magang)
//   /tentang           -> Galeri Magang  (dulu: Perusahaan)
//   /tentang/tim       -> Tim Kepompong  (+ daftar mentor dari program magang)
//   /tentang/kegiatan  -> dialihkan ke bagian #kegiatan di /tentang
Route::get('/tentang', [TentangController::class, 'perusahaan'])->name('tentang');
Route::get('/tentang/tim', [TentangController::class, 'tim'])->name('tentang.tim');

// Kegiatan kini menjadi bagian halaman /tentang. Nama route lama dipertahankan sebagai pengalihan
// supaya link di navbar/footer tidak error.
Route::get('/tentang/kegiatan', fn () => redirect(route('tentang') . '#kegiatan'))->name('tentang.kegiatan');

// Legalitas & lokasi kini menjadi bagian halaman /tentang (tidak ada method terpisah di controller).
// Nama route lama dipertahankan sebagai pengalihan, supaya link di navbar/footer tidak error.
Route::get('/tentang/legalitas', fn () => redirect(route('tentang') . '#legalitas'))->name('tentang.legalitas');
Route::get('/tentang/cabang', fn () => redirect(route('tentang') . '#cabang'))->name('tentang.cabang');

// Lowongan kerja: daftar & detail terbuka untuk semua orang (termasuk guest)
Route::get('/lowongan', [LowonganController::class, 'index'])->name('lowongan.index');
Route::get('/lowongan/{id}', [LowonganController::class, 'show'])->whereNumber('id')->name('lowongan.show');

// Lowongan kerja: melamar wajib login & email terverifikasi.
// Guest yang klik "Lamar" dilempar ke login, lalu kembali ke form (lihat catatan intended() di LoginController).
// Cek role pelamar & kelengkapan profil ditangani LowonganController agar pesannya ramah.
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/lowongan/{id}/lamar', [PelamarLowonganController::class, 'apply'])
        ->whereNumber('id')
        ->name('lowongan.apply');
    Route::post('/lowongan/{id}/lamar', [PelamarLowonganController::class, 'store'])
        ->whereNumber('id')
        ->name('lowongan.store');

    Route::patch('/notifikasi/{id}/dibaca', function (string $id) {
        $notif = auth()->user()->notifications()->whereKey($id)->firstOrFail();
        $notif->markAsRead();
        return back();
    })->name('notifikasi.dibaca');

    Route::patch('/notifikasi/dibaca-semua', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifikasi.dibaca-semua');
});

Route::get('/internship', [ProgramController::class, 'index'])
    ->name('internship.index');
Route::get('/internship/{id}', [ProgramController::class, 'show'])
    ->name('internship.show');

// Alias kompatibel untuk route lama yang masih dipanggil di view/layout
Route::get('/program', [ProgramController::class, 'index'])->name('program.index');
Route::get('/program/{id}', [ProgramController::class, 'show'])->name('program.show');

Route::get('/bantuan', [BantuanController::class, 'index'])->name('bantuan');

// 2. RUTE AUTHENTICATION & PASSWORD RESET (Guest Only)
Route::middleware('guest')->group(function () {
    // Login & Register
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/daftar', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'register']);

    // Lupa & Reset Password
    Route::get('/lupa-password', [PasswordResetController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

// VERIFIKASI EMAIL
Route::get('/email/verify', [
    EmailVerificationController::class,
    'notice'
])->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', [
    EmailVerificationController::class,
    'verify'
])
    ->whereNumber('id')
    ->middleware('signed')
    ->name('verification.verify');

Route::post('/email/verification-notification', [
    EmailVerificationController::class,
    'resend'
])
    ->middleware('throttle:6,1')
    ->name('verification.send');

// Logout (Auth Only)
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// 3. RUTE ROLE: ADMIN / HR
// Semua rute admin digabung & dikunci role:admin_hr.
Route::middleware(['auth', 'verified', 'catat.aktivitas', 'role:admin_hr'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Profil admin
    Route::get('/profil', [AdminProfilController::class, 'show'])->name('profil');
    Route::put('/profil', [AdminProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [AdminProfilController::class, 'updatePassword'])->name('profil.password');

    // Kelola lowongan & program
    Route::get('/lowongan', [AdminLowonganController::class, 'index'])->name('lowongan.index');
    Route::get('/lowongan/create', [AdminLowonganController::class, 'create'])->name('lowongan.create');
    Route::post('/lowongan', [AdminLowonganController::class, 'store'])->name('lowongan.store');
    Route::get('/lowongan/{jenis}/{id}/edit', [AdminLowonganController::class, 'edit'])
        ->whereIn('jenis', ['kerja', 'magang'])
        ->whereNumber('id')
        ->name('lowongan.edit');
    Route::put('/lowongan/{jenis}/{id}', [AdminLowonganController::class, 'update'])
        ->whereIn('jenis', ['kerja', 'magang'])
        ->whereNumber('id')
        ->name('lowongan.update');

    // Kelola konten website (halaman Tentang). {tipe} dibatasi ke jenis konten yang dikenal.
    //   Galeri Magang : hero, profil, visi, misi, nilai, tonggak, legalitas, cabang
    //   Tim Kepompong : hero, tim, mentor (profil tambahan; daftar mentor otomatis dari program magang)
    //   Kegiatan      : hero, kegiatan   (halaman kegiatan sudah dialihkan ke /tentang#kegiatan)
    // Nama route: admin.konten.index | daftar | create | store | edit | update | destroy
    Route::prefix('konten')->name('konten.')->controller(AdminKontenController::class)->group(function () {
        $tipe = 'hero|profil|visi|misi|nilai|tonggak|legalitas|cabang|tim|mentor|kegiatan|fakta|mitra|home_magang|home_kerja|home_cta';

        Route::get('/', 'index')->name('index');
        Route::post('/logo', 'logo')->name('logo.update');
        Route::delete('/logo', 'hapusLogo')->name('logo.destroy');
        Route::get('/{tipe}', 'daftar')->where('tipe', $tipe)->name('daftar');
        Route::get('/{tipe}/tambah', 'create')->where('tipe', $tipe)->name('create');
        Route::post('/{tipe}', 'store')->where('tipe', $tipe)->name('store');
        Route::get('/{tipe}/{id}/edit', 'edit')->where(['tipe' => $tipe, 'id' => '[0-9]+'])->name('edit');
        Route::put('/{tipe}/{id}', 'update')->where(['tipe' => $tipe, 'id' => '[0-9]+'])->name('update');
        Route::delete('/{tipe}/{id}', 'destroy')->where(['tipe' => $tipe, 'id' => '[0-9]+'])->name('destroy');
    });

    // Daftar pelamar & seleksi
    Route::get('/pelamar', [SeleksiController::class, 'index'])
        ->name('pelamar.index');

    Route::get('/pelamar/{id}', [SeleksiController::class, 'show'])
        ->whereNumber('id')
        ->name('pelamar.show');

    // Lihat CV profil pelamar
    Route::get('/pelamar/{id}/cv', [SeleksiController::class, 'lihatCv'])
        ->whereNumber('id')
        ->name('pelamar.cv');

    Route::patch('/pelamar/{id}/status', [SeleksiController::class, 'updateStatus'])
        ->whereNumber('id')
        ->name('pelamar.status');

    // Jadwal interview (menggantikan SeleksiController@simpanJadwal; nama route admin.pelamar.jadwal tetap sama)
    Route::post('/pelamar/{id}/jadwal', [AdminJadwalController::class, 'simpanUntukLamaran'])->whereNumber('id')->name('pelamar.jadwal');
    Route::get('/jadwal', [AdminJadwalController::class, 'index'])->name('jadwal.index');
    Route::post('/jadwal', [AdminJadwalController::class, 'simpan'])->name('jadwal.store');
    Route::patch('/jadwal/{id}/status', [AdminJadwalController::class, 'updateStatus'])->whereNumber('id')->name('jadwal.status');
    Route::delete('/jadwal/{id}', [AdminJadwalController::class, 'destroy'])->whereNumber('id')->name('jadwal.destroy');

    // Surat penerimaan (LOA) magang
    Route::get('/pelamar/{id}/loa-magang', [SuratPenerimaanMagangController::class, 'form'])
        ->name('pelamar.loa.form');

    Route::post('/pelamar/{id}/loa-magang', [SuratPenerimaanMagangController::class, 'terbitkan'])
        ->name('pelamar.loa.terbitkan');

    // Sertifikat Magang
    Route::post('/pelamar/{id}/sertifikat', [SertifikatMagangController::class, 'store'])
        ->name('sertifikat.store');

    Route::get('/sertifikat/{id}/download', [SertifikatMagangController::class, 'download'])
        ->name('sertifikat.download');

    // Log aktivitas (hanya-baca, khusus admin)
    Route::get('/log-aktivitas', [LogAktivitasController::class, 'index'])
        ->name('log');

    // Ekspor log aktivitas
    Route::get('/log-aktivitas/export/excel', [LogAktivitasController::class, 'exportExcel'])
        ->name('log.export.excel');

    Route::get('/log-aktivitas/export/pdf', [LogAktivitasController::class, 'exportPdf'])
        ->name('log.export.pdf');

    // Laporan SQL
Route::get('/laporan', [LaporanSqlController::class, 'index'])
    ->name('laporan.index');

// Export Laporan SQL
Route::get('/laporan/export/excel', [LaporanSqlController::class, 'exportExcel'])
    ->name('laporan.export.excel');

Route::get('/laporan/export/pdf', [LaporanSqlController::class, 'exportPdf'])
    ->name('laporan.export.pdf');

    // Kelola Admin (tambah, ubah, hapus akun admin)
    Route::get('/admin', [KelolaAdminController::class, 'index'])->name('admin.index');
    Route::get('/admin/tambah', [KelolaAdminController::class, 'create'])->name('admin.create');
    Route::post('/admin', [KelolaAdminController::class, 'store'])->name('admin.store');
    Route::get('/admin/{admin}/edit', [KelolaAdminController::class, 'edit'])->whereNumber('admin')->name('admin.edit');
    Route::put('/admin/{admin}', [KelolaAdminController::class, 'update'])->whereNumber('admin')->name('admin.update');
    Route::delete('/admin/{admin}', [KelolaAdminController::class, 'destroy'])->whereNumber('admin')->name('admin.destroy');
});

// 4. RUTE ROLE: PIMPINAN
Route::middleware(['auth', 'verified', 'catat.aktivitas', 'role:pimpinan'])
    ->prefix('pimpinan')
    ->name('pimpinan.')
    ->group(function () {

        Route::get('/dashboard', [PimpinanDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/dashboard/export/excel', [PimpinanDashboardController::class, 'exportExcel'])
            ->name('dashboard.export.excel');

        Route::get('/dashboard/export/pdf', [PimpinanDashboardController::class, 'exportPdf'])
            ->name('dashboard.export.pdf');

        Route::get('/analisis', [PimpinanAnalisisController::class, 'index'])
            ->name('analisis.index');

        // Route profil tetap seperti sebelumnya
        Route::get('/profil', [PimpinanProfilController::class, 'show'])
            ->name('profil');

        Route::put('/profil', [PimpinanProfilController::class, 'update'])
            ->name('profil.update');

        Route::put('/profil/password', [PimpinanProfilController::class, 'updatePassword'])
            ->name('profil.password');
    });

// 5. RUTE ROLE: PELAMAR
Route::middleware(['auth', 'verified', 'catat.aktivitas', 'role:pelamar'])->group(function () {
    Route::get('/dashboard', [PelamarDashboardController::class, 'index'])->name('pelamar.dashboard');

    // Review alumni di halaman /tentang. Hanya akun pelamar yang sudah punya sertifikat magang
    // (alumni) yang lolos; pengecekannya di ReviewAlumniController.
    Route::post('/review-alumni', [ReviewAlumniController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('tentang.review.store');

    // Pengaturan Akun Pelamar
    Route::get('/pengaturan-akun', [PelamarProfilController::class, 'pengaturanAkun'])
        ->name('pelamar.profil.pengaturan-akun');

    Route::put('/pengaturan-akun/email', [PelamarProfilController::class, 'updateEmail'])
        ->name('pelamar.profil.pengaturan-akun.email');

    Route::put('/pengaturan-akun/password', [PelamarProfilController::class, 'updatePassword'])
        ->name('pelamar.profil.pengaturan-akun.password');

    // Pendaftaran program magang
    Route::get('/lamaran/create', [PelamarProgramController::class, 'create'])
        ->name('pelamar.lamaran.create');

    Route::post('/lamaran', [PelamarProgramController::class, 'store'])
        ->name('pelamar.lamaran.store');

    Route::prefix('profil')->group(function () {
        // Data diri & profil (index.blade.php) -> URL: /profil
        Route::get('/', [PelamarProfilController::class, 'show'])->name('pelamar.profil');
        Route::put('/', [PelamarProfilController::class, 'update'])->name('pelamar.profil.update');

        // Data akademik
        Route::get('/akademik', [AkademikController::class, 'index'])->name('pelamar.profil.akademik');
        Route::post('/akademik', [AkademikController::class, 'store'])->name('pelamar.profil.akademik.store');
        Route::put('/akademik/{id}', [AkademikController::class, 'update'])->whereNumber('id')->name('pelamar.profil.akademik.update');
        Route::delete('/akademik/{id}', [AkademikController::class, 'destroy'])->whereNumber('id')->name('pelamar.profil.akademik.destroy');
        Route::patch('/profil/akademik/{id}/utama', [
    \App\Http\Controllers\Pelamar\AkademikController::class,
    'utama'
])->name('pelamar.profil.akademik.utama');

        // Pengalaman: organisasi | profesional | proyek
        Route::get('/pengalaman', [PengalamanController::class, 'index'])->name('pelamar.profil.pengalaman');
        Route::post('/pengalaman/{jenis}', [PengalamanController::class, 'store'])
            ->where('jenis', 'organisasi|profesional|proyek')->name('pelamar.profil.pengalaman.store');
        Route::put('/pengalaman/{jenis}/{id}', [PengalamanController::class, 'update'])
            ->where(['jenis' => 'organisasi|profesional|proyek', 'id' => '[0-9]+'])->name('pelamar.profil.pengalaman.update');
        Route::delete('/pengalaman/{jenis}/{id}', [PengalamanController::class, 'destroy'])
            ->where(['jenis' => 'organisasi|profesional|proyek', 'id' => '[0-9]+'])->name('pelamar.profil.pengalaman.destroy');

        // Skill & keahlian
        Route::get('/skill', [SkillController::class, 'index'])->name('pelamar.profil.skill');
        Route::post('/skill', [SkillController::class, 'store'])->name('pelamar.profil.skill.store');
        Route::delete('/skill/{id}', [SkillController::class, 'destroy'])->whereNumber('id')->name('pelamar.profil.skill.destroy');

        // Curriculum Vitae + PDF
        Route::get('/cv', [CvController::class, 'show'])->name('pelamar.profil.cv');
        Route::get('/cv/pdf', [CvController::class, 'pdf'])->name('pelamar.profil.cv.pdf');
        Route::post('/cv/impor', [CvController::class, 'impor'])->name('pelamar.profil.cv.impor');
        Route::post('/cv/terapkan', [CvController::class, 'terapkan'])->name('pelamar.profil.cv.terapkan');

        // Riwayat Lamaran
        Route::get('/lamaran', [PelamarLamaranController::class, 'index'])
            ->name('pelamar.profil.lamaran');

        Route::get('/lamaran/{id}', [PelamarLamaranController::class, 'show'])
            ->whereNumber('id')
            ->name('pelamar.profil.lamaran.show');

        Route::get('/lamaran/{id}/sertifikat/download', [PelamarLamaranController::class, 'downloadSertifikat'])
            ->whereNumber('id')
            ->name('pelamar.profil.lamaran.sertifikat.download');
    });
});