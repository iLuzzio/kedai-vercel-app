@extends('layouts.app')
@section('title', 'Dashboard')
@section('heading', 'Selamat Datang, ' . auth()->user()->name)
@section('subheading', 'Ringkasan aktivitas rumah makan hari ini, ' . now()->translatedFormat('d F Y'))

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @include('partials.stat', ['label' => 'Pendapatan Hari Ini', 'nilai' => 'Rp ' . number_format($ringkasan['pendapatan'], 0, ',', '.'), 'ikon' => 'banknotes', 'warna' => 'orange'])
        @include('partials.stat', ['label' => 'Transaksi Hari Ini', 'nilai' => $ringkasan['transaksi'], 'ikon' => 'document-text', 'warna' => 'green'])
        @include('partials.stat', ['label' => 'Pesanan Aktif', 'nilai' => $pesananAktif, 'ikon' => 'bell', 'warna' => 'blue'])
        @include('partials.stat', ['label' => 'Meja Terisi', 'nilai' => $mejaTerisi . ' / ' . $totalMeja, 'ikon' => 'squares-2x2', 'warna' => 'red'])
    </div>

    <div class="mt-6 grid gap-4 lg:grid-cols-3">
        <div class="lg:col-span-2">
            @include('partials.grafik', ['labels' => $tren['labels'], 'data' => $tren['data'], 'judul' => 'Tren Penjualan (7 Hari Terakhir)'])
        </div>

        <div class="card p-5">
            <h3 class="mb-4 text-sm font-semibold text-gray-700">Menu Terlaris</h3>
            @forelse ($menuTerlaris as $i => $m)
                <div class="flex items-center gap-3 border-b border-gray-50 py-2 last:border-0">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold">{{ $i + 1 }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium">{{ $m->nama_menu }}</p>
                        <p class="text-xs text-gray-500">{{ $m->kategori }}</p>
                    </div>
                    <span class="shrink-0 text-sm font-semibold text-gray-600">{{ $m->jumlah_terjual }}x</span>
                </div>
            @empty
                <p class="py-8 text-center text-sm text-gray-400">Belum ada penjualan.</p>
            @endforelse
        </div>
    </div>

    <div class="card mt-6 overflow-hidden">
        <h3 class="border-b border-gray-100 px-5 py-4 text-sm font-semibold text-gray-700">5 Transaksi Terbaru</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr><th class="th">Kode Pesanan</th><th class="th">Kasir</th><th class="th">Total</th><th class="th">Waktu</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($terbaru as $t)
                        <tr>
                            <td class="td font-medium">{{ $t->pesanan?->kode_pesanan ?? '-' }}</td>
                            <td class="td">{{ $t->kasir?->name ?? '-' }}</td>
                            <td class="td">@rupiah($t->total_bayar)</td>
                            <td class="td text-gray-500">{{ $t->waktu_bayar->translatedFormat('d M Y, H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="td text-center text-gray-400">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
