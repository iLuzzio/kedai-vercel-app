<?php

namespace App\Services;

use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/** Kumpulan query laporan penjualan yang dipakai dashboard, halaman laporan, dan ekspor. */
class LaporanService
{
    /** @return array{pendapatan: float, transaksi: int, rata_rata: float} */
    public function ringkasan(Carbon $dari, Carbon $sampai): array
    {
        $query = Transaksi::whereBetween('waktu_bayar', [$dari->copy()->startOfDay(), $sampai->copy()->endOfDay()]);

        $pendapatan = (float) (clone $query)->sum('total_bayar');
        $jumlah = (clone $query)->count();

        return [
            'pendapatan' => $pendapatan,
            'transaksi'  => $jumlah,
            'rata_rata'  => $jumlah > 0 ? $pendapatan / $jumlah : 0.0,
        ];
    }

    /** @return array{labels: string[], data: float[]} pendapatan per hari (hari tanpa transaksi bernilai 0) */
    public function tren(Carbon $dari, Carbon $sampai): array
    {
        $awal = $dari->copy()->startOfDay();
        $akhir = $sampai->copy()->endOfDay();

        $baris = Transaksi::whereBetween('waktu_bayar', [$awal, $akhir])
            ->selectRaw('DATE(waktu_bayar) as tgl, SUM(total_bayar) as total')
            ->groupBy('tgl')
            ->pluck('total', 'tgl');

        $labels = [];
        $data = [];

        for ($hari = $awal->copy(); $hari->lte($akhir); $hari->addDay()) {
            $labels[] = $hari->translatedFormat('d M');
            $data[] = (float) ($baris[$hari->toDateString()] ?? 0);
        }

        return ['labels' => $labels, 'data' => $data];
    }

    /** Penjualan per menu pada periode (hanya pesanan yang sudah dibayar). */
    public function perMenu(Carbon $dari, Carbon $sampai): Collection
    {
        return DB::table('pesanan_details')
            ->join('transaksis', 'transaksis.pesanan_id', '=', 'pesanan_details.pesanan_id')
            ->join('menus', 'menus.id', '=', 'pesanan_details.menu_id')
            ->join('sub_kategori_menus', 'sub_kategori_menus.id', '=', 'menus.sub_kategori_id')
            ->join('kategori_menus', 'kategori_menus.id', '=', 'sub_kategori_menus.kategori_menu_id')
            ->whereBetween('transaksis.waktu_bayar', [$dari->copy()->startOfDay(), $sampai->copy()->endOfDay()])
            ->groupBy('menus.id', 'menus.nama_menu', 'kategori_menus.nama_kategori')
            ->selectRaw('menus.nama_menu, kategori_menus.nama_kategori as kategori, SUM(pesanan_details.jumlah) as jumlah_terjual, SUM(pesanan_details.subtotal) as total_pendapatan')
            ->orderByDesc('jumlah_terjual')
            ->orderBy('menus.nama_menu')
            ->get();
    }

    public function menuTerlaris(Carbon $dari, Carbon $sampai, int $batas = 5): Collection
    {
        return $this->perMenu($dari, $sampai)->take($batas)->values();
    }

}
