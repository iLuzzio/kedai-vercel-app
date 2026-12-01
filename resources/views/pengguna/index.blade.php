@extends('layouts.app')
@section('title', 'Pengguna')
@section('heading', 'Manajemen Pengguna')
@section('subheading', 'Kelola pengguna dengan peran Admin dan Kasir.')

@section('actions')
    <a href="{{ route('pengguna.create') }}" class="btn-primary">+ Tambah</a>
@endsection

@section('content')
    <form method="GET" class="card mb-4 flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-[200px] flex-1">
            <label for="q" class="label">Cari nama atau username</label>
            <input id="q" name="q" value="{{ $q }}" class="input" placeholder="Ketik kata kunci...">
        </div>
        <div>
            <label for="role" class="label">Peran</label>
            <select id="role" name="role" class="input">
                <option value="">Semua Peran</option>
                @foreach (['admin' => 'Admin', 'kasir' => 'Kasir'] as $k => $v)
                    <option value="{{ $k }}" @selected($role === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-primary">Cari</button>
        <a href="{{ route('pengguna.index') }}" class="btn-secondary">Reset</a>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="th">Nama</th><th class="th">Username</th><th class="th">Peran</th>
                        <th class="th text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse ($users as $u)
                        <tr>
                            <td class="td font-medium">{{ $u->name }}</td>
                            <td class="td text-gray-500">{{ $u->username }}</td>
                            <td class="td">
                                <span class="rounded-full px-2 py-0.5 text-xs font-medium
                                    {{ ['admin' => 'bg-blue-100 text-blue-700', 'kasir' => 'bg-green-100 text-green-700'][$u->role] }}">
                                    {{ $u->labelRole() }}
                                </span>
                            </td>
                            <td class="td text-right">
                                <a href="{{ route('pengguna.edit', $u) }}" class="btn-secondary btn-sm">Edit</a>
                                @include('partials.hapus', ['aksi' => route('pengguna.destroy', $u), 'label' => 'pengguna ' . $u->name])
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="td text-center text-gray-400">Data pengguna tidak ditemukan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="border-t border-gray-100 px-4 py-3">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
