<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Pesanan;
use App\Models\Transaksi;
use App\Models\User;
use App\Services\LaporanService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /** Pesanan yang masih perlu ditangani kasir. */
    private const STATUS_AKTIF = ['Menunggu', 'Diproses'];

    public function __invoke(Request $request, LaporanService $laporan): View
    {
        $user = $request->user();

        return match ($user->role) {
            'admin' => $this->admin($laporan),
            default => $this->kasir($user),
        };
    }

    private function admin(LaporanService $laporan): View
    {
        $hariIni = now();

        return view('dashboard.admin', [
            'ringkasan'     => $laporan->ringkasan($hariIni, $hariIni),
            'pesananAktif'  => Pesanan::whereIn('status', self::STATUS_AKTIF)->count(),
            'mejaTerisi'    => Meja::where('status', 'Digunakan')->count(),
            'totalMeja'     => Meja::count(),
            'tren'          => $laporan->tren(now()->subDays(6), $hariIni),
            'menuTerlaris'  => $laporan->menuTerlaris(now()->subDays(6), $hariIni),
            'terbaru'       => Transaksi::with(['pesanan', 'kasir'])->latest('waktu_bayar')->limit(5)->get(),
        ]);
    }

    private function kasir(User $user): View
    {
        $hariIni = Transaksi::where('kasir_id', $user->id)->where('waktu_bayar', '>=', today());

        $berlangsung = Pesanan::query()
            ->with(['meja', 'details'])
            ->whereIn('status', self::STATUS_AKTIF)
            ->orderBy('waktu_pesan')
            ->get();

        return view('dashboard.kasir', [
            'pendapatan'   => (float) (clone $hariIni)->sum('total_bayar'),
            'jumlah'       => (clone $hariIni)->count(),
            'pesananAktif' => $berlangsung->count(),
            'berlangsung'  => $berlangsung,
            'terakhir'     => (clone $hariIni)->with('pesanan')->latest('waktu_bayar')->limit(10)->get(),
        ]);
    }
}
