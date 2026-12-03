<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Models\SertifikatMagang;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SertifikatMagangController extends Controller
{
    /**
     * Menerbitkan sertifikat untuk seluruh anggota tim magang.
     */
    public function store(Request $request, $id)
    {
        $lamaran = Lamaran::with([
            'pelamar',
            'program',
            'anggotaTim',
            'sertifikat',
        ])->findOrFail($id);

        // 1. Pastikan lamaran merupakan program magang.
        if (!$lamaran->id_program) {
            return back()->with(
                'error',
                'Sertifikat hanya dapat diterbitkan untuk pelamar magang.'
            );
        }

        // 2. Pastikan pelamar sudah diterima.
        if ($lamaran->status_lamaran !== 'diterima') {
            return back()->with(
                'error',
                'Pelamar belum berstatus diterima.'
            );
        }

        // 3. Pastikan program magang tersedia.
        if (!$lamaran->program) {
            return back()->with(
                'error',
                'Data program magang tidak ditemukan.'
            );
        }

        // 4. Pastikan mentor tersedia.
        $namaMentor = trim($lamaran->program->nama_mentor ?? '');

        if ($namaMentor === '') {
            return back()->with(
                'error',
                'Nama mentor program magang belum diisi.'
            );
        }

        // 5. Ambil seluruh anggota tim.
        $anggotaTim = $lamaran->anggotaTim;

        if ($anggotaTim->isEmpty()) {
            return back()->with(
                'error',
                'Data anggota tim magang tidak ditemukan.'
            );
        }

        // 6. Tentukan periode magang.
        $tanggalMulai = $lamaran->tgl_mulai_magang
            ?? $lamaran->program->tgl_mulai;

        $tanggalSelesai = $lamaran->tgl_selesai_magang
            ?? $lamaran->program->tgl_selesai;

        if (!$tanggalMulai || !$tanggalSelesai) {
            return back()->with(
                'error',
                'Periode magang belum lengkap.'
            );
        }

        $tanggalMulai = Carbon::parse($tanggalMulai);
        $tanggalSelesai = Carbon::parse($tanggalSelesai);

        // 7. Sertifikat hanya dapat diterbitkan setelah magang selesai.
        if ($tanggalSelesai->isFuture()) {
            return back()->with(
                'error',
                'Sertifikat belum dapat diterbitkan karena periode magang belum selesai.'
            );
        }

        // 8. Tanggal penerbitan.
        $tanggalTerbit = now()->startOfDay();

        // 9. Cari anggota yang belum memiliki sertifikat.
        $anggotaSudahTerbit = $lamaran->sertifikat
            ->pluck('id_anggota')
            ->filter()
            ->map(fn ($id) => (int) $id)
            ->all();

        $anggotaBelumTerbit = $anggotaTim->filter(
            fn ($anggota) => !in_array(
                (int) $anggota->id_anggota,
                $anggotaSudahTerbit,
                true
            )
        );

        if ($anggotaBelumTerbit->isEmpty()) {
            return back()->with(
                'error',
                'Sertifikat seluruh anggota tim sudah pernah diterbitkan.'
            );
        }

        // 10. Siapkan daftar file yang berhasil dibuat.
        $filePaths = [];

        try {
            DB::transaction(function () use (
                $lamaran,
                $anggotaBelumTerbit,
                $tanggalMulai,
                $tanggalSelesai,
                $tanggalTerbit,
                $namaMentor,
                &$filePaths
            ) {
                foreach ($anggotaBelumTerbit as $anggota) {

                    // Nomor sertifikat unik untuk setiap anggota.
                    $nomorSertifikat = sprintf(
                        'EWF/MAG/%s/%06d/%06d',
                        $tanggalTerbit->format('Y'),
                        $lamaran->id_lamaran,
                        $anggota->id_anggota
                    );

                    // Identitas peserta berasal dari anggota tim.
                    $namaPeserta = trim($anggota->nama ?? '');

                    if ($namaPeserta === '') {
                        throw new \RuntimeException(
                            'Nama anggota tim tidak boleh kosong.'
                        );
                    }

                    // Data yang dikirim ke template PDF.
                    $data = [
                        'lamaran' => $lamaran,
                        'anggota' => $anggota,
                        'namaPeserta' => $namaPeserta,
                        'namaProgram' => $lamaran->program->nama_program,
                        'namaMentor' => $namaMentor,
                        'tanggalMulai' => $tanggalMulai,
                        'tanggalSelesai' => $tanggalSelesai,
                        'tanggalTerbit' => $tanggalTerbit,
                        'nomorSertifikat' => $nomorSertifikat,
                    ];

                    // Generate PDF masing-masing anggota.
                    $pdf = Pdf::loadView(
                        'admin.sertifikat_magang.pdf',
                        $data
                    )->setPaper('a4', 'landscape');

                    $filePath = 'sertifikat-magang/'
                        . $lamaran->id_lamaran
                        . '/sertifikat-anggota-'
                        . $anggota->id_anggota
                        . '-'
                        . Str::uuid()
                        . '.pdf';

                    $filePaths[] = $filePath;

                    // Simpan file PDF.
                    $berhasilSimpan = Storage::disk('public')->put(
                        $filePath,
                        $pdf->output()
                    );

                    if (!$berhasilSimpan) {
                        throw new \RuntimeException(
                            'Gagal menyimpan file sertifikat.'
                        );
                    }

                    // Simpan data sertifikat anggota.
                    SertifikatMagang::create([
                        'id_lamaran' => $lamaran->id_lamaran,
                        'id_anggota' => $anggota->id_anggota,
                        'nomor_sertifikat' => $nomorSertifikat,
                        'tgl_terbit' => $tanggalTerbit->toDateString(),
                        'file_sertifikat' => $filePath,
                    ]);
                }
            });

        } catch (\Throwable $e) {

            // Hapus file jika proses penerbitan gagal.
            foreach ($filePaths as $filePath) {
                Storage::disk('public')->delete($filePath);
            }

            report($e);

            return back()->with(
                'error',
                'Gagal menerbitkan sertifikat. Silakan coba kembali.'
            );
        }

        return back()->with(
            'success',
            'Sertifikat berhasil diterbitkan untuk '
            . $anggotaBelumTerbit->count()
            . ' anggota tim.'
        );
    }

    /**
     * Download sertifikat anggota.
     */
    public function download($id)
    {
        $sertifikat = SertifikatMagang::with([
            'lamaran',
            'anggota',
        ])->findOrFail($id);

        if (
            !$sertifikat->file_sertifikat ||
            !Storage::disk('public')->exists(
                $sertifikat->file_sertifikat
            )
        ) {
            return back()->with(
                'error',
                'File sertifikat tidak ditemukan.'
            );
        }

        $namaPeserta = $sertifikat->anggota?->nama
            ?? 'Peserta';

        $namaFile = 'Sertifikat-Magang-'
            . Str::slug($namaPeserta)
            . '-'
            . str_replace(
                ['/', '\\'],
                '-',
                $sertifikat->nomor_sertifikat
            )
            . '.pdf';

        return Storage::disk('public')->download(
            $sertifikat->file_sertifikat,
            $namaFile
        );
    }
}
