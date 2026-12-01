<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ParsesRentang;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RiwayatTransaksiController extends Controller
{
    use ParsesRentang;

    public function index(Request $request): View
    {
        [$dari, $sampai] = $this->rentang($request);

        $kasirId = (int) $request->query('kasir_id');
        $metode = (string) $request->query('metode');
        $cari = trim((string) $request->query('q'));

        $transaksis = Transaksi::query()
            ->with(['pesanan.meja', 'kasir'])
            ->whereBetween('waktu_bayar', [$dari, $sampai])
            ->when($kasirId > 0, fn ($q) => $q->where('kasir_id', $kasirId))
            ->when(in_array($metode, ['Tunai', 'Qris'], true), fn ($q) => $q->where('metode_bayar', $metode))
            ->when($cari !== '', fn ($q) => $q->whereHas('pesanan', fn ($p) => $p
                ->where('kode_pesanan', 'like', "%{$cari}%")
                ->orWhere('nama_pelanggan', 'like', "%{$cari}%")))
            ->latest('waktu_bayar')
            ->paginate(15)
            ->withQueryString();

        return view('riwayat.index', [
            'transaksis' => $transaksis,
            'kasirs'     => User::withTrashed()->where('role', 'kasir')->orderBy('name')->get(),
            'dari'       => $dari,
            'sampai'     => $sampai,
            'kasirId'    => $kasirId,
            'metode'     => $metode,
            'cari'       => $cari,
        ]);
    }

    /** Potongan HTML untuk modal "Detail Transaksi" (dimuat via fetch). */
    public function show(Transaksi $transaksi): View
    {
        $transaksi->load(['pesanan.details.menu', 'pesanan.meja', 'kasir']);

        return view('riwayat.detail', compact('transaksi'));
    }
}
