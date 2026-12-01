@extends('layouts.app')
@section('title', 'Menu')
@section('heading', 'Manajemen Menu')
@section('subheading', 'Kelola seluruh menu makanan dan minuman.')
@section('actions')
    <a href="{{ route('menu.create') }}" class="btn-primary">+ Tambah</a>
@endsection

@section('content')
    <form method="GET" class="card mb-4 flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-[200px] flex-1">
            <label for="q" class="label">Cari menu</label>
            <input id="q" name="q" value="{{ $q }}" class="input" placeholder="Nama menu...">
        </div>
        <button type="submit" class="btn-primary">Cari</button>
        <a href="{{ route('menu.index') }}" class="btn-secondary">Reset</a>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="th">Gambar</th>
                        <th class="th">Nama Menu</th>
                        <th class="th">Kategori</th>
                        <th class="th">Harga</th>
                        <th class="th">Stok</th>
                        <th class="th">Status</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($menus as $m)
                        <tr>
                            <td class="td">
                                @if ($m->gambar_url)
                                    <img src="{{ $m->gambar_url }}" alt="{{ $m->nama_menu }}"
                                        class="h-11 w-11 rounded-lg object-cover">
                                @else
                                    <div
                                        class="flex h-11 w-11 items-center justify-center rounded-lg bg-gray-100 text-gray-400">
                                        <x-heroicon-o-photo class="h-5 w-5" /></div>
                                @endif
                            </td>
                            <td class="td font-medium">
                                {{ $m->nama_menu }}
                                @if ($m->populer === 'Ya')
                                    <span
                                        class="ml-1 inline-flex items-center gap-0.5 rounded-full bg-orange-100 px-2 py-0.5 text-[11px] font-semibold text-orange-700"><x-heroicon-s-star
                                            class="h-3 w-3" />Populer</span>
                                @endif
                            </td>
                            <td class="td text-gray-500">
                                {{ $m->subKategori?->kategori?->nama_kategori ?? '-' }}
                                <span class="block text-xs text-gray-400">{{ $m->subKategori?->nama_sub_kategori }}</span>
                            </td>
                            <td class="td">@rupiah($m->harga)</td>
                            <td class="td">{{ $m->stok }}</td>
                            <td class="td">
                                <span
                                    class="rounded-full px-2 py-0.5 text-xs font-medium {{ $m->status === 'Tersedia' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">{{ $m->status }}</span>
                            </td>
                            <td class="td text-right">
                                <a href="{{ route('menu.edit', $m) }}" class="btn-secondary btn-sm">Edit</a>
                                @include('partials.hapus', [
                                    'aksi' => route('menu.destroy', $m),
                                    'label' => 'menu ' . $m->nama_menu,
                                ])
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="td text-center text-gray-400">Data menu tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($menus->hasPages())
            <div class="border-t border-gray-100 px-4 py-3">{{ $menus->links() }}</div>
        @endif
    </div>
@endsection
