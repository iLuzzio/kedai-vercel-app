{{-- Potongan HTML untuk modal detail transaksi --}}
<div class="space-y-4 p-5">
    <div class="space-y-1 text-sm">
        <div class="flex justify-between"><span class="text-gray-500">Kode Pesanan</span><span class="font-semibold">{{ $transaksi->pesanan?->kode_pesanan ?? '-' }}</span></div>
        <div class="flex justify-between"><span class="text-gray-500">Pelanggan</span><span>{{ $transaksi->pesanan?->nama_pelanggan ?? '-' }}</span></div>
        <div class="flex justify-between"><span class="text-gray-500">Meja</span><span>{{ $transaksi->pesanan?->meja?->nomor_meja ?? 'Tanpa meja' }}</span></div>
        <div class="flex justify-between"><span class="text-gray-500">Jenis Pesanan</span><span>{{ $transaksi->pesanan?->jenis_pesanan ?? '-' }}</span></div>
        <div class="flex justify-between"><span class="text-gray-500">Kasir</span><span>{{ $transaksi->kasir?->name ?? '-' }}</span></div>
        <div class="flex justify-between"><span class="text-gray-500">Waktu Bayar</span><span>{{ $transaksi->waktu_bayar->translatedFormat('d M Y, H:i') }}</span></div>
    </div>

    <div class="divide-y divide-gray-100 border-y border-gray-100">
        @foreach ($transaksi->pesanan?->details ?? [] as $d)
            <div class="flex items-start justify-between gap-3 py-2 text-sm">
                <div>
                    <p class="font-medium">{{ $d->menu?->nama_menu ?? 'Menu dihapus' }}</p>
                    <p class="text-xs text-gray-500">{{ $d->jumlah }} x @rupiah($d->harga_satuan)</p>
                </div>
                <span class="shrink-0">@rupiah($d->subtotal)</span>
            </div>
        @endforeach
    </div>

    <div class="space-y-1 text-sm">
        <div class="flex justify-between border-t border-gray-100 pt-1 text-base font-bold"><span>TOTAL</span><span>@rupiah($transaksi->total_bayar)</span></div>
        <div class="flex justify-between"><span class="text-gray-500">Metode Bayar</span><span>{{ $transaksi->metode_bayar }}</span></div>
        <div class="flex justify-between"><span class="text-gray-500">Uang Diterima</span><span>@rupiah($transaksi->uang_diterima)</span></div>
        <div class="flex justify-between"><span class="text-gray-500">Kembalian</span><span>@rupiah($transaksi->uang_kembalian)</span></div>
    </div>

    <a href="{{ route('struk', $transaksi->pesanan_id) }}" target="_blank" class="btn-primary w-full">Cetak Struk</a>
</div>
