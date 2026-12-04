<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class LaporanSqlExport implements Export, WithMultipleSheets
{
    protected $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function sheets(): array
    {
        return [
            new LaporanSqlSheet(
                $this->data['laporanJoin'],
                [
                    'ID Lamaran',
                    'Nama Pelamar',
                    'Email',
                    'Posisi',
                    'Jenis',
                    'Tanggal Pengajuan',
                    'Status Lamaran',
                ],
                'JOIN'
            ),

            new LaporanSqlSheet(
                $this->data['laporanSubquery'],
                [
                    'ID Pelamar',
                    'Nama Pelamar',
                    'Email',
                    'Jumlah Lamaran',
                ],
                'Subquery'
            ),

            new LaporanSqlSheet(
                $this->data['laporanAgregasi'],
                [
                    'Jenis',
                    'Status Lamaran',
                    'Jumlah Lamaran',
                    'Jumlah Pelamar',
                ],
                'Aggregation'
            ),

            new LaporanSqlSheet(
                $this->data['laporanCte'],
                [
                    'ID Posisi',
                    'Nama Posisi',
                    'Jenis',
                    'Kuota',
                    'Jumlah Pendaftar',
                    'Sisa Kuota',
                ],
                'CTE'
            ),
        ];
    }
}

class LaporanSqlSheet implements FromArray, WithHeadings, WithTitle
{
    protected $rows;
    protected $headings;
    protected $title;

    public function __construct($rows, array $headings, string $title)
    {
        $this->rows = $rows;
        $this->headings = $headings;
        $this->title = $title;
    }

    public function array(): array
    {
        return array_map(function ($row) {
            return (array) $row;
        }, $this->rows);
    }

    public function headings(): array
    {
        return $this->headings;
    }

    public function title(): string
    {
        return $this->title;
    }
}
