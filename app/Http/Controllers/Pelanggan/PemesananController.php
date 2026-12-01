<?php

namespace App\Http\Controllers\Pelanggan;

use App\Exceptions\PesananException;
use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use App\Models\Meja;
use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Halaman pelanggan setelah memindai QR Code meja (tanpa login).
 * Setiap alamat memuat token unik meja: /m/{token}
 */
class PemesananController extends Controller
{
    public function __construct(private PesananService $service)
    {
    }

    /** Halaman utama: menu per kategori & sub kategori, pencarian, modal detail. */
    public function menu(string $token): View
    {
        $meja = $this->meja($token);

        $katalog = KategoriMenu::with(['subKategoris.menus' => fn ($q) => $q->urutPopuler()])
            ->orderBy('id')
            ->get()
            ->map(fn ($k) => [
                'id'   => $k->id,
                'nama' => $k->nama_kategori,
                'subs' => $k->subKategoris
                    ->filter(fn ($s) => $s->menus->isNotEmpty())
                    ->map(fn ($s) => [
                        'id'    => $s->id,
                        'nama'  => $s->nama_sub_kategori,
                        'menus' => $s->menus->map(fn ($m) => [
                            'id'        => $m->id,
                            'nama'      => $m->nama_menu,
                            'deskripsi' => $m->deskripsi,
                            'harga'     => $m->harga,
                            'stok'      => $m->stok,
                            'habis'     => ! $m->bisa_dipesan,
                            'populer'   => $m->populer === 'Ya',
                            'gambar'    => $m->gambar_url,
                        ])->values(),
                    ])->values(),
            ])
            ->filter(fn ($k) => $k['subs']->isNotEmpty())
            ->values();

        return view('pelanggan.menu', compact('meja', 'katalog'));
    }

    /** "Pesanan Saya": isi keranjang (disimpan di perangkat) + riwayat pesanan. */
    public function pesanan(string $token): View
    {
        return view('pelanggan.pesanan', ['meja' => $this->meja($token)]);
    }

    /** Konfirmasi pesanan: kirim ke sistem (status Menunggu) lalu tampilkan status. */
    public function simpan(Request $request, string $token): RedirectResponse
    {
        $meja = $this->meja($token);

        $data = $request->validate([
            'nama_pelanggan'  => ['required', 'string', 'max:50'],
            'jenis_pesanan'   => ['required', Rule::in(Pesanan::JENIS)],
            'catatan'         => ['nullable', 'string', 'max:100'],
            'items'           => ['required', 'array', 'min:1', 'max:50'],
            'items.*.menu_id' => ['required', 'integer', 'exists:menus,id'],
            'items.*.jumlah'  => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        try {
            $pesanan = $this->service->buat($data['items'], $meja->id, $data['nama_pelanggan'], 'QR', 'Menunggu', $data['catatan'] ?? null, $data['jenis_pesanan']);
        } catch (PesananException $e) {
            return back()->withInput()->withErrors(['items' => $e->getMessage()]);
        }

        return redirect()->route('pelanggan.status', ['token' => $token, 'kode' => $pesanan->kode_pesanan, 'baru' => 1]);
    }

    /** Status pesanan = bukti pesanan digital yang ditunjukkan ke kasir saat membayar. */
    public function status(string $token, string $kode): View
    {
        $meja = $this->meja($token);
        $pesanan = $this->cariPesanan($meja, $kode)->load('details.menu');

        return view('pelanggan.status', [
            'meja'    => $meja,
            'pesanan' => $pesanan,
        ]);
    }

    /** Dipanggil berkala oleh halaman status untuk mendeteksi perubahan status. */
    public function statusData(string $token, string $kode): JsonResponse
    {
        $pesanan = $this->cariPesanan($this->meja($token), $kode);

        return response()->json(['status' => $pesanan->status]);
    }

    public function batal(string $token, string $kode): RedirectResponse
    {
        $pesanan = $this->cariPesanan($this->meja($token), $kode);

        if ($pesanan->status !== 'Menunggu') {
            return back()->withErrors(['aksi' => 'Pesanan sudah diproses kasir sehingga tidak dapat dibatalkan. Silakan hubungi kasir.']);
        }

        try {
            $this->service->batalkan($pesanan);
        } catch (PesananException $e) {
            return back()->withErrors(['aksi' => $e->getMessage()]);
        }

        return redirect()->route('pelanggan.status', ['token' => $token, 'kode' => $kode]);
    }

    /** Riwayat pesanan di perangkat ini: ?kode[]=...&kode[]=... (kode disimpan di browser pelanggan). */
    public function riwayat(Request $request, string $token): JsonResponse
    {
        $meja = $this->meja($token);

        $kodes = collect((array) $request->query('kode'))
            ->filter(fn ($k) => is_string($k) && $k !== '')
            ->take(20)
            ->all();

        $data = Pesanan::where('meja_id', $meja->id)
            ->whereIn('kode_pesanan', $kodes)
            ->orderByDesc('waktu_pesan')
            ->get()
            ->map(fn ($p) => [
                'kode'   => $p->kode_pesanan,
                'status' => $p->status,
                'total'  => $p->total_akhir,
                'waktu'  => $p->waktu_pesan->translatedFormat('d M, H:i'),
                'warna'  => $p->warna_status,
            ]);

        return response()->json($data);
    }

    private function meja(string $token): Meja
    {
        return Meja::where('qr_code', $token)->firstOrFail();
    }

    private function cariPesanan(Meja $meja, string $kode): Pesanan
    {
        return Pesanan::where('meja_id', $meja->id)->where('kode_pesanan', $kode)->firstOrFail();
    }
}
