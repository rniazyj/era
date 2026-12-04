<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan SQL Galeri Magang</title>

    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #27272a;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #f97316;
            padding-bottom: 12px;
        }

        h1 {
            font-size: 19px;
            margin: 0 0 5px;
            color: #18181b;
        }

        h2 {
            font-size: 13px;
            color: #ea580c;
            margin: 20px 0 8px;
        }

        .subtitle {
            color: #71717a;
            font-size: 9px;
        }

        .info {
            margin: 12px 0;
            color: #52525b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        th {
            background: #fff1e6;
            color: #9a3412;
            font-weight: bold;
            text-align: left;
        }

        th, td {
            border: 1px solid #e4e4e7;
            padding: 6px;
            vertical-align: top;
        }

        tr:nth-child(even) td {
            background: #fafafa;
        }

        .empty {
            text-align: center;
            color: #71717a;
            padding: 12px;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            color: #71717a;
            font-size: 8px;
        }

        .section {
            page-break-inside: auto;
        }

        thead {
            display: table-header-group;
        }

        tr {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>LAPORAN DATABASE GALERI MAGANG</h1>
        <div class="subtitle">
            PT Equityworld Futures
        </div>
        <div class="subtitle">
            Rekapitulasi Data Lamaran, Pelamar, dan Posisi
        </div>
    </div>

    <div class="info">
        Tanggal Ekspor:
        {{ now()->translatedFormat('d F Y, H:i') }} WIB
    </div>

    {{-- 1. JOIN --}}
    <div class="section">
        <h2>1. LAPORAN JOIN - Data Lamaran</h2>

        <table>
            <thead>
                <tr>
                    <th>ID Lamaran</th>
                    <th>Nama Pelamar</th>
                    <th>Email</th>
                    <th>Posisi</th>
                    <th>Jenis</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporanJoin as $row)
                    <tr>
                        <td>{{ $row->id_lamaran }}</td>
                        <td>{{ $row->nama_pelamar }}</td>
                        <td>{{ $row->email }}</td>
                        <td>{{ $row->posisi }}</td>
                        <td>{{ $row->jenis }}</td>
                        <td>{{ $row->tgl_pengajuan }}</td>
                        <td>{{ $row->status_lamaran }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty">
                            Belum ada data lamaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- 2. SUBQUERY --}}
    <div class="section">
        <h2>2. LAPORAN SUBQUERY - Pelamar di Atas Rata-rata</h2>

        <p>
            Rata-rata jumlah lamaran per pelamar:
            <strong>{{ number_format((float) $rataRataLamaran, 2, ',', '.') }}</strong>
        </p>

        <table>
            <thead>
                <tr>
                    <th>ID Pelamar</th>
                    <th>Nama Pelamar</th>
                    <th>Email</th>
                    <th>Jumlah Lamaran</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporanSubquery as $row)
                    <tr>
                        <td>{{ $row->id }}</td>
                        <td>{{ $row->nama_pelamar }}</td>
                        <td>{{ $row->email }}</td>
                        <td>{{ $row->jumlah_lamaran }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty">
                            Belum ada pelamar dengan jumlah lamaran di atas rata-rata.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- 3. AGGREGATION --}}
    <div class="section">
        <h2>3. LAPORAN AGGREGATION - Rekapitulasi Lamaran</h2>

        <table>
            <thead>
                <tr>
                    <th>Jenis</th>
                    <th>Status Lamaran</th>
                    <th>Jumlah Lamaran</th>
                    <th>Jumlah Pelamar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporanAgregasi as $row)
                    <tr>
                        <td>{{ $row->jenis }}</td>
                        <td>{{ $row->status_lamaran }}</td>
                        <td>{{ $row->jumlah_lamaran }}</td>
                        <td>{{ $row->jumlah_pelamar }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="empty">
                            Belum ada data agregasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- 4. CTE --}}
    <div class="section">
        <h2>4. LAPORAN CTE - Rekapitulasi Kuota Posisi</h2>

        <table>
            <thead>
                <tr>
                    <th>ID Posisi</th>
                    <th>Nama Posisi</th>
                    <th>Jenis</th>
                    <th>Kuota</th>
                    <th>Jumlah Pendaftar</th>
                    <th>Sisa Kuota</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporanCte as $row)
                    <tr>
                        <td>{{ $row->id_posisi }}</td>
                        <td>{{ $row->nama_posisi }}</td>
                        <td>{{ $row->jenis }}</td>
                        <td>{{ $row->kuota }}</td>
                        <td>{{ $row->jumlah_pendaftar }}</td>
                        <td>{{ $row->sisa_kuota }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada data posisi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="footer">
        Dokumen dibuat secara otomatis oleh Sistem Rekrutmen Galeri Magang.
    </div>

</body>
</html>
