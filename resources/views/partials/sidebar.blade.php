@php
    $u = auth()->user();

    // [label, nama route, ikon, pola route untuk penanda menu aktif]
    $menuPerRole = [
        'admin' => [
            [null, [['Dashboard', 'dashboard', 'home', 'dashboard']]],
            ['Manajemen Data', [
                ['Pengguna', 'pengguna.index', 'user', 'pengguna.*'],
                ['Meja', 'meja.index', 'squares-2x2', 'meja.*'],
                ['Kategori Menu', 'kategori-menu.index', 'folder', 'kategori-menu.*'],
                ['Sub Kategori Menu', 'sub-kategori-menu.index', 'folder-open', 'sub-kategori-menu.*'],
                ['Menu', 'menu.index', 'book-open', 'menu.*'],
            ]],
            ['Penjualan', [
                ['Laporan Penjualan', 'laporan.index', 'chart-bar', 'laporan.*'],
                ['Riwayat Transaksi', 'riwayat-transaksi.index', 'document-text', 'riwayat-transaksi.*'],
            ]],
        ],
        'kasir' => [
            [null, [['Dashboard', 'dashboard', 'home', 'dashboard']]],
            ['Operasional', [
                ['Papan Meja', 'kasir.meja', 'squares-2x2', 'kasir.meja'],
                ['Pesanan Masuk', 'kasir.pesanan.index', 'bell', 'kasir.pesanan.*'],
                ['Transaksi Baru', 'kasir.transaksi.baru', 'plus-circle', 'kasir.transaksi.*'],
                ['Riwayat Transaksi', 'kasir.riwayat', 'document-text', 'kasir.riwayat'],
            ]],
        ],
    ];
    $grup = $menuPerRole[$u->role] ?? [];
@endphp

{{-- Latar gelap saat sidebar terbuka di layar kecil --}}
<div x-show="sidebar" x-cloak @click="sidebar = false" class="fixed inset-0 z-30 bg-black/40 lg:hidden"></div>

<aside :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
       class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col border-r border-gray-200 bg-white transition-transform lg:static lg:translate-x-0">
    <a href="{{ route('dashboard') }}" class="block bg-gray-900 px-5 py-4">
        <img src="{{ asset('images/logo-kedai-la-rassa.png') }}" alt="{{ config('pos.nama') }}" class="h-auto w-full" width="900" height="233">
    </a>

    <div class="border-b border-gray-100 px-5 py-3">
        <p class="text-sm font-semibold">{{ $u->name }}</p>
        <p class="text-xs text-gray-500">{{ $u->labelRole() }}</p>
    </div>

    <nav class="flex-1 space-y-4 overflow-y-auto px-3 py-4">
        @foreach ($grup as [$judul, $items])
            <div>
                @if ($judul)
                    <p class="mb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-gray-400">{{ $judul }}</p>
                @endif
                @foreach ($items as [$nama, $rute, $ikon, $pola])
                    <a href="{{ route($rute) }}"
                       class="mb-0.5 flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs($pola) ? 'bg-orange-50 text-orange-700' : 'text-gray-600 hover:bg-gray-100' }}">
                        @svg('heroicon-o-' . $ikon, 'h-5 w-5 shrink-0'){{ $nama }}
                    </a>
                @endforeach
            </div>
        @endforeach

    </nav>

    <form method="POST" action="{{ route('logout') }}" class="border-t border-gray-100 p-3">
        @csrf
        <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100">
            <x-heroicon-o-arrow-right-start-on-rectangle class="h-5 w-5 shrink-0" />Logout
        </button>
    </form>
</aside>
