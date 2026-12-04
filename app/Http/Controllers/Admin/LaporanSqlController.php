<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use App\Exports\LaporanSqlExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanSqlController extends Controller
{
    private function dataLaporan(): array
{
        // =====================================================
        // 1. LAPORAN JOIN
        // Menggabungkan data pelamar, lamaran, lowongan, program.
        // =====================================================
        $sqlJoin = <<<'SQL'
SELECT
    l.id_lamaran,
    u.name AS nama_pelamar,
    u.email,
    CASE
        WHEN l.id_program IS NOT NULL THEN pm.nama_program
        WHEN l.id_lowongan IS NOT NULL THEN lk.judul
        ELSE 'Posisi tidak tersedia'
    END AS posisi,
    CASE
        WHEN l.id_program IS NOT NULL THEN 'Magang'
        WHEN l.id_lowongan IS NOT NULL THEN 'Kerja'
        ELSE '-'
    END AS jenis,
    l.tgl_pengajuan,
    l.status_lamaran
FROM lamaran AS l
INNER JOIN users AS u
    ON u.id = l.id_pelamar
LEFT JOIN lowongan_kerja AS lk
    ON lk.id_lowongan = l.id_lowongan
LEFT JOIN program_magang AS pm
    ON pm.id_program = l.id_program
ORDER BY l.tgl_pengajuan DESC, l.id_lamaran DESC
SQL;

        $laporanJoin = DB::select($sqlJoin);

        // =====================================================
        // 2. LAPORAN SUBQUERY
        // Menampilkan pelamar yang jumlah lamarannya
        // lebih banyak daripada rata-rata lamaran per pelamar.
        // =====================================================
        $sqlSubquery = <<<'SQL'
SELECT
    u.id,
    u.name AS nama_pelamar,
    u.email,
    COUNT(l.id_lamaran) AS jumlah_lamaran
FROM users AS u
INNER JOIN lamaran AS l
    ON l.id_pelamar = u.id
GROUP BY u.id, u.name, u.email
HAVING COUNT(l.id_lamaran) > (
    SELECT AVG(rata.jumlah_lamaran)
    FROM (
        SELECT COUNT(*) AS jumlah_lamaran
        FROM lamaran
        GROUP BY id_pelamar
    ) AS rata
)
ORDER BY jumlah_lamaran DESC
SQL;

        $laporanSubquery = DB::select($sqlSubquery);

        // Rata-rata ditampilkan sebagai informasi pendukung.
        $rataRataLamaran = DB::table('lamaran')
            ->selectRaw('AVG(jumlah_lamaran) AS rata_rata')
            ->fromSub(function ($query) {
                $query->from('lamaran')
                    ->selectRaw('COUNT(*) AS jumlah_lamaran')
                    ->groupBy('id_pelamar');
            }, 'rata')
            ->value('rata_rata');

        // =====================================================
        // 3. LAPORAN AGREGASI
        // Menghitung jumlah lamaran dan pelamar berdasarkan
        // kategori posisi serta status lamaran.
        // =====================================================
        $sqlAgregasi = <<<'SQL'
SELECT
    CASE
        WHEN id_program IS NOT NULL THEN 'Magang'
        WHEN id_lowongan IS NOT NULL THEN 'Kerja'
        ELSE 'Tidak diketahui'
    END AS jenis,
    status_lamaran,
    COUNT(*) AS jumlah_lamaran,
    COUNT(DISTINCT id_pelamar) AS jumlah_pelamar
FROM lamaran
GROUP BY
    CASE
        WHEN id_program IS NOT NULL THEN 'Magang'
        WHEN id_lowongan IS NOT NULL THEN 'Kerja'
        ELSE 'Tidak diketahui'
    END,
    status_lamaran
ORDER BY jenis, status_lamaran
SQL;

        $laporanAgregasi = DB::select($sqlAgregasi);

        // =====================================================
        // 4. LAPORAN CTE
        // Rekap pendaftar dan kuota seluruh lowongan kerja
        // serta program magang, termasuk yang belum memiliki
        // pendaftar.
        // =====================================================
        $sqlCte = <<<'SQL'
WITH rekap_posisi AS (
    SELECT
        lk.id_lowongan AS id_posisi,
        lk.judul AS nama_posisi,
        'Kerja' AS jenis,
        lk.kuota,
        COUNT(l.id_lamaran) AS jumlah_pendaftar
    FROM lowongan_kerja AS lk
    LEFT JOIN lamaran AS l
        ON l.id_lowongan = lk.id_lowongan
        AND l.id_program IS NULL
    GROUP BY lk.id_lowongan, lk.judul, lk.kuota

    UNION ALL

    SELECT
        pm.id_program AS id_posisi,
        pm.nama_program AS nama_posisi,
        'Magang' AS jenis,
        pm.kuota,
        COUNT(l.id_lamaran) AS jumlah_pendaftar
    FROM program_magang AS pm
    LEFT JOIN lamaran AS l
        ON l.id_program = pm.id_program
    GROUP BY pm.id_program, pm.nama_program, pm.kuota
)
SELECT
    id_posisi,
    nama_posisi,
    jenis,
    kuota,
    jumlah_pendaftar,
    GREATEST(kuota - jumlah_pendaftar, 0) AS sisa_kuota
FROM rekap_posisi
ORDER BY jenis, nama_posisi
SQL;

        $laporanCte = DB::select($sqlCte);

        return compact(
    'laporanJoin',
    'laporanSubquery',
    'laporanAgregasi',
    'laporanCte',
    'sqlJoin',
    'sqlSubquery',
    'sqlAgregasi',
    'sqlCte',
    'rataRataLamaran'
);
    }

    // Menampilkan halaman laporan SQL
public function index()
{
    return view('admin.laporan.index', $this->dataLaporan());
}

// Export seluruh laporan ke Excel
public function exportExcel()
{
    $data = $this->dataLaporan();

    return Excel::download(
        new LaporanSqlExport($data),
        'Laporan-SQL-ERA.xlsx'
    );
}

// Export seluruh laporan ke PDF
public function exportPdf()
{
    $data = $this->dataLaporan();

    $pdf = Pdf::loadView('admin.laporan.pdf', $data)
        ->setPaper('a4', 'landscape');

    return $pdf->download('Laporan-SQL-ERA.pdf');
}
}
