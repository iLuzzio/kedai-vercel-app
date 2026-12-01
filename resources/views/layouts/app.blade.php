<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>@yield('title', 'Dashboard') · {{ config('pos.nama') }}</title>
    @stack('head')
</head>
<body class="bg-gray-50 text-gray-800 antialiased">
<div x-data="{ sidebar: false }" class="min-h-screen lg:flex">
    @include('partials.sidebar')

    <div class="min-w-0 flex-1">
        <header class="flex items-center gap-3 border-b border-gray-200 bg-white px-4 py-3 lg:hidden">
            <button type="button" @click="sidebar = true" class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm" aria-label="Buka menu"><x-heroicon-o-bars-3 class="h-5 w-5" /></button>
            <img src="{{ asset('images/ikon-kedai-la-rassa.png') }}" alt="" class="h-7 w-7">
            <span class="text-sm font-bold">{{ config('pos.nama') }}</span>
        </header>

        <main class="p-4 lg:p-8">
            <div class="mb-6 flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold">@yield('heading')</h1>
                    @hasSection('subheading')
                        <p class="mt-0.5 text-sm text-gray-500">@yield('subheading')</p>
                    @endif
                </div>
                <div class="flex flex-wrap items-center gap-2">@yield('actions')</div>
            </div>

            @include('partials.flash')
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
