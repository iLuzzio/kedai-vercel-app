<?php

namespace App\Http\Controllers\Kasir;

use App\Exceptions\PesananException;
use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use App\Models\Meja;
use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Transaksi Baru: kasir mencatat pesanan langsung dari pelanggan yang datang ke kasir. */
class TransaksiController extends Controller
{
    public function baru(Request $request): View
    {
        $mejaDipilih = (int) $request->query('meja');

        $katalog = KategoriMenu::with(['subKategoris.menus' => fn ($q) => $q->urutPopuler()])
            ->orderBy('id')
            ->get()
            ->map(fn ($k) => [
                'id'   => $k->id,
                'nama' => $k->nama_kategori,
                'subs' => $k->subKategoris->map(fn ($s) => [
                    'id'    => $s->id,
                    'nama'  => $s->nama_sub_kategori,
                    'menus' => $s->menus->map(fn ($m) => [
                        'id'     => $m->id,
                        'nama'   => $m->nama_menu,
                        'harga'  => $m->harga,
                        'stok'   => $m->stok,
                        'habis'  => ! $m->bisa_dipesan,
                        'populer' => $m->populer === 'Ya',
                        'gambar' => $m->gambar_url,
                    ])->values(),
                ])->values(),
            ])->values();

        return view('kasir.transaksi-baru', [
            'katalog'     => $katalog,
            'mejas'       => Meja::where('status', 'Kosong')->orWhere('id', $mejaDipilih)->orderBy('nomor_meja')->get(),
            'mejaDipilih' => $mejaDipilih,
        ]);
    }

    public function store(Request $request, PesananService $service): RedirectResponse
    {
        $aksi = $request->input('aksi', 'simpan');

        $aturan = [
            'aksi'              => ['required', Rule::in(['simpan', 'cetak', 'bayar'])],
            'nama_pelanggan'    => ['nullable', 'string', 'max:50'],
            'jenis_pesanan'     => ['required', Rule::in(Pesanan::JENIS)],
            'meja_id'           => ['nullable', 'integer', 'exists:mejas,id'],
            'catatan'           => ['nullable', 'string', 'max:100'],
            'items'             => ['required', 'array', 'min:1'],
            'items.*.menu_id'   => ['required', 'integer', 'exists:menus,id'],
            'items.*.jumlah'    => ['required', 'integer', 'min:1', 'max:99'],
        ];

        if ($aksi === 'bayar') {
            $aturan['metode_bayar'] = ['required', Rule::in(['Tunai', 'Qris'])];
            $aturan['uang_diterima'] = ['nullable', 'numeric', 'min:0'];
        }

        $data = $request->validate($aturan);

        try {
            // Satu transaksi database: bila pembayaran gagal, pesanan ikut dibatalkan.
            $pesanan = DB::transaction(function () use ($service, $data, $request, $aksi) {
                $pesanan = $service->buat(
                    $data['items'],
                    // Takeaway dari kasir tidak memakai meja
                    $data['jenis_pesanan'] === 'Makan di Sini' && isset($data['meja_id']) ? (int) $data['meja_id'] : null,
                    $data['nama_pelanggan'] ?: 'Pelanggan',
                    'Kasir',
                    'Diproses',
                    $data['catatan'] ?? null,
                    $data['jenis_pesanan']
                );

                if ($aksi === 'bayar') {
                    $service->bayar(
                        $pesanan,
                        $request->user(),
                        $data['metode_bayar'],
                        isset($data['uang_diterima']) ? (float) $data['uang_diterima'] : null,
                        $pesanan->catatan
                    );
                }

                return $pesanan;
            });
        } catch (PesananException $e) {
            return back()->withInput()->withErrors(['items' => $e->getMessage()]);
        }

        return match ($aksi) {
            'simpan' => redirect()->route('kasir.pesanan.index', ['pilih' => $pesanan->id, 'status' => 'semua'])
                ->with('success', "Pesanan {$pesanan->kode_pesanan} disimpan."),
            default  => redirect()->route('struk', ['pesanan' => $pesanan->id, 'print' => 1])
                ->with('success', $aksi === 'bayar' ? 'Pembayaran berhasil dicatat.' : "Pesanan {$pesanan->kode_pesanan} disimpan."),
        };
    }
}
