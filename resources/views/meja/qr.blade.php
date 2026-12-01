<!DOCTYPE html>
<html lang="id">

<head>
    @include('partials.head')
    <title>QR Code Meja {{ $meja->nomor_meja }}</title>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body class="bg-gray-100 p-6 antialiased">
    <div class="mx-auto max-w-sm rounded-2xl border-2 border-dashed border-gray-300 bg-white p-8 text-center">
        <p class="text-xs font-semibold uppercase tracking-widest text-orange-500">{{ config('pos.nama') }}</p>
        <h1 class="mt-1 text-3xl font-black">MEJA {{ $meja->nomor_meja }}</h1>
        <p class="mt-2 text-sm text-gray-500">Pindai untuk melihat menu dan memesan langsung dari meja Anda</p>

        <img src="https://api.qrserver.com/v1/create-qr-code/?size=320x320&data={{ urlencode($meja->url_pesan) }}"
            alt="QR Code meja {{ $meja->nomor_meja }}" class="mx-auto my-5 h-56 w-56">

        <p class="break-all text-[11px] text-gray-400">{{ $meja->url_pesan }}</p>
        <p class="mt-4 text-xs text-gray-500">Pembayaran dilakukan di kasir setelah pesanan siap.</p>
    </div>

    <div class="no-print mt-6 flex justify-center gap-2">
        <button onclick="window.print()" class="btn-primary">Cetak</button>
        @include('partials.salin-link', ['url' => $meja->url_pesan, 'kelas' => 'btn-secondary'])
        <a href="{{ route('meja.index') }}" class="btn-secondary">Kembali</a>
    </div>
</body>

</html>
