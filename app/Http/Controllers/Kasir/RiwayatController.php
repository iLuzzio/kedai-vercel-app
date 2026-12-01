<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Riwayat transaksi milik kasir pada hari ini. */
class RiwayatController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $cari = trim((string) $request->query('q'));

        $transaksis = Transaksi::query()
            ->with(['pesanan.details.menu', 'pesanan.meja'])
            ->where('kasir_id', $user->id)
            ->where('waktu_bayar', '>=', today())
            ->when($cari !== '', fn ($q) => $q->whereHas('pesanan', fn ($p) => $p
                ->where('kode_pesanan', 'like', "%{$cari}%")
                ->orWhere('nama_pelanggan', 'like', "%{$cari}%")))
            ->latest('waktu_bayar')
            ->get();

        $terpilih = $request->filled('pilih')
            ? $transaksis->firstWhere('id', (int) $request->query('pilih'))
            : null;
        $terpilih ??= $transaksis->first();

        return view('kasir.riwayat', compact('transaksis', 'terpilih', 'cari'));
    }
}
