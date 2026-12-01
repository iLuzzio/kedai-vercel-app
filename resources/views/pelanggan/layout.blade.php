<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>@yield('title', 'Pesan') · {{ config('pos.nama') }}</title>
    @stack('head')
</head>
<body class="bg-gray-50 pb-20 antialiased">
    <header class="sticky top-0 z-20 border-b border-gray-100 bg-white px-4 py-3 text-center shadow-sm">
        <div class="mx-auto flex max-w-md items-center justify-center gap-2">
            <img src="{{ asset('images/ikon-kedai-la-rassa.png') }}" alt="" class="h-8 w-8">
            <div>
                <p class="text-sm font-bold leading-tight">Pesan dari Meja {{ $meja->nomor_meja }}</p>
                <p class="text-[11px] text-gray-500">Selamat datang di {{ config('pos.nama') }}</p>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-md px-4 py-4">
        @include('partials.flash')
        @yield('content')
    </main>

    <nav class="fixed inset-x-0 bottom-0 z-20 border-t border-gray-200 bg-white">
        <div class="mx-auto flex max-w-md">
            <a href="{{ route('pelanggan.menu', $meja->qr_code) }}"
               class="flex flex-1 flex-col items-center gap-0.5 py-2 text-[11px] {{ request()->routeIs('pelanggan.menu') ? 'text-orange-600' : 'text-gray-500' }}">
                <x-heroicon-o-home class="h-6 w-6" />Beranda
            </a>
            <a href="{{ route('pelanggan.pesanan', $meja->qr_code) }}"
               class="relative flex flex-1 flex-col items-center gap-0.5 py-2 text-[11px] {{ request()->routeIs('pelanggan.pesanan', 'pelanggan.status') ? 'text-orange-600' : 'text-gray-500' }}">
                <x-heroicon-o-document-text class="h-6 w-6" />Pesanan Saya
                <span id="badge-keranjang" class="absolute right-6 top-1 hidden h-4 min-w-4 rounded-full bg-red-500 px-1 text-[10px] font-bold leading-4 text-white"></span>
            </a>
        </div>
    </nav>

    <script>
        // Keranjang disimpan di perangkat pelanggan, dipisah per meja.
        const Keranjang = {
            kunci: 'keranjang_{{ $meja->qr_code }}',
            kunciRiwayat: 'riwayat_{{ $meja->qr_code }}',
            ambil() { try { return JSON.parse(localStorage.getItem(this.kunci)) || []; } catch (e) { return []; } },
            simpan(isi) { try { localStorage.setItem(this.kunci, JSON.stringify(isi)); } catch (e) {} this.perbaruiBadge(); },
            kosongkan() { try { localStorage.removeItem(this.kunci); } catch (e) {} this.perbaruiBadge(); },
            riwayat() { try { return JSON.parse(localStorage.getItem(this.kunciRiwayat)) || []; } catch (e) { return []; } },
            catatRiwayat(kode) {
                const r = this.riwayat().filter(k => k !== kode);
                r.unshift(kode);
                try { localStorage.setItem(this.kunciRiwayat, JSON.stringify(r.slice(0, 20))); } catch (e) {}
            },
            jumlah() { return this.ambil().reduce((t, i) => t + i.jumlah, 0); },
            perbaruiBadge() {
                const b = document.getElementById('badge-keranjang');
                if (!b) return;
                const n = this.jumlah();
                b.textContent = n;
                b.classList.toggle('hidden', n === 0);
            },
        };
        document.addEventListener('DOMContentLoaded', () => Keranjang.perbaruiBadge());
    </script>
    @stack('scripts')
</body>
</html>
