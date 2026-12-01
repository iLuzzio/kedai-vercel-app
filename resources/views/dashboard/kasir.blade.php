@extends('layouts.app')
@section('title', 'Dashboard')
@section('heading', 'Selamat Bekerja, ' . auth()->user()->name)
@section('subheading', 'Ringkasan transaksi Anda hari ini, ' . now()->translatedFormat('d F Y') . '.')

@section('actions')
    <a href="{{ route('kasir.transaksi.baru') }}" class="btn-primary">+ Transaksi Baru</a>
@endsection

@section('content')
        <div class="grid gap-4 sm:grid-cols-3">
            @include('partials.stat', ['label' => 'Pendapatan Hari Ini', 'nilai' => 'Rp ' . number_format($pendapatan, 0, ',', '.'), 'ikon' => 'banknotes', 'warna' => 'orange'])
            @include('partials.stat', ['label' => 'Transaksi Hari Ini', 'nilai' => $jumlah, 'ikon' => 'document-text', 'warna' => 'green'])
            @include('partials.stat', ['label' => 'Pesanan Aktif', 'nilai' => $pesananAktif, 'ikon' => 'bell', 'warna' => 'blue'])
        </div>

        <div class="card mt-6 overflow-hidden">
            <div class="flex items-center justify-between gap-3 border-b border-gray-100 px-5 py-4">
                <h3 class="text-sm font-semibold text-gray-700">Pesanan Sedang Berlangsung ({{ $berlangsung->count() }})</h3>
                <a href="{{ route('kasir.pesanan.index') }}" class="text-xs font-medium text-orange-600 hover:underline">Lihat Papan Pesanan &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr><th class="th">Meja</th><th class="th">Pelanggan</th><th class="th">Item</th><th class="th">Total</th><th class="th">Waktu Pesan</th><th class="th">Status</th><th class="th"></th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($berlangsung as $p)
                            <tr>
                                <td class="td">
                                    <p class="font-medium">{{ $p->meja?->nomor_meja ?? 'Tanpa Meja' }}</p>
                                    <div class="mt-1">@include('partials.jenis-pesanan', ['jenis' => $p->jenis_pesanan])</div>
                                </td>
                                <td class="td">
                                    <p>{{ $p->nama_pelanggan }}</p>
                                    <p class="text-xs text-gray-500">{{ $p->kode_pesanan }}</p>
                                </td>
                                <td class="td">{{ $p->jumlah_item }}</td>
                                <td class="td">@rupiah($p->total_akhir)</td>
                                <td class="td text-gray-500">
                                    {{ $p->waktu_pesan->format('H:i') }}
                                    <span class="block text-xs">{{ $p->waktu_pesan->diffForHumans() }}</span>
                                </td>
                                <td class="td"><span class="rounded-full px-2 py-0.5 text-[11px] font-medium {{ $p->warna_status }}">{{ $p->status }}</span></td>
                                <td class="td text-right">
                                    <a href="{{ route('kasir.pesanan.index', ['pilih' => $p->id]) }}" class="btn-secondary whitespace-nowrap">Buka</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="td text-center text-gray-400">Tidak ada pesanan yang sedang berlangsung.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card mt-6 overflow-hidden">
            <h3 class="border-b border-gray-100 px-5 py-4 text-sm font-semibold text-gray-700">Transaksi Terakhir Anda</h3>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr><th class="th">Kode Pesanan</th><th class="th">Pelanggan</th><th class="th">Metode</th><th class="th">Total</th><th class="th">Waktu</th></tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($terakhir as $t)
                            <tr>
                                <td class="td font-medium">{{ $t->pesanan?->kode_pesanan ?? '-' }}</td>
                                <td class="td">{{ $t->pesanan?->nama_pelanggan ?? '-' }}</td>
                                <td class="td">{{ $t->metode_bayar }}</td>
                                <td class="td">@rupiah($t->total_bayar)</td>
                                <td class="td text-gray-500">{{ $t->waktu_bayar->format('H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="td text-center text-gray-400">Belum ada transaksi hari ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
@endsection
