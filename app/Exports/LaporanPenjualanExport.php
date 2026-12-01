<?php

namespace App\Exports;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/** Format mengikuti contoh "Hasil Export Laporan Penjualan" (Gambar 4.12) pada laporan. */
class LaporanPenjualanExport implements FromArray, ShouldAutoSize, WithStyles, WithColumnFormatting
{
    private int $jumlahBaris;

    public function __construct(
        private Carbon $dari,
        private Carbon $sampai,
        private Collection $perMenu,
        private array $ringkasan,
    ) {
    }

    public function array(): array
    {
        $rows = [
            ['LAPORAN PENJUALAN MENU'],
            ['Periode: '.$this->dari->translatedFormat('d M Y').' - '.$this->sampai->translatedFormat('d M Y')],
            ['Dicetak pada: '.now()->translatedFormat('d M Y, H:i')],
            [],
            ['No', 'Nama Menu', 'Kategori', 'Jumlah Terjual', 'Total Pendapatan'],
        ];

        $no = 1;
        $kuantitas = 0;

        foreach ($this->perMenu as $baris) {
            $rows[] = [$no++, $baris->nama_menu, $baris->kategori, (int) $baris->jumlah_terjual, (float) $baris->total_pendapatan];
            $kuantitas += (int) $baris->jumlah_terjual;
        }

        $totalPendapatan = (float) $this->ringkasan['pendapatan'];

        $rows[] = [];
        $rows[] = ['RINGKASAN'];
        $rows[] = ['Total Item Menu', '', '', $this->perMenu->count(), ''];
        $rows[] = ['Total Kuantitas Terjual', '', '', $kuantitas, ''];
        $rows[] = ['Total Pendapatan', '', '', '', $totalPendapatan];

        $this->jumlahBaris = count($rows);

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->mergeCells('A1:E1');
        $sheet->mergeCells('A2:E2');
        $sheet->mergeCells('A3:E3');
        $sheet->getStyle('A1:A3')->getAlignment()->setHorizontal('center');

        $akhir = max($this->jumlahBaris ?? 12, 12);
        $sheet->getStyle("A{$akhir}:E{$akhir}")->getFont()->setBold(true);

        return [
            1 => ['font' => ['bold' => true, 'size' => 14]],
            5 => ['font' => ['bold' => true]],
        ];
    }

    public function columnFormats(): array
    {
        return ['E' => '"Rp "#,##0'];
    }
}
