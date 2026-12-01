@extends('layouts.app')
@php $baru = ! $sub->exists; @endphp
@section('title', $baru ? 'Tambah Sub Kategori' : 'Edit Sub Kategori')
@section('heading', $baru ? 'Tambah Sub Kategori Baru' : 'Edit Sub Kategori')

@section('content')
    <form method="POST" action="{{ $baru ? route('sub-kategori-menu.store') : route('sub-kategori-menu.update', $sub) }}" class="card max-w-xl space-y-4 p-6">
        @csrf
        @unless ($baru) @method('PUT') @endunless

        <div>
            <label for="nama_sub_kategori" class="label">Nama Sub Kategori</label>
            <input id="nama_sub_kategori" name="nama_sub_kategori" value="{{ old('nama_sub_kategori', $sub->nama_sub_kategori) }}" required autofocus class="input" placeholder="Contoh: Aneka Nasi">
        </div>
        <div>
            <label for="kategori_menu_id" class="label">Kategori Induk</label>
            <select id="kategori_menu_id" name="kategori_menu_id" required class="input">
                <option value="">— Pilih Kategori —</option>
                @foreach ($kategoris as $k)
                    <option value="{{ $k->id }}" @selected((int) old('kategori_menu_id', $sub->kategori_menu_id) === $k->id)>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-2 pt-2">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('sub-kategori-menu.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
@endsection
