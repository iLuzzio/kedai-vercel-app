@extends('layouts.app')
@section('title', 'Papan Meja')
@section('heading', 'Papan Meja')
@section('subheading', 'Hijau berarti meja kosong, merah berarti sedang digunakan.')

@section('content')
    <div class="mb-4 flex gap-4 text-sm text-gray-600">
        <span class="flex items-center gap-2"><span class="h-3 w-3 rounded-full bg-green-500"></span> Kosong</span>
        <span class="flex items-center gap-2"><span class="h-3 w-3 rounded-full bg-red-500"></span> Digunakan</span>
    </div>

    <div class="grid gap-4 grid-cols-2 sm:grid-cols-3 lg:grid-cols-5">
        @forelse ($mejas as $meja)
            @php $terisi = $meja->status === 'Digunakan'; @endphp
            <a href="{{ $terisi ? route('kasir.pesanan.index', ['meja' => $meja->id, 'status' => 'aktif']) : route('kasir.transaksi.baru', ['meja' => $meja->id]) }}"
               class="rounded-xl border-2 p-5 text-center transition hover:shadow-md {{ $terisi ? 'border-red-200 bg-red-50' : 'border-green-200 bg-green-50' }}">
                <x-heroicon-o-squares-2x2 class="mx-auto h-7 w-7 text-gray-600" />
                <p class="mt-1 text-lg font-bold">{{ $meja->nomor_meja }}</p>
                <p class="text-xs {{ $terisi ? 'text-red-600' : 'text-green-700' }}">{{ $meja->status }}</p>
                @if ($terisi)
                    <p class="mt-1 text-[11px] text-gray-500">{{ $meja->pesanansAktif->count() }} pesanan aktif</p>
                @else
                    <p class="mt-1 text-[11px] text-gray-500">Klik untuk pesanan baru</p>
                @endif
            </a>
        @empty
            <div class="card col-span-full p-8 text-center text-sm text-gray-400">Belum ada meja yang terdaftar. Hubungi admin.</div>
        @endforelse
    </div>
@endsection
