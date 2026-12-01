@extends('layouts.app')
@php $baru = ! $meja->exists; @endphp
@section('title', $baru ? 'Tambah Meja' : 'Edit Meja')
@section('heading', $baru ? 'Tambah Meja Baru' : 'Edit Meja')
@section('subheading', $baru ? 'QR Code meja dibuat otomatis setelah data disimpan.' : 'Ubah nomor atau status meja.')

@section('content')
    <form method="POST" action="{{ $baru ? route('meja.store') : route('meja.update', $meja) }}" class="card max-w-xl space-y-4 p-6">
        @csrf
        @unless ($baru) @method('PUT') @endunless

        <div>
            <label for="nomor_meja" class="label">Nomor Meja</label>
            <input id="nomor_meja" name="nomor_meja" value="{{ old('nomor_meja', $meja->nomor_meja) }}" required autofocus class="input" placeholder="Contoh: M01">
        </div>

        @unless ($baru)
            <div>
                <label for="status" class="label">Status</label>
                <select id="status" name="status" required class="input">
                    @foreach (['Kosong', 'Digunakan'] as $s)
                        <option value="{{ $s }}" @selected(old('status', $meja->status) === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
        @endunless

        <div class="flex gap-2 pt-2">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('meja.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
@endsection
