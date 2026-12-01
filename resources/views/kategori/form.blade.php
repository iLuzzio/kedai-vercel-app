@extends('layouts.app')
@php $baru = ! $kategori->exists; @endphp
@section('title', $baru ? 'Tambah Kategori' : 'Edit Kategori')
@section('heading', $baru ? 'Tambah Kategori Menu Baru' : 'Edit Kategori Menu')

@section('content')
    <form method="POST" action="{{ $baru ? route('kategori-menu.store') : route('kategori-menu.update', $kategori) }}" class="card max-w-xl space-y-4 p-6">
        @csrf
        @unless ($baru) @method('PUT') @endunless
        <div>
            <label for="nama_kategori" class="label">Nama Kategori</label>
            <input id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" required autofocus class="input" placeholder="Contoh: Makanan">
        </div>
        <div class="flex gap-2 pt-2">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('kategori-menu.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
@endsection
