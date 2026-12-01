@extends('layouts.app')
@section('title', 'Sub Kategori Menu')
@section('heading', 'Manajemen Sub Kategori Menu')
@section('subheading', 'Pengelompokan menu di dalam kategori, misalnya Aneka Nasi dan Aneka Mie.')
@section('actions')<a href="{{ route('sub-kategori-menu.create') }}" class="btn-primary">+ Tambah</a>@endsection

@section('content')
    <form method="GET" class="card mb-4 flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-[200px] flex-1">
            <label for="q" class="label">Cari sub kategori</label>
            <input id="q" name="q" value="{{ $q }}" class="input" placeholder="Nama sub kategori atau kategori...">
        </div>
        <button type="submit" class="btn-primary">Cari</button>
        <a href="{{ route('sub-kategori-menu.index') }}" class="btn-secondary">Reset</a>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr><th class="th">Nama Sub Kategori</th><th class="th">Kategori Induk</th><th class="th text-right">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($subs as $s)
                        <tr>
                            <td class="td font-medium">{{ $s->nama_sub_kategori }}</td>
                            <td class="td text-gray-500">{{ $s->kategori?->nama_kategori ?? '-' }}</td>
                            <td class="td text-right">
                                <a href="{{ route('sub-kategori-menu.edit', $s) }}" class="btn-secondary btn-sm">Edit</a>
                                @include('partials.hapus', ['aksi' => route('sub-kategori-menu.destroy', $s), 'label' => 'sub kategori ' . $s->nama_sub_kategori])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="td text-center text-gray-400">Belum ada sub kategori menu.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($subs->hasPages())
            <div class="border-t border-gray-100 px-4 py-3">{{ $subs->links() }}</div>
        @endif
    </div>
@endsection
