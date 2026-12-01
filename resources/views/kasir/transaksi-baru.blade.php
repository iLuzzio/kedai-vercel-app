@extends('layouts.app')
@section('title', 'Transaksi Baru')
@section('heading', 'Transaksi Baru')
@section('subheading', 'Pilih menu, lengkapi detail pesanan, lalu simpan atau terima pembayaran.')

@section('content')
<div x-data="pos()" class="grid gap-4 lg:grid-cols-5">

    {{-- Katalog menu --}}
    <div class="lg:col-span-3">
        <div class="card p-4">
            <input type="search" x-model="cari" placeholder="Cari menu..." class="input mb-3">

            <div class="mb-2 flex flex-wrap gap-1.5">
                <button type="button" x-show="adaPopuler()" @click="pilihKategori('populer')"
                        :class="kategoriAktif === 'populer' ? 'bg-orange-500 text-white' : 'bg-orange-50 text-orange-700'"
                        class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 text-sm font-medium">
                    <x-heroicon-s-star class="h-4 w-4" />Populer
                </button>
                <template x-for="k in katalog" :key="k.id">
                    <button type="button" @click="pilihKategori(k.id)"
                            :class="kategoriAktif === k.id ? 'bg-orange-500 text-white' : 'bg-gray-100 text-gray-600'"
                            class="rounded-lg px-3 py-1.5 text-sm font-medium" x-text="k.nama"></button>
                </template>
            </div>

            <div class="mb-3 flex flex-wrap gap-1.5" x-show="kategoriAktif !== 'populer'">
                <button type="button" @click="subAktif = 0"
                        :class="subAktif === 0 ? 'bg-gray-800 text-white' : 'bg-gray-100 text-gray-600'"
                        class="rounded-lg px-2.5 py-1 text-xs font-medium">Semua</button>
                <template x-for="s in subsKategori()" :key="s.id">
                    <button type="button" @click="subAktif = s.id"
                            :class="subAktif === s.id ? 'bg-gray-800 text-white' : 'bg-gray-100 text-gray-600'"
                            class="rounded-lg px-2.5 py-1 text-xs font-medium" x-text="s.nama"></button>
                </template>
            </div>

            <div class="grid max-h-[58vh] gap-2 overflow-y-auto sm:grid-cols-2 xl:grid-cols-3">
                <template x-for="m in menuTampil()" :key="m.id">
                    <button type="button" @click="tambah(m)" :disabled="m.habis"
                            class="rounded-lg border border-gray-200 p-3 text-left transition hover:border-orange-400 hover:shadow-sm disabled:cursor-not-allowed disabled:opacity-50">
                        <span x-show="m.populer" class="inline-flex items-center gap-0.5 rounded-full bg-orange-100 px-1.5 py-0.5 text-[10px] font-semibold text-orange-700"><x-heroicon-s-star class="h-3 w-3" />Populer</span>
                        <p class="text-sm font-semibold" x-text="m.nama"></p>
                        <p class="text-sm text-orange-600" x-text="rupiah(m.harga)"></p>
                        <p class="mt-0.5 text-[11px] text-gray-400" x-text="m.habis ? 'Habis' : 'Stok ' + m.stok"></p>
                    </button>
                </template>
                <p x-show="menuTampil().length === 0" class="col-span-full py-10 text-center text-sm text-gray-400">Menu tidak ditemukan.</p>
            </div>
        </div>
    </div>

    {{-- Detail pesanan / keranjang --}}
    <form method="POST" action="{{ route('kasir.transaksi.store') }}" class="card flex flex-col p-5 lg:col-span-2" @submit="siapkan($event)">
        @csrf
        <input type="hidden" name="aksi" x-model="aksi">
        <h3 class="mb-3 text-sm font-semibold text-gray-700">Detail Pesanan</h3>

        <div class="space-y-3">
            <div>
                <label for="nama_pelanggan" class="label">Nama Pelanggan (opsional)</label>
                <input id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" class="input" placeholder="Pelanggan">
            </div>
            @include('partials.pilih-jenis-pesanan')
            <div x-show="jenis === 'Makan di Sini'">
                <label for="meja_id" class="label">Pilih Meja (opsional)</label>
                <select id="meja_id" name="meja_id" class="input" :disabled="jenis !== 'Makan di Sini'">
                    <option value="">— Tanpa meja —</option>
                    @foreach ($mejas as $meja)
                        <option value="{{ $meja->id }}" @selected((int) old('meja_id', $mejaDipilih) === $meja->id)>{{ $meja->nomor_meja }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="my-3 max-h-56 divide-y divide-gray-100 overflow-y-auto border-y border-gray-100">
            <template x-for="(item, i) in keranjang" :key="item.id">
                <div class="flex items-center gap-2 py-2">
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium" x-text="item.nama"></p>
                        <p class="text-xs text-gray-500" x-text="rupiah(item.harga) + ' x ' + item.jumlah"></p>
                    </div>
                    <div class="flex shrink-0 items-center gap-1">
                        <button type="button" @click="kurang(i)" class="h-7 w-7 rounded border border-gray-300 text-sm" aria-label="Kurangi">−</button>
                        <span class="w-6 text-center text-sm" x-text="item.jumlah"></span>
                        <button type="button" @click="tambah(item)" class="h-7 w-7 rounded border border-gray-300 text-sm" aria-label="Tambah">+</button>
                        <button type="button" @click="hapus(i)" class="ml-1 text-sm text-red-500" aria-label="Hapus"><x-heroicon-o-x-mark class="h-4 w-4" /></button>
                    </div>
                </div>
            </template>
            <p x-show="keranjang.length === 0" class="py-8 text-center text-sm text-gray-400">Keranjang masih kosong.</p>
        </div>

        <div>
            <label for="catatan" class="label">Keterangan (opsional)</label>
            <input id="catatan" name="catatan" value="{{ old('catatan') }}" class="input" placeholder="Contoh: tidak pedas">
        </div>

        <dl class="mt-3 space-y-1 text-sm">
            <div class="flex justify-between"><dt class="text-gray-500">Kuantitas</dt><dd x-text="totalQty()"></dd></div>
            <div class="flex justify-between border-t border-gray-100 pt-1 text-lg font-bold"><dt>Total</dt><dd x-text="rupiah(total())"></dd></div>
        </dl>

        <div class="mt-3 space-y-3 rounded-lg bg-gray-50 p-3">
            <div>
                <label for="metode_bayar" class="label">Metode Pembayaran</label>
                <select id="metode_bayar" name="metode_bayar" x-model="metode" class="input">
                    <option value="Tunai">Tunai</option>
                    <option value="Qris">QRIS</option>
                </select>
            </div>
            <div x-show="metode === 'Tunai'">
                <label for="uang_diterima" class="label">Uang Diberikan (Rp)</label>
                <input id="uang_diterima" name="uang_diterima" type="number" min="0" step="1000" x-model.number="uang" class="input">
                <p class="mt-1 text-xs" :class="uang - total() >= 0 ? 'text-gray-500' : 'text-red-600'"
                   x-text="uang - total() >= 0 ? 'Kembalian: ' + rupiah(uang - total()) : 'Uang kurang ' + rupiah(total() - uang)"></p>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-2">
            <button type="submit" @click="aksi = 'simpan'" :disabled="keranjang.length === 0" class="btn-secondary">Simpan Pesanan</button>
            <button type="submit" @click="aksi = 'cetak'" :disabled="keranjang.length === 0" class="btn-secondary">Simpan &amp; Cetak</button>
            <button type="submit" @click="aksi = 'bayar'" :disabled="keranjang.length === 0 || (metode === 'Tunai' && uang < total())" class="btn-primary col-span-2">Bayar Sekarang</button>
        </div>

        {{-- Input tersembunyi untuk item keranjang, dibuat saat form dikirim --}}
        <div x-ref="itemFields"></div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function pos() {
        return {
            katalog: @json($katalog),
            kategoriAktif: 0,
            subAktif: 0,
            cari: '',
            keranjang: [],
            jenis: @js(old('jenis_pesanan', 'Makan di Sini')),
            metode: 'Tunai',
            uang: 0,
            aksi: 'simpan',

            init() {
                this.kategoriAktif = this.katalog.length ? this.katalog[0].id : 0;
            },
            pilihKategori(id) {
                this.kategoriAktif = id;
                this.subAktif = 0;
            },
            subsKategori() {
                const k = this.katalog.find(k => k.id === this.kategoriAktif);
                return k ? k.subs : [];
            },
            semuaMenu() { return this.katalog.flatMap(k => k.subs).flatMap(s => s.menus); },
            adaPopuler() { return this.semuaMenu().some(m => m.populer); },
            menuTampil() {
                const kata = this.cari.trim().toLowerCase();
                // Tab "Populer": menu populer dari semua kategori
                if (!kata && this.kategoriAktif === 'populer') return this.semuaMenu().filter(m => m.populer);
                // Pencarian berlaku untuk seluruh kategori; tanpa kata kunci dibatasi kategori/sub aktif
                let sumber = kata
                    ? this.katalog.flatMap(k => k.subs)
                    : this.subsKategori().filter(s => this.subAktif === 0 || s.id === this.subAktif);
                return sumber.flatMap(s => s.menus)
                    .filter(m => !kata || m.nama.toLowerCase().includes(kata))
                    .sort((a, b) => b.populer - a.populer);
            },
            tambah(m) {
                const ada = this.keranjang.find(i => i.id === m.id);
                if (ada) {
                    if (ada.jumlah < ada.stok) ada.jumlah++;
                } else {
                    this.keranjang.push({ id: m.id, nama: m.nama, harga: m.harga, stok: m.stok, jumlah: 1 });
                }
            },
            kurang(i) {
                if (--this.keranjang[i].jumlah <= 0) this.keranjang.splice(i, 1);
            },
            hapus(i) { this.keranjang.splice(i, 1); },
            totalQty() { return this.keranjang.reduce((t, i) => t + i.jumlah, 0); },
            subTotal() { return this.keranjang.reduce((t, i) => t + i.harga * i.jumlah, 0); },
            total() { return this.subTotal(); },
            rupiah(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); },

            // Menyusun input items[] tepat sebelum form dikirim
            siapkan(e) {
                if (this.keranjang.length === 0) { e.preventDefault(); return; }
                this.$refs.itemFields.innerHTML = this.keranjang.map((i, n) =>
                    `<input type="hidden" name="items[${n}][menu_id]" value="${i.id}">` +
                    `<input type="hidden" name="items[${n}][jumlah]" value="${i.jumlah}">`
                ).join('');
            },
        };
    }
</script>
@endpush
