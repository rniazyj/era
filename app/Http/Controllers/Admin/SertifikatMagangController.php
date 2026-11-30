<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lamaran;
use App\Models\SertifikatMagang;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SertifikatMagangController extends Controller
{
    /**
     * Menerbitkan sertifikat magang.
     */
    public function store(Request $request, $id)
    {
        $lamaran = Lamaran::with(['pelamar', 'program', 'sertifikat'])
            ->findOrFail($id);

        // 1. Pastikan lamaran merupakan program magang
        if (!$lamaran->id_program) {
            return back()->with('error', 'Sertifikat hanya dapat diterbitkan untuk pelamar magang.');
        }

        // 2. Pastikan pelamar sudah diterima
        if ($lamaran->status_lamaran !== 'diterima') {
            return back()->with('error', 'Pelamar belum berstatus diterima.');
        }

        // 3. Pastikan program magang tersedia
        if (!$lamaran->program) {
            return back()->with('error', 'Data program magang tidak ditemukan.');
        }

        // 3a. Pastikan nama mentor program magang tersedia
$namaMentor = trim($lamaran->program->nama_mentor ?? '');

if ($namaMentor === '') {
    return back()->with('error', 'Nama mentor program magang belum diisi. Silakan lengkapi data program magang terlebih dahulu.');
}

        // 4. Cegah penerbitan sertifikat berulang
        if ($lamaran->sertifikat) {
            return back()->with('error', 'Sertifikat untuk pelamar ini sudah pernah diterbitkan.');
        }

        // 5. Tentukan periode magang
        $tanggalMulai = $lamaran->tgl_mulai_magang
            ?? $lamaran->program->tgl_mulai;

        $tanggalSelesai = $lamaran->tgl_selesai_magang
            ?? $lamaran->program->tgl_selesai;

        if (!$tanggalMulai || !$tanggalSelesai) {
            return back()->with('error', 'Periode magang belum lengkap.');
        }

        $tanggalMulai = Carbon::parse($tanggalMulai);
        $tanggalSelesai = Carbon::parse($tanggalSelesai);

        // 6. Sertifikat hanya dapat diterbitkan setelah magang selesai
        if ($tanggalSelesai->isFuture()) {
            return back()->with('error', 'Sertifikat belum dapat diterbitkan karena periode magang belum selesai.');
        }

        // 7. Tanggal penerbitan
        $tanggalTerbit = now()->startOfDay();

        // 8. Nomor sertifikat
        $nomorSertifikat = sprintf(
            'EWF/MAG/%s/%06d',
            $tanggalTerbit->format('Y'),
            $lamaran->id_lamaran
        );

        // 9. Siapkan data sertifikat
        $data = [
            'lamaran'            => $lamaran,
            'namaPeserta'        => $lamaran->pelamar?->name ?? '-',
            'namaProgram'        => $lamaran->program->nama_program,
            'namaMentor'         => $namaMentor,
            'tanggalMulai'       => $tanggalMulai,
            'tanggalSelesai'     => $tanggalSelesai,
            'tanggalTerbit'      => $tanggalTerbit,
            'nomorSertifikat'   => $nomorSertifikat,
        ];

        // 10. Generate PDF
        $pdf = Pdf::loadView('admin.sertifikat_magang.pdf', $data)
            ->setPaper('a4', 'landscape');

        $filePath = 'sertifikat-magang/' . $lamaran->id_lamaran
            . '/sertifikat-' . Str::uuid() . '.pdf';

        // 11. Simpan file dan data sertifikat
        try {
            Storage::disk('public')->put($filePath, $pdf->output());

            SertifikatMagang::create([
                'id_lamaran'        => $lamaran->id_lamaran,
                'nomor_sertifikat'  => $nomorSertifikat,
                'tgl_terbit'        => $tanggalTerbit->toDateString(),
                'file_sertifikat'   => $filePath,
            ]);
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($filePath);

            report($e);

            return back()->with('error', 'Gagal menerbitkan sertifikat. Silakan coba kembali.');
        }

        return back()->with('success', 'Sertifikat magang berhasil diterbitkan.');
    }

    /**
     * Download sertifikat yang sudah diterbitkan.
     */
    public function download($id)
    {
        $sertifikat = SertifikatMagang::with('lamaran')
            ->findOrFail($id);

        if (
            !$sertifikat->file_sertifikat ||
            !Storage::disk('public')->exists($sertifikat->file_sertifikat)
        ) {
            return back()->with('error', 'File sertifikat tidak ditemukan.');
        }

        $namaFile = 'Sertifikat-Magang-' . str_replace(
    ['/', '\\'],
    '-',
    $sertifikat->nomor_sertifikat
) . '.pdf';

return Storage::disk('public')->download(
    $sertifikat->file_sertifikat,
    $namaFile
);
    }
}