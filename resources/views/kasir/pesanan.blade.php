@extends('layouts.app')
@section('title', 'Pesanan Masuk')
@section('heading', 'Papan Pesanan Masuk')
@section('subheading', 'Antrean pesanan dari QR Code pelanggan maupun input kasir.')

@section('actions')
    @if ($jumlahMenunggu > 0)
        <span class="rounded-full bg-yellow-100 px-3 py-1.5 text-sm font-semibold text-yellow-800">{{ $jumlahMenunggu }} pesanan menunggu</span>
    @endif
    <a href="{{ route('kasir.transaksi.baru') }}" class="btn-primary">+ Transaksi Baru</a>
@endsection

@push('head')
    {{-- Halaman disegarkan berkala agar pesanan QR baru muncul tanpa perlu klik --}}
    <meta http-equiv="refresh" content="30">
@endpush

@section('content')
    <form method="GET" class="card mb-4 flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-[220px] flex-1">
            <label for="q" class="label">Cari Pesanan</label>
            <input id="q" name="q" value="{{ $cari }}" class="input" placeholder="Kode pesanan atau nama pelanggan...">
        </div>
        <div>
            <label for="status" class="label">Filter Status</label>
            <select id="status" name="status" class="input">
                <option value="aktif" @selected($filter === 'aktif')>Pesanan Aktif</option>
                <option value="selesai" @selected($filter === 'selesai')>Selesai / Dibatalkan (hari ini)</option>
                <option value="semua" @selected($filter === 'semua')>Semua (hari ini)</option>
            </select>
        </div>
        <button type="submit" class="btn-primary">Terapkan</button>
    </form>

    <div class="grid gap-4 lg:grid-cols-5">
        {{-- Daftar pesanan --}}
        <div class="card overflow-hidden lg:col-span-3">
            <h3 class="border-b border-gray-100 px-5 py-3 text-sm font-semibold text-gray-700">Daftar Pesanan ({{ $pesanans->count() }})</h3>
            <div class="max-h-[65vh] divide-y divide-gray-50 overflow-y-auto">
                @forelse ($pesanans as $p)
                    <a href="{{ route('kasir.pesanan.index', ['pilih' => $p->id, 'status' => $filter, 'q' => $cari]) }}"
                       class="block px-5 py-3 hover:bg-gray-50 {{ $terpilih?->id === $p->id ? 'bg-orange-50' : '' }}">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="flex flex-wrap items-center gap-1.5 text-sm font-bold">{{ $p->meja?->nomor_meja ?? 'Tanpa Meja' }} @include('partials.jenis-pesanan', ['jenis' => $p->jenis_pesanan])</p>
                                <p class="truncate text-xs text-gray-500">{{ $p->kode_pesanan }} · {{ $p->nama_pelanggan }}</p>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="text-xs text-gray-500">{{ $p->waktu_pesan->format('H:i') }}</p>
                                <span class="mt-1 inline-block rounded-full px-2 py-0.5 text-[11px] font-medium {{ $p->warna_status }}">{{ $p->status }}</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <p class="p-10 text-center text-sm text-gray-400">Tidak ada pesanan pada filter ini.</p>
                @endforelse
            </div>
        </div>

        {{-- Detail pesanan terpilih --}}
        <div class="card p-5 lg:col-span-2">
            <h3 class="mb-3 text-sm font-semibold text-gray-700">Detail Pesanan</h3>

            @if (! $terpilih)
                <p class="py-10 text-center text-sm text-gray-400">Pilih salah satu pesanan untuk melihat rinciannya.</p>
            @else
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-bold">{{ $terpilih->meja?->nomor_meja ?? 'Tanpa Meja' }} · {{ $terpilih->nama_pelanggan }}</p>
                        <div class="my-1">@include('partials.jenis-pesanan', ['jenis' => $terpilih->jenis_pesanan])</div>
                        <p class="text-xs text-gray-500">{{ $terpilih->kode_pesanan }} · {{ $terpilih->sumber === 'QR' ? 'Pesanan QR Code' : 'Input kasir' }}</p>
                    </div>
                    <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $terpilih->warna_status }}">{{ $terpilih->status }}</span>
                </div>

                <div class="my-3 divide-y divide-gray-100 border-y border-gray-100">
                    @foreach ($terpilih->details as $d)
                        <div class="flex items-start justify-between gap-3 py-2 text-sm">
                            <div>
                                <p class="font-medium">{{ $d->menu?->nama_menu ?? 'Menu dihapus' }}</p>
                                <p class="text-xs text-gray-500">{{ $d->jumlah }} x @rupiah($d->harga_satuan)</p>
                            </div>
                            <span>@rupiah($d->subtotal)</span>
                        </div>
                    @endforeach
                </div>

                @if ($terpilih->catatan)
                    <p class="mb-3 rounded-lg bg-yellow-50 px-3 py-2 text-xs text-yellow-800">Catatan: {{ $terpilih->catatan }}</p>
                @endif

                <dl class="space-y-1 text-sm">
                    <div class="flex justify-between border-t border-gray-100 pt-1 text-lg font-bold"><dt>TOTAL</dt><dd>@rupiah($terpilih->total_akhir)</dd></div>
                </dl>

                {{-- Aksi sesuai status pesanan --}}
                <div class="mt-4 space-y-2">
                    @if ($terpilih->status === 'Menunggu')
                        <form method="POST" action="{{ route('kasir.pesanan.proses', $terpilih) }}">@csrf
                            <button class="btn-primary w-full">Proses Pesanan</button>
                        </form>
                    @endif

                    @if ($terpilih->status === 'Diproses')
                        <div x-data="{ metode: 'Tunai', uang: 0, total: {{ (int) $terpilih->total_akhir }} }" class="rounded-lg border border-gray-200 p-3">
                            <form method="POST" action="{{ route('kasir.pesanan.bayar', $terpilih) }}" class="space-y-2">
                                @csrf
                                <div>
                                    <label class="label" for="metode_bayar_{{ $terpilih->id }}">Metode Pembayaran</label>
                                    <select id="metode_bayar_{{ $terpilih->id }}" name="metode_bayar" x-model="metode" class="input">
                                        <option value="Tunai">Tunai</option>
                                        <option value="Qris">QRIS</option>
                                    </select>
                                </div>
                                <div x-show="metode === 'Tunai'">
                                    <label class="label" for="uang_diterima_{{ $terpilih->id }}">Uang Diterima (Rp)</label>
                                    <input id="uang_diterima_{{ $terpilih->id }}" name="uang_diterima" type="number" min="0" step="1000" x-model.number="uang" class="input">
                                    <p class="mt-1 text-xs" :class="uang - total >= 0 ? 'text-gray-500' : 'text-red-600'"
                                       x-text="uang - total >= 0 ? 'Kembalian: Rp ' + (uang - total).toLocaleString('id-ID') : 'Uang kurang Rp ' + (total - uang).toLocaleString('id-ID')"></p>
                                </div>
                                <button class="btn-success w-full">Terima Pembayaran</button>
                            </form>
                        </div>
                    @endif

                    <div class="flex gap-2">
                        <a href="{{ route('struk', $terpilih) }}" target="_blank" class="btn-secondary flex-1">Cetak Struk</a>
                    </div>

                    @if (in_array($terpilih->status, App\Models\Pesanan::STATUS_AKTIF, true))
                        <form method="POST" action="{{ route('kasir.pesanan.batal', $terpilih) }}"
                              onsubmit="return confirm('Batalkan pesanan {{ $terpilih->kode_pesanan }}? Stok menu akan dikembalikan.')">
                            @csrf
                            <button class="btn-danger w-full">Batalkan Pesanan</button>
                        </form>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection
