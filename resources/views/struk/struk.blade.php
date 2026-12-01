<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>Struk {{ $pesanan->kode_pesanan }}</title>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff; }
            .struk { box-shadow: none; margin: 0; width: 72mm; }
        }
    </style>
</head>
<body class="bg-gray-100 p-6 antialiased">
<div class="struk mx-auto max-w-xs bg-white p-5 font-mono text-[12px] leading-tight shadow">
    <div class="text-center">
        <p class="text-sm font-bold uppercase">{{ config('pos.nama') }}</p>
        <p class="text-[11px]">{{ config('pos.alamat') }}</p>
    </div>

    <hr class="my-2 border-dashed">

    <p>No : {{ $pesanan->kode_pesanan }}</p>
    <p>Tgl : {{ ($pesanan->transaksi?->waktu_bayar ?? $pesanan->waktu_pesan)->translatedFormat('d/m/Y H:i') }}</p>
    <p>Meja: {{ $pesanan->meja?->nomor_meja ?? '-' }}</p>
    <p>Jenis: {{ $pesanan->jenis_pesanan }}</p>
    <p>Nama: {{ $pesanan->nama_pelanggan }}</p>
    @if ($pesanan->transaksi)
        <p>Kasir: {{ $pesanan->transaksi->kasir?->name }}</p>
    @endif

    <hr class="my-2 border-dashed">

    @foreach ($pesanan->details as $d)
        <div class="mb-1">
            <p>{{ $d->menu?->nama_menu ?? 'Menu dihapus' }}</p>
            <div class="flex justify-between">
                <span>{{ $d->jumlah }} x {{ number_format($d->harga_satuan, 0, ',', '.') }}</span>
                <span>{{ number_format($d->subtotal, 0, ',', '.') }}</span>
            </div>
        </div>
    @endforeach

    <hr class="my-2 border-dashed">

    <div class="flex justify-between text-sm font-bold"><span>TOTAL</span><span>{{ number_format($pesanan->total_akhir, 0, ',', '.') }}</span></div>

    @if ($trx = $pesanan->transaksi)
        <hr class="my-2 border-dashed">
        <div class="flex justify-between"><span>Bayar ({{ $trx->metode_bayar }})</span><span>{{ number_format($trx->uang_diterima, 0, ',', '.') }}</span></div>
        <div class="flex justify-between"><span>Kembali</span><span>{{ number_format($trx->uang_kembalian, 0, ',', '.') }}</span></div>
    @else
        <p class="mt-2 text-center text-[11px]">** BELUM DIBAYAR **</p>
    @endif

    @if ($pesanan->catatan)
        <p class="mt-2 text-[11px]">Catatan: {{ $pesanan->catatan }}</p>
    @endif

    <hr class="my-2 border-dashed">
    <p class="text-center text-[11px]">Terima kasih atas kunjungan Anda</p>
</div>

<div class="no-print mt-5 flex justify-center gap-2">
    <button onclick="window.print()" class="btn-primary">Cetak</button>
    <a href="{{ url()->previous() }}" class="btn-secondary">Kembali</a>
</div>

@if (request()->boolean('print'))
    <script>window.addEventListener('load', () => window.print());</script>
@endif
</body>
</html>
