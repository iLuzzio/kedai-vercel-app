@extends('layouts.app')
@php $baru = ! $menu->exists; @endphp
@section('title', $baru ? 'Tambah Menu' : 'Edit Menu')
@section('heading', $baru ? 'Tambah Menu Baru' : 'Edit Menu')
@section('subheading', 'Isi detail makanan atau minuman.')

@section('content')
    <form method="POST" action="{{ $baru ? route('menu.store') : route('menu.update', $menu) }}" enctype="multipart/form-data" class="card max-w-3xl space-y-4 p-6">
        @csrf
        @unless ($baru) @method('PUT') @endunless

        <div>
            <label for="nama_menu" class="label">Nama Menu</label>
            <input id="nama_menu" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu) }}" required autofocus class="input" placeholder="Contoh: Nasi Goreng Spesial">
        </div>

        <div>
            <label for="sub_kategori_id" class="label">Kategori / Sub Kategori</label>
            <select id="sub_kategori_id" name="sub_kategori_id" required class="input">
                <option value="">— Pilih Sub Kategori —</option>
                @foreach ($kategoris as $k)
                    <optgroup label="{{ $k->nama_kategori }}">
                        @foreach ($k->subKategoris as $s)
                            <option value="{{ $s->id }}" @selected((int) old('sub_kategori_id', $menu->sub_kategori_id) === $s->id)>{{ $s->nama_sub_kategori }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="harga" class="label">Harga (Rp)</label>
                <input id="harga" name="harga" type="number" min="0" step="500" value="{{ old('harga', (int) $menu->harga) }}" required class="input">
            </div>
            <div>
                <label for="stok" class="label">Stok</label>
                <input id="stok" name="stok" type="number" min="0" value="{{ old('stok', $menu->stok ?? 0) }}" required class="input">
                <p class="mt-1 text-xs text-gray-500">Stok 0 otomatis berstatus Habis.</p>
            </div>
        </div>

        <div>
            <label for="deskripsi" class="label">Deskripsi (opsional)</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="input" placeholder="Deskripsi singkat menu...">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
        </div>

        <div>
            <label for="gambar" class="label">Gambar Menu (opsional, maks. 2 MB)</label>
            <input id="gambar" name="gambar" type="file" accept="image/*" class="input">
            @if ($menu->gambar_url)
                <img src="{{ $menu->gambar_url }}" alt="Gambar saat ini" class="mt-2 h-24 w-24 rounded-lg object-cover">
            @endif
        </div>

        <div>
            <label for="status" class="label">Status</label>
            <select id="status" name="status" required class="input">
                @foreach (['Tersedia', 'Habis'] as $s)
                    <option value="{{ $s }}" @selected(old('status', $menu->status) === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="populer" class="label">Populer</label>
            <select id="populer" name="populer" required class="input">
                @foreach (['Ya', 'Tidak'] as $p)
                    <option value="{{ $p }}" @selected(old('populer', $menu->populer ?? 'Tidak') === $p)>{{ $p }}</option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-gray-500">Menu populer ditampilkan paling atas saat pemesanan.</p>
        </div>

        <div class="flex gap-2 pt-2">
            <button type="submit" class="btn-primary">Simpan Menu</button>
            <a href="{{ route('menu.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
@endsection
