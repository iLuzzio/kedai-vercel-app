@extends('layouts.app')
@section('title', 'Riwayat Transaksi')
@section('heading', 'Riwayat Transaksi Hari Ini')
@section('subheading', 'Transaksi yang Anda proses pada ' . now()->translatedFormat('d F Y') . '.')

@section('content')
    <form method="GET" class="card mb-4 flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-[220px] flex-1">
            <label for="q" class="label">Cari Transaksi</label>
            <input id="q" name="q" value="{{ $cari }}" class="input" placeholder="Kode pesanan atau nama pelanggan...">
        </div>
        <button type="submit" class="btn-primary">Cari</button>
        <a href="{{ route('kasir.riwayat') }}" class="btn-secondary">Reset</a>
    </form>

    <div class="grid gap-4 lg:grid-cols-5">
        <div class="card overflow-hidden lg:col-span-3">
            <h3 class="border-b border-gray-100 px-5 py-3 text-sm font-semibold text-gray-700">Daftar Transaksi ({{ $transaksis->count() }})</h3>
            <div class="max-h-[60vh] divide-y divide-gray-50 overflow-y-auto">
                @forelse ($transaksis as $t)
                    <a href="{{ route('kasir.riwayat', ['pilih' => $t->id, 'q' => $cari]) }}"
                       class="flex items-center justify-between gap-3 px-5 py-3 hover:bg-gray-50 {{ $terpilih?->id === $t->id ? 'bg-orange-50' : '' }}">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold">{{ $t->pesanan?->kode_pesanan }}</p>
                            <p class="truncate text-xs text-gray-500">{{ $t->pesanan?->nama_pelanggan }} · {{ $t->waktu_bayar->format('H:i') }}</p>
                        </div>
                        <span class="shrink-0 text-sm font-semibold">@rupiah($t->total_bayar)</span>
                    </a>
                @empty
                    <p class="p-8 text-center text-sm text-gray-400">Belum ada transaksi hari ini.</p>
                @endforelse
            </div>
        </div>

        <div class="card p-5 lg:col-span-2">
            <h3 class="mb-3 text-sm font-semibold text-gray-700">Detail Transaksi</h3>
            @if ($terpilih)
                <p class="flex items-center gap-2 text-xs text-gray-500">{{ $terpilih->pesanan?->kode_pesanan }} @if ($terpilih->pesanan) @include('partials.jenis-pesanan', ['jenis' => $terpilih->pesanan->jenis_pesanan]) @endif</p>
                <div class="my-3 divide-y divide-gray-100 border-y border-gray-100">
                    @foreach ($terpilih->pesanan?->details ?? [] as $d)
                        <div class="flex items-start justify-between gap-3 py-2 text-sm">
                            <div>
                                <p class="font-medium">{{ $d->menu?->nama_menu ?? 'Menu dihapus' }}</p>
                                <p class="text-xs text-gray-500">{{ $d->jumlah }} x @rupiah($d->harga_satuan)</p>
                            </div>
                            <span>@rupiah($d->subtotal)</span>
                        </div>
                    @endforeach
                </div>
                <dl class="space-y-1 text-sm">
                    <div class="flex justify-between text-base font-bold"><dt>TOTAL</dt><dd>@rupiah($terpilih->total_bayar)</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Metode</dt><dd>{{ $terpilih->metode_bayar }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Kembalian</dt><dd>@rupiah($terpilih->uang_kembalian)</dd></div>
                </dl>
                <a href="{{ route('struk', $terpilih->pesanan_id) }}" target="_blank" class="btn-primary mt-4 w-full">Cetak Ulang Struk</a>
            @else
                <p class="py-10 text-center text-sm text-gray-400">Pilih salah satu transaksi untuk melihat rinciannya.</p>
            @endif
        </div>
    </div>
@endsection
