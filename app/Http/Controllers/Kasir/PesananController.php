<?php

namespace App\Http\Controllers\Kasir;

use App\Exceptions\PesananException;
use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Papan Pesanan Masuk: antrean pesanan dari QR Code maupun input kasir. */
class PesananController extends Controller
{
    public function __construct(private PesananService $service)
    {
    }

    public function index(Request $request): View
    {
        $cari = trim((string) $request->query('q'));
        $filter = in_array($request->query('status'), ['aktif', 'selesai', 'semua'], true)
            ? $request->query('status')
            : 'aktif';

        $pesanans = Pesanan::query()
            ->with(['meja', 'details.menu', 'transaksi'])
            ->when($filter === 'aktif', fn ($q) => $q->aktif())
            ->when($filter === 'selesai', fn ($q) => $q
                ->whereIn('status', ['Selesai', 'Dibatalkan'])->whereDate('waktu_pesan', today()))
            ->when($filter === 'semua', fn ($q) => $q->where(
                fn ($w) => $w->aktif()->orWhereDate('waktu_pesan', today())
            ))
            ->when($cari !== '', fn ($q) => $q->where(
                fn ($w) => $w->where('kode_pesanan', 'like', "%{$cari}%")->orWhere('nama_pelanggan', 'like', "%{$cari}%")
            ))
            ->orderBy('waktu_pesan', $filter === 'aktif' ? 'asc' : 'desc')
            ->get();

        $terpilih = null;
        if ($request->filled('pilih')) {
            $terpilih = $pesanans->firstWhere('id', (int) $request->query('pilih'));
        } elseif ($request->filled('meja')) {
            $terpilih = $pesanans->firstWhere('meja_id', (int) $request->query('meja'));
        }
        $terpilih ??= $pesanans->first();

        return view('kasir.pesanan', [
            'pesanans'      => $pesanans,
            'terpilih'      => $terpilih,
            'filter'        => $filter,
            'cari'          => $cari,
            'jumlahMenunggu' => $pesanans->where('status', 'Menunggu')->count(),
        ]);
    }

    public function proses(Pesanan $pesanan): RedirectResponse
    {
        return $this->jalankan($pesanan, fn () => $this->service->ubahStatus($pesanan, 'Menunggu', 'Diproses'), 'Pesanan diterima dan sedang diproses.');
    }


    public function batal(Pesanan $pesanan): RedirectResponse
    {
        return $this->jalankan($pesanan, fn () => $this->service->batalkan($pesanan), 'Pesanan dibatalkan.');
    }

    public function bayar(Request $request, Pesanan $pesanan): RedirectResponse
    {
        $data = $request->validate([
            'metode_bayar'  => ['required', Rule::in(['Tunai', 'Qris'])],
            'uang_diterima' => ['nullable', 'numeric', 'min:0'],
        ]);

        try {
            $this->service->bayar(
                $pesanan,
                $request->user(),
                $data['metode_bayar'],
                isset($data['uang_diterima']) ? (float) $data['uang_diterima'] : null,
                $pesanan->catatan
            );
        } catch (PesananException $e) {
            return redirect()->route('kasir.pesanan.index', ['pilih' => $pesanan->id])->withErrors(['aksi' => $e->getMessage()]);
        }

        return redirect()->route('struk', ['pesanan' => $pesanan->id, 'print' => 1])
            ->with('success', 'Pembayaran berhasil dicatat.');
    }

    private function jalankan(Pesanan $pesanan, callable $aksi, string $pesanBerhasil): RedirectResponse
    {
        try {
            $aksi();
        } catch (PesananException $e) {
            return redirect()->route('kasir.pesanan.index', ['pilih' => $pesanan->id])->withErrors(['aksi' => $e->getMessage()]);
        }

        return redirect()->route('kasir.pesanan.index', ['pilih' => $pesanan->id, 'status' => 'semua'])->with('success', $pesanBerhasil);
    }
}
