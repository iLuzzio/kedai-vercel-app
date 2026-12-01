@extends('layouts.app')
@php $baru = ! $user->exists; @endphp
@section('title', $baru ? 'Tambah Pengguna' : 'Edit Pengguna')
@section('heading', $baru ? 'Tambah Pengguna Baru' : 'Edit Pengguna')
@section('subheading', $baru ? 'Isi data pengguna baru.' : 'Ubah data pengguna ' . $user->name . '.')

@section('content')
    <form method="POST" action="{{ $baru ? route('pengguna.store') : route('pengguna.update', $user) }}" class="card max-w-2xl space-y-4 p-6">
        @csrf
        @unless ($baru) @method('PUT') @endunless

        <div>
            <label for="name" class="label">Nama Lengkap</label>
            <input id="name" name="name" value="{{ old('name', $user->name) }}" required class="input">
        </div>
        <div>
            <label for="username" class="label">Username</label>
            <input id="username" name="username" value="{{ old('username', $user->username) }}" required class="input">
        </div>
        <div>
            <label for="role" class="label">Peran</label>
            <select id="role" name="role" required class="input">
                @foreach (['admin' => 'Admin', 'kasir' => 'Kasir'] as $k => $v)
                    <option value="{{ $k }}" @selected(old('role', $user->role) === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="password" class="label">Password {{ $baru ? '' : '(kosongkan bila tidak diubah)' }}</label>
            <input id="password" name="password" type="password" @required($baru) autocomplete="new-password" class="input">
        </div>
        <div>
            <label for="password_confirmation" class="label">Konfirmasi Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" @required($baru) autocomplete="new-password" class="input">
        </div>

        <div class="flex gap-2 pt-2">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('pengguna.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
@endsection
