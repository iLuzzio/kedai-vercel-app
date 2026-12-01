@extends('pelanggan.layout')
@section('title', 'Status Pesanan')

@section('content')
<div x-data="statusPesanan()">
    <div class="card p-5 text-center">
        <p class="text-sm font-bold">Status Pesanan Anda</p>
        <p class="mt-1 text-xs text-gray-500">Kode Pesanan</p>
        <p class="text-xl font-black tracking-wider">{{ $pesanan->kode_pesanan }}</p>
        <div class="mt-1">@include('partials.jenis-pesanan', ['jenis' => $pesanan->jenis_pesanan])</div>

        <span class="mt-3 inline-block rounded-full px-4 py-1.5 text-sm font-semibold {{ $pesanan->warna_status }}" x-text="status">{{ $pesanan->status }}</span>

        <div class="mt-4 divide-y divide-gray-100 border-y border-gray-100 text-left">
            @foreach ($pesanan->details as $d)
                <div class="flex items-start justify-between gap-3 py-2 text-sm">
                    <span>{{ $d->jumlah }}x {{ $d->menu?->nama_menu ?? 'Menu dihapus' }}</span>
                    <span class="shrink-0">@rupiah($d->subtotal)</span>
                </div>
            @endforeach
        </div>

        <dl class="mt-3 space-y-1 text-left text-sm">
            <div class="flex justify-between text-lg font-bold"><dt>TOTAL</dt><dd>@rupiah($pesanan->total_akhir)</dd></div>
        </dl>

        @if ($pesanan->catatan)
            <p class="mt-3 rounded-lg bg-yellow-50 px-3 py-2 text-left text-xs text-yellow-800">Catatan: {{ $pesanan->catatan }}</p>
        @endif

        <p class="mt-4 rounded-lg bg-orange-50 px-3 py-2 text-xs text-orange-800">
            Tunjukkan halaman ini kepada kasir saat melakukan pembayaran.
        </p>

        <div class="mt-4 space-y-2">
            @if ($pesanan->status === 'Menunggu')
                <form method="POST" action="{{ route('pelanggan.batal', ['token' => $meja->qr_code, 'kode' => $pesanan->kode_pesanan]) }}"
                      onsubmit="return confirm('Batalkan pesanan ini?')">
                    @csrf
                    <button class="btn-danger w-full">Batalkan Pesanan</button>
                </form>
            @endif
            <a href="{{ route('pelanggan.menu', $meja->qr_code) }}" class="btn-secondary w-full">Buat Pesanan Baru</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function statusPesanan() {
        return {
            status: @json($pesanan->status),

            init() {
                @if (request()->boolean('baru'))
                    // Pesanan baru terkirim: kosongkan keranjang dan catat kodenya di perangkat
                    Keranjang.kosongkan();
                    Keranjang.catatRiwayat(@json($pesanan->kode_pesanan));
                    history.replaceState(null, '', window.location.pathname);
                @endif

                // Periksa perubahan status dari kasir setiap 15 detik
                setInterval(() => this.periksa(), 15000);
            },
            periksa() {
                fetch('{{ route('pelanggan.status.data', ['token' => $meja->qr_code, 'kode' => $pesanan->kode_pesanan]) }}')
                    .then(r => r.json())
                    .then(d => { if (d.status !== this.status) window.location.reload(); })
                    .catch(() => {});
            },
        };
    }
</script>
@endpush
