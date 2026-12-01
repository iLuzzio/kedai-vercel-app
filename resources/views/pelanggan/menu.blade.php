@extends('pelanggan.layout')
@section('title', 'Menu')

@section('content')
<div x-data="menuPelanggan()">
    <input type="search" x-model="cari" placeholder="Cari menu favorit Anda..." class="input mb-3">

    {{-- Menu populer: bagian tersendiri dari semua kategori (disembunyikan saat mencari) --}}
    <section x-show="!cari.trim() && populer().length > 0" class="mb-5 rounded-2xl bg-gradient-to-br from-orange-500 to-orange-400 p-3 shadow-sm">
        <h2 class="mb-2 flex items-center gap-1.5 px-1 text-sm font-bold text-white">
            <x-heroicon-s-star class="h-4 w-4 text-yellow-200" />Menu Populer
        </h2>
        <div class="-mx-1 flex snap-x gap-3 overflow-x-auto px-1 pb-1">
            <template x-for="m in populer()" :key="'populer-' + m.id">
                <button type="button" @click="buka(m)" :disabled="m.habis"
                        class="w-36 shrink-0 snap-start overflow-hidden rounded-xl bg-white text-left shadow-sm transition disabled:opacity-60">
                    <template x-if="m.gambar">
                        <img :src="m.gambar" :alt="m.nama" class="h-24 w-full object-cover" loading="lazy">
                    </template>
                    <template x-if="!m.gambar">
                        <div class="flex h-24 w-full items-center justify-center bg-orange-50 text-orange-300"><x-heroicon-o-photo class="h-8 w-8" /></div>
                    </template>
                    <div class="p-2.5">
                        <p class="truncate text-sm font-semibold leading-tight" x-text="m.nama"></p>
                        <p class="mt-0.5 text-sm font-bold text-orange-600" x-text="rupiah(m.harga)"></p>
                        <p x-show="m.habis" class="mt-0.5 text-[11px] font-medium text-red-500">Habis</p>
                    </div>
                </button>
            </template>
        </div>
    </section>

    <div class="mb-4 flex gap-2">
        <template x-for="k in katalog" :key="k.id">
            <button type="button" @click="kategoriAktif = k.id"
                    :class="kategoriAktif === k.id ? 'bg-orange-500 text-white' : 'bg-white text-gray-600 border border-gray-200'"
                    class="rounded-full px-4 py-1.5 text-sm font-medium" x-text="k.nama"></button>
        </template>
    </div>

    <template x-for="s in subsTampil()" :key="s.id">
        <section class="mb-5">
            <h2 class="mb-2 text-sm font-bold text-gray-700" x-text="s.nama"></h2>
            <div class="grid grid-cols-2 gap-3">
                <template x-for="m in s.menus" :key="m.id">
                    <button type="button" @click="buka(m)" :disabled="m.habis"
                            class="card overflow-hidden text-left transition disabled:opacity-60">
                        <template x-if="m.gambar">
                            <img :src="m.gambar" :alt="m.nama" class="h-24 w-full object-cover" loading="lazy">
                        </template>
                        <template x-if="!m.gambar">
                            <div class="flex h-24 w-full items-center justify-center bg-orange-50 text-orange-300"><x-heroicon-o-photo class="h-8 w-8" /></div>
                        </template>
                        <div class="p-2.5">
                            <span x-show="m.populer" class="inline-flex items-center gap-0.5 rounded-full bg-orange-100 px-1.5 py-0.5 text-[10px] font-semibold text-orange-700"><x-heroicon-s-star class="h-3 w-3" />Populer</span>
                            <p class="text-sm font-semibold leading-tight" x-text="m.nama"></p>
                            <p class="mt-0.5 text-sm font-bold text-orange-600" x-text="rupiah(m.harga)"></p>
                            <p x-show="m.habis" class="mt-0.5 text-[11px] font-medium text-red-500">Habis</p>
                        </div>
                    </button>
                </template>
            </div>
        </section>
    </template>

    <p x-show="subsTampil().length === 0" class="py-16 text-center text-sm text-gray-400">Menu tidak ditemukan.</p>

    {{-- Modal detail menu --}}
    <div x-show="dipilih" x-cloak @keydown.escape.window="dipilih = null" class="fixed inset-0 z-30 flex items-end justify-center bg-black/50 sm:items-center">
        <div @click.outside="dipilih = null" class="w-full max-w-md rounded-t-2xl bg-white p-5 sm:rounded-2xl">
            <template x-if="dipilih">
                <div>
                    <template x-if="dipilih.gambar">
                        <img :src="dipilih.gambar" :alt="dipilih.nama" class="mb-3 h-44 w-full rounded-xl object-cover">
                    </template>
                    <template x-if="!dipilih.gambar">
                        <div class="mb-3 flex h-44 w-full items-center justify-center rounded-xl bg-orange-50 text-orange-300"><x-heroicon-o-photo class="h-12 w-12" /></div>
                    </template>

                    <h3 class="text-lg font-bold" x-text="dipilih.nama"></h3>
                    <p class="text-base font-semibold text-orange-600" x-text="rupiah(dipilih.harga)"></p>
                    <p class="mt-1 text-sm text-gray-500" x-text="dipilih.deskripsi || 'Tidak ada deskripsi.'"></p>

                    <div class="mt-4 flex items-center justify-center gap-4">
                        <button type="button" @click="jumlah = Math.max(1, jumlah - 1)" class="h-9 w-9 rounded-lg border border-gray-300 text-lg">−</button>
                        <span class="w-8 text-center text-lg font-semibold" x-text="jumlah"></span>
                        <button type="button" @click="jumlah = Math.min(dipilih.stok, jumlah + 1)" class="h-9 w-9 rounded-lg border border-gray-300 text-lg">+</button>
                    </div>
                    <p class="mt-1 text-center text-[11px] text-gray-400" x-text="'Tersisa ' + dipilih.stok + ' porsi'"></p>

                    <button type="button" @click="tambahKeranjang()" class="btn-primary mt-4 w-full">
                        Tambah ke Keranjang · <span x-text="rupiah(dipilih.harga * jumlah)"></span>
                    </button>
                    <button type="button" @click="dipilih = null" class="btn-secondary mt-2 w-full">Tutup</button>
                </div>
            </template>
        </div>
    </div>

    {{-- Pemberitahuan singkat --}}
    <div x-show="notif" x-cloak x-transition
         class="fixed bottom-20 left-1/2 z-40 -translate-x-1/2 rounded-full bg-gray-900 px-4 py-2 text-xs text-white"
         x-text="notif"></div>
</div>
@endsection

@push('scripts')
<script>
    function menuPelanggan() {
        return {
            katalog: @json($katalog),
            kategoriAktif: 0,
            cari: '',
            dipilih: null,
            jumlah: 1,
            notif: '',

            init() { this.kategoriAktif = this.katalog.length ? this.katalog[0].id : 0; },
            populer() {
                return this.katalog.flatMap(k => k.subs).flatMap(s => s.menus).filter(m => m.populer);
            },
            subsTampil() {
                const kata = this.cari.trim().toLowerCase();
                const subs = kata
                    ? this.katalog.flatMap(k => k.subs)
                    : (this.katalog.find(k => k.id === this.kategoriAktif)?.subs ?? []);
                return subs
                    .map(s => ({ ...s, menus: s.menus.filter(m => !kata || m.nama.toLowerCase().includes(kata)) }))
                    .filter(s => s.menus.length > 0);
            },
            buka(m) { this.dipilih = m; this.jumlah = 1; },
            tambahKeranjang() {
                const isi = Keranjang.ambil();
                const ada = isi.find(i => i.id === this.dipilih.id);
                if (ada) {
                    ada.jumlah = Math.min(this.dipilih.stok, ada.jumlah + this.jumlah);
                } else {
                    isi.push({ id: this.dipilih.id, nama: this.dipilih.nama, harga: this.dipilih.harga, jumlah: this.jumlah });
                }
                Keranjang.simpan(isi);
                this.tampilkanNotif(this.dipilih.nama + ' ditambahkan ke keranjang');
                this.dipilih = null;
            },
            tampilkanNotif(teks) {
                this.notif = teks;
                setTimeout(() => this.notif = '', 2000);
            },
            rupiah(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); },
        };
    }
</script>
@endpush
