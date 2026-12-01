<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>Login · {{ config('pos.nama') }}</title>
</head>
<body class="flex min-h-screen items-center justify-center bg-gradient-to-br from-orange-50 to-orange-100 p-4 antialiased">
<div class="w-full max-w-sm">
    <div class="mb-6 text-center">
        <img src="{{ asset('images/ikon-kedai-la-rassa.png') }}" alt="" class="mx-auto mb-3 h-16 w-16">
        <h1 class="text-xl font-bold text-gray-800">{{ config('pos.nama') }}</h1>
        <p class="text-sm text-gray-500">Sistem Point of Sale</p>
    </div>

    <form method="POST" action="{{ route('login.proses') }}" class="card space-y-4 p-6">
        @csrf
        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">{{ $errors->first() }}</div>
        @endif

        <div>
            <label for="username" class="label">Username</label>
            <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus autocomplete="username" class="input">
        </div>
        <div>
            <label for="password" class="label">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password" class="input">
        </div>
        <label class="flex items-center gap-2 text-sm text-gray-600">
            <input type="checkbox" name="remember" value="1" class="rounded border-gray-300"> Ingat saya
        </label>
        <button type="submit" class="btn-primary w-full">Masuk</button>
    </form>
</div>
</body>
</html>
