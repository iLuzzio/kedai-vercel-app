@extends('layouts.app')
@section('title', 'Kategori Menu')
@section('heading', 'Manajemen Kategori Menu')
@section('subheading', 'Kategori utama menu, misalnya Makanan dan Minuman.')
@section('actions')<a href="{{ route('kategori-menu.create') }}" class="btn-primary">+ Tambah</a>@endsection

@section('content')
    <form method="GET" class="card mb-4 flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-[200px] flex-1">
            <label for="q" class="label">Cari kategori</label>
            <input id="q" name="q" value="{{ $q }}" class="input" placeholder="Nama kategori...">
        </div>
        <button type="submit" class="btn-primary">Cari</button>
        <a href="{{ route('kategori-menu.index') }}" class="btn-secondary">Reset</a>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr><th class="th">Nama Kategori</th><th class="th">Jumlah Sub Kategori</th><th class="th text-right">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($kategoris as $k)
                        <tr>
                            <td class="td font-medium">{{ $k->nama_kategori }}</td>
                            <td class="td text-gray-500">{{ $k->sub_kategoris_count }}</td>
                            <td class="td text-right">
                                <a href="{{ route('kategori-menu.edit', $k) }}" class="btn-secondary btn-sm">Edit</a>
                                @include('partials.hapus', ['aksi' => route('kategori-menu.destroy', $k), 'label' => 'kategori ' . $k->nama_kategori])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="td text-center text-gray-400">Belum ada kategori menu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($kategoris->hasPages())
            <div class="border-t border-gray-100 px-4 py-3">{{ $kategoris->links() }}</div>
        @endif
    </div>
@endsection
