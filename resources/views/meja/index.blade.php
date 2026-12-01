@extends('layouts.app')
@section('title', 'Meja')
@section('heading', 'Manajemen Meja dan QR Code')
@section('subheading', 'Setiap meja memiliki QR Code unik untuk pemesanan mandiri oleh pelanggan.')
@section('actions')
    <a href="{{ route('meja.create') }}" class="btn-primary">+ Tambah</a>
@endsection

@section('content')
    <form method="GET" class="card mb-4 flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-[200px] flex-1">
            <label for="q" class="label">Cari meja</label>
            <input id="q" name="q" value="{{ $q }}" class="input" placeholder="Nomor meja atau status...">
        </div>
        <button type="submit" class="btn-primary">Cari</button>
        <a href="{{ route('meja.index') }}" class="btn-secondary">Reset</a>
    </form>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse ($mejas as $meja)
            <div class="card flex flex-col items-center p-5 text-center">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&data={{ urlencode($meja->url_pesan) }}"
                     alt="QR Code meja {{ $meja->nomor_meja }}" class="h-28 w-28 rounded-lg border border-gray-100" loading="lazy">
                <p class="mt-3 text-lg font-bold">{{ $meja->nomor_meja }}</p>
                <span class="mt-1 rounded-full px-2 py-0.5 text-xs font-medium {{ $meja->status === 'Kosong' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $meja->status }}</span>

                <div class="mt-4 flex flex-wrap justify-center gap-1.5">
                    <a href="{{ route('meja.qr', $meja) }}" target="_blank" class="btn-secondary btn-sm">Cetak QR</a>
                    @include('partials.salin-link', ['url' => $meja->url_pesan])
                    <a href="{{ route('meja.edit', $meja) }}" class="btn-secondary btn-sm">Edit</a>
                    @include('partials.hapus', ['aksi' => route('meja.destroy', $meja), 'label' => 'meja ' . $meja->nomor_meja])
                </div>
            </div>
        @empty
            <div class="card col-span-full p-8 text-center text-sm text-gray-400">Belum ada data meja.</div>
        @endforelse
    </div>

    @if ($mejas->hasPages())
        <div class="mt-4">{{ $mejas->links() }}</div>
    @endif
@endsection
