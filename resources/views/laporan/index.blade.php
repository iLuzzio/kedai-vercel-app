@extends('layouts.app')
@section('title', 'Laporan Penjualan')
@section('heading', 'Laporan Penjualan')
@section('subheading', 'Analisis performa penjualan dalam rentang waktu tertentu.')

@section('actions')
    <a href="{{ route('laporan.export', request()->query()) }}" class="btn-primary">Export Excel</a>
@endsection

@section('content')
    <form method="GET" class="card mb-6 flex flex-wrap items-end gap-3 p-4">
        <div>
            <label for="dari" class="label">Tanggal Mulai</label>
            <input id="dari" name="dari" type="date" value="{{ $dari->toDateString() }}" class="input">
        </div>
        <div>
            <label for="sampai" class="label">Tanggal Selesai</label>
            <input id="sampai" name="sampai" type="date" value="{{ $sampai->toDateString() }}" class="input">
        </div>
        <button type="submit" class="btn-primary">Terapkan Filter</button>
        <a href="{{ route('laporan.index') }}" class="btn-secondary">Reset</a>
    </form>

    <div class="grid gap-4 sm:grid-cols-3">
        @include('partials.stat', [
            'label' => 'Total Pendapatan',
            'nilai' => 'Rp ' . number_format($ringkasan['pendapatan'], 0, ',', '.'),
            'ikon' => 'banknotes',
            'warna' => 'orange',
        ])
        @include('partials.stat', [
            'label' => 'Jumlah Transaksi',
            'nilai' => $ringkasan['transaksi'],
            'ikon' => 'document-text',
            'warna' => 'green',
        ])
        @include('partials.stat', [
            'label' => 'Rata-rata per Transaksi',
            'nilai' => 'Rp ' . number_format($ringkasan['rata_rata'], 0, ',', '.'),
            'ikon' => 'chart-bar',
            'warna' => 'blue',
        ])
    </div>

    <div class="mt-6">
        @include('partials.grafik', [
            'labels' => $tren['labels'],
            'data' => $tren['data'],
            'judul' => 'Grafik Tren Penjualan',
        ])
    </div>

    <div class="card mt-6 overflow-hidden">
        <h3 class="border-b border-gray-100 px-5 py-4 text-sm font-semibold text-gray-700">Detail Penjualan per Menu</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="th">No</th>
                        <th class="th">Nama Menu</th>
                        <th class="th">Kategori</th>
                        <th class="th text-right">Jumlah Terjual</th>
                        <th class="th text-right">Total Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($perMenu as $i => $m)
                        <tr>
                            <td class="td text-gray-400">{{ $i + 1 }}</td>
                            <td class="td font-medium">{{ $m->nama_menu }}</td>
                            <td class="td text-gray-500">{{ $m->kategori }}</td>
                            <td class="td text-right">{{ $m->jumlah_terjual }}</td>
                            <td class="td text-right">@rupiah($m->total_pendapatan)</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="td text-center text-gray-400">Belum ada penjualan pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($perMenu->isNotEmpty())
                    <tfoot class="bg-gray-50 font-semibold">
                        <tr>
                            <td colspan="3" class="td text-right">Total pendapatan</td>
                            <td class="td text-right">{{ $perMenu->sum('jumlah_terjual') }}</td>
                            <td class="td text-right">@rupiah($ringkasan['pendapatan'])</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
@endsection
