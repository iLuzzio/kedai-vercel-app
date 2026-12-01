@extends('layouts.app')
@section('title', 'Riwayat Transaksi')
@section('heading', 'Riwayat Transaksi')
@section('subheading', 'Seluruh transaksi yang telah dibayar, lengkap dengan filter dan detailnya.')

@section('content')
<div x-data="{ terbuka: false, isi: '', muat(url) { this.terbuka = true; this.isi = '<p class=\'p-6 text-center text-sm text-gray-400\'>Memuat detail...</p>'; fetch(url).then(r => r.text()).then(t => this.isi = t).catch(() => this.isi = '<p class=\'p-6 text-center text-sm text-red-500\'>Gagal memuat detail transaksi.</p>') } }">

    <form method="GET" class="card mb-4 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5">
        <div>
            <label for="dari" class="label">Tanggal Mulai</label>
            <input id="dari" name="dari" type="date" value="{{ $dari->toDateString() }}" class="input">
        </div>
        <div>
            <label for="sampai" class="label">Tanggal Selesai</label>
            <input id="sampai" name="sampai" type="date" value="{{ $sampai->toDateString() }}" class="input">
        </div>
        <div>
            <label for="kasir_id" class="label">Kasir</label>
            <select id="kasir_id" name="kasir_id" class="input">
                <option value="">Semua Kasir</option>
                @foreach ($kasirs as $k)
                    <option value="{{ $k->id }}" @selected($kasirId === $k->id)>{{ $k->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="metode" class="label">Metode Bayar</label>
            <select id="metode" name="metode" class="input">
                <option value="">Semua Metode</option>
                @foreach (['Tunai', 'Qris'] as $m)
                    <option value="{{ $m }}" @selected($metode === $m)>{{ $m }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="q" class="label">Cari Transaksi</label>
            <input id="q" name="q" value="{{ $cari }}" class="input" placeholder="Kode atau nama...">
        </div>
        <div class="flex items-end gap-2 lg:col-span-5">
            <button type="submit" class="btn-primary">Terapkan Filter</button>
            <a href="{{ route('riwayat-transaksi.index') }}" class="btn-secondary">Reset</a>
        </div>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="th">Kode Pesanan</th><th class="th">Pelanggan</th><th class="th">Kasir</th>
                        <th class="th">Total</th><th class="th">Metode</th><th class="th">Waktu</th><th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($transaksis as $t)
                        <tr>
                            <td class="td font-medium">{{ $t->pesanan?->kode_pesanan ?? '-' }}</td>
                            <td class="td">{{ $t->pesanan?->nama_pelanggan ?? '-' }}</td>
                            <td class="td text-gray-500">{{ $t->kasir?->name ?? '-' }}</td>
                            <td class="td">@rupiah($t->total_bayar)</td>
                            <td class="td">
                                <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $t->metode_bayar === 'Tunai' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">{{ $t->metode_bayar }}</span>
                            </td>
                            <td class="td text-gray-500">{{ $t->waktu_bayar->translatedFormat('d M Y, H:i') }}</td>
                            <td class="td text-right">
                                <button type="button" @click="muat('{{ route('riwayat-transaksi.show', $t) }}')" class="btn-secondary btn-sm">Lihat Detail</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="td text-center text-gray-400">Tidak ada transaksi pada filter ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($transaksis->hasPages())
            <div class="border-t border-gray-100 px-4 py-3">{{ $transaksis->links() }}</div>
        @endif
    </div>

    {{-- Modal Detail Transaksi --}}
    <div x-show="terbuka" x-cloak @keydown.escape.window="terbuka = false" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div @click.outside="terbuka = false" class="max-h-[85vh] w-full max-w-md overflow-y-auto rounded-xl bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-gray-100 px-5 py-3">
                <h3 class="text-sm font-semibold">Detail Transaksi</h3>
                <button type="button" @click="terbuka = false" class="text-gray-400 hover:text-gray-600" aria-label="Tutup"><x-heroicon-o-x-mark class="h-5 w-5" /></button>
            </div>
            <div x-html="isi"></div>
        </div>
    </div>
</div>
@endsection
