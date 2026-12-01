<?php

namespace App\Services;

use App\Exceptions\PesananException;
use App\Models\Meja;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Seluruh aturan bisnis pesanan & pembayaran dikumpulkan di sini supaya
 * dipakai sama persis oleh pemesanan QR Code (pelanggan) maupun transaksi langsung (kasir).
 */
class PesananService
{

    /**
     * Membuat pesanan baru: validasi stok, hitung total, kurangi stok, tandai meja terpakai.
     *
     * @param  array<int, array{menu_id: int|string, jumlah: int|string}>  $items
     */
    public function buat(
        array $items,
        ?int $mejaId,
        string $namaPelanggan,
        string $sumber,
        string $status,
        ?string $catatan = null,
        string $jenisPesanan = 'Makan di Sini'
    ): Pesanan {
        $gabungan = $this->gabungkan($items);

        if ($gabungan === []) {
            throw new PesananException('Pilih minimal satu menu.');
        }

        return DB::transaction(function () use ($gabungan, $mejaId, $namaPelanggan, $sumber, $status, $catatan, $jenisPesanan) {
            $menus = Menu::whereIn('id', array_keys($gabungan))->lockForUpdate()->get()->keyBy('id');

            $subTotal = 0.0;
            $baris = [];

            foreach ($gabungan as $menuId => $jumlah) {
                /** @var Menu|null $menu */
                $menu = $menus->get($menuId);

                if (! $menu) {
                    throw new PesananException('Salah satu menu tidak ditemukan atau sudah dihapus.');
                }
                if ($menu->status !== 'Tersedia' || $menu->stok <= 0) {
                    throw new PesananException("Menu {$menu->nama_menu} sedang habis.");
                }
                if ($menu->stok < $jumlah) {
                    throw new PesananException("Stok {$menu->nama_menu} tidak mencukupi (tersisa {$menu->stok}).");
                }

                $subtotalBaris = $menu->harga * $jumlah;
                $subTotal += $subtotalBaris;
                $baris[] = [$menu, $jumlah, $subtotalBaris];
            }


            $pesanan = Pesanan::create([
                'meja_id'        => $mejaId,
                'nama_pelanggan' => $namaPelanggan,
                'kode_pesanan'   => $this->kodeBaru(),
                'status'         => $status,
                'sumber'         => $sumber,
                'jenis_pesanan'  => $jenisPesanan,
                'catatan'        => $catatan,
                'sub_total'      => $subTotal,
                'total_akhir'    => $subTotal, // tanpa PPN: total = jumlah harga menu
                'waktu_pesan'    => now(),
            ]);

            foreach ($baris as [$menu, $jumlah, $subtotalBaris]) {
                $pesanan->details()->create([
                    'menu_id'      => $menu->id,
                    'jumlah'       => $jumlah,
                    'harga_satuan' => $menu->harga,
                    'subtotal'     => $subtotalBaris,
                ]);

                $menu->stok -= $jumlah;
                if ($menu->stok <= 0) {
                    $menu->stok = 0;
                    $menu->status = 'Habis';
                }
                $menu->save();
            }

            // Takeaway tidak menempati meja (meja_id tetap disimpan untuk pesanan QR agar status bisa dilacak)
            if ($mejaId && $jenisPesanan === 'Makan di Sini') {
                Meja::whereKey($mejaId)->update(['status' => 'Digunakan']);
            }

            return $pesanan->load(['details.menu', 'meja']);
        });
    }

    /** Mengubah status pesanan, hanya bila status saat ini sesuai yang diharapkan. */
    public function ubahStatus(Pesanan $pesanan, string $dari, string $ke): Pesanan
    {
        return DB::transaction(function () use ($pesanan, $dari, $ke) {
            $pesanan = Pesanan::whereKey($pesanan->id)->lockForUpdate()->firstOrFail();

            if ($pesanan->status !== $dari) {
                throw new PesananException("Status pesanan saat ini \"{$pesanan->status}\", tidak dapat diubah ke \"{$ke}\".");
            }

            $pesanan->update(['status' => $ke]);

            return $pesanan;
        });
    }

    /** Membatalkan pesanan aktif, mengembalikan stok menu, dan membebaskan meja. */
    public function batalkan(Pesanan $pesanan): Pesanan
    {
        return DB::transaction(function () use ($pesanan) {
            $pesanan = Pesanan::whereKey($pesanan->id)->lockForUpdate()->firstOrFail();

            if (! in_array($pesanan->status, Pesanan::STATUS_AKTIF, true)) {
                throw new PesananException('Pesanan ini sudah selesai atau dibatalkan sehingga tidak dapat dibatalkan.');
            }

            foreach ($pesanan->details as $detail) {
                $menu = Menu::withTrashed()->lockForUpdate()->find($detail->menu_id);
                if ($menu) {
                    $stokSebelum = $menu->stok;
                    $menu->stok += $detail->jumlah;
                    if ($stokSebelum === 0 && $menu->status === 'Habis') {
                        $menu->status = 'Tersedia';
                    }
                    $menu->save();
                }
            }

            $pesanan->update(['status' => 'Dibatalkan']);
            $this->bebaskanMeja($pesanan->meja_id);

            return $pesanan;
        });
    }

    /** Mencatat pembayaran: membuat transaksi, menyelesaikan pesanan, membebaskan meja. */
    public function bayar(
        Pesanan $pesanan,
        User $kasir,
        string $metode,
        ?float $uangDiterima,
        ?string $keterangan = null
    ): Transaksi {
        return DB::transaction(function () use ($pesanan, $kasir, $metode, $uangDiterima, $keterangan) {
            $pesanan = Pesanan::whereKey($pesanan->id)->lockForUpdate()->firstOrFail();

            if ($pesanan->transaksi()->exists()) {
                throw new PesananException('Pesanan ini sudah dibayar.');
            }
            if ($pesanan->status !== 'Diproses') {
                throw new PesananException(
                    $pesanan->status === 'Menunggu'
                        ? 'Proses pesanan terlebih dahulu sebelum menerima pembayaran.'
                        : "Pesanan berstatus \"{$pesanan->status}\" tidak dapat dibayar."
                );
            }

            $total = (float) $pesanan->total_akhir;

            if ($metode === 'Tunai') {
                $diterima = (float) $uangDiterima;
                if ($diterima < $total) {
                    throw new PesananException('Uang yang diterima kurang dari total pembayaran.');
                }
            } else {
                $diterima = $total; // QRIS dibayar pas
            }

            $transaksi = Transaksi::create([
                'pesanan_id'     => $pesanan->id,
                'kasir_id'       => $kasir->id,
                'total_bayar'    => $total,
                'uang_diterima'  => $diterima,
                'uang_kembalian' => max(0, $diterima - $total),
                'metode_bayar'   => $metode,
                'keterangan'     => $keterangan,
                'waktu_bayar'    => now(),
            ]);

            $pesanan->update(['status' => 'Selesai']);
            $this->bebaskanMeja($pesanan->meja_id);

            return $transaksi;
        });
    }

    /** Meja kembali "Kosong" bila tidak ada lagi pesanan aktif di meja tersebut. */
    public function bebaskanMeja(?int $mejaId): void
    {
        if (! $mejaId) {
            return;
        }

        $masihAda = Pesanan::where('meja_id', $mejaId)
            ->where('jenis_pesanan', 'Makan di Sini')
            ->whereIn('status', Pesanan::STATUS_AKTIF)
            ->exists();

        if (! $masihAda) {
            Meja::whereKey($mejaId)->update(['status' => 'Kosong']);
        }
    }

    /**
     * Menggabungkan baris menu yang sama dan membuang jumlah tidak valid.
     *
     * @return array<int, int> [menu_id => jumlah]
     */
    private function gabungkan(array $items): array
    {
        $hasil = [];

        foreach ($items as $item) {
            $id = (int) ($item['menu_id'] ?? 0);
            $jumlah = (int) ($item['jumlah'] ?? 0);

            if ($id > 0 && $jumlah > 0) {
                $hasil[$id] = ($hasil[$id] ?? 0) + $jumlah;
            }
        }

        return $hasil;
    }

    /** Kode unik per hari, contoh PSN2611300001. Dijaga juga oleh unique index di database. */
    private function kodeBaru(): string
    {
        $awalan = config('pos.kode_prefix').now()->format('ymd');

        $terakhir = Pesanan::withTrashed()
            ->where('kode_pesanan', 'like', $awalan.'%')
            ->max('kode_pesanan');

        $urut = $terakhir ? ((int) substr($terakhir, strlen($awalan))) + 1 : 1;

        return $awalan.str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }
}
