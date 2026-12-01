@extends('pelanggan.layout')
@section('title', 'Pesanan Saya')

@section('content')
<div x-data="pesananSaya()">
    <h2 class="mb-3 text-base font-bold">Pesanan Saya</h2>

    <form method="POST" action="{{ route('pelanggan.simpan', $meja->qr_code) }}" @submit="siapkan($event)" class="card p-4">
        @csrf
        <div class="divide-y divide-gray-100">
            <template x-for="(item, i) in keranjang" :key="item.id">
                <div class="flex items-center gap-2 py-2.5">
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium" x-text="item.nama"></p>
                        <p class="text-xs text-gray-500" x-text="rupiah(item.harga)"></p>
                    </div>
                    <div class="flex shrink-0 items-center gap-1.5">
                        <button type="button" @click="kurang(i)" class="h-7 w-7 rounded-lg border border-gray-300" aria-label="Kurangi">−</button>
                        <span class="w-5 text-center text-sm" x-text="item.jumlah"></span>
                        <button type="button" @click="tambah(i)" class="h-7 w-7 rounded-lg border border-gray-300" aria-label="Tambah">+</button>
                    </div>
                </div>
            </template>
        </div>

        <div x-show="keranjang.length === 0" class="py-10 text-center">
            <x-heroicon-o-shopping-cart class="mx-auto h-10 w-10 text-gray-400" />
            <p class="mt-2 text-sm text-gray-500">Keranjang masih kosong.</p>
            <a href="{{ route('pelanggan.menu', $meja->qr_code) }}" class="btn-primary mt-3">Lihat Menu</a>
        </div>

        <template x-if="keranjang.length > 0">
            <div>
                <dl class="mt-3 space-y-1 border-t border-gray-100 pt-3 text-sm">
                    <div class="flex justify-between text-lg font-bold"><dt>TOTAL</dt><dd x-text="rupiah(total())"></dd></div>
                </dl>

                <div class="mt-4">
                    @include('partials.pilih-jenis-pesanan')
                </div>

                <div class="mt-4">
                    <label for="nama_pelanggan" class="label">Masukkan Nama Anda</label>
                    <input id="nama_pelanggan" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" required maxlength="50" class="input" placeholder="Nama untuk dipanggil kasir">
                </div>

                <div class="mt-4">
                    <label for="catatan" class="label">Catatan (opsional)</label>
                    <input id="catatan" name="catatan" value="{{ old('catatan') }}" maxlength="100" class="input" placeholder="Contoh : tidak pedas">
                </div>

                <button type="submit" class="btn-primary mt-3 w-full">Konfirmasi Pesanan</button>
                <p class="mt-2 text-center text-[11px] text-gray-500">Pembayaran dilakukan di kasir setelah pesanan siap.</p>
            </div>
        </template>

        <div x-ref="itemFields"></div>
    </form>

    {{-- Riwayat pesanan dari perangkat ini --}}
    <section class="mt-6">
        <h3 class="mb-2 text-sm font-bold text-gray-700">Riwayat Pesanan Anda</h3>
        <div class="space-y-2">
            <template x-for="r in riwayat" :key="r.kode">
                <a :href="'{{ url('m/' . $meja->qr_code . '/status') }}/' + r.kode" class="card flex items-center justify-between p-3">
                    <div>
                        <p class="text-sm font-semibold" x-text="r.kode"></p>
                        <p class="text-xs text-gray-500" x-text="r.waktu"></p>
                    </div>
                    <div class="text-right">
                        <span class="rounded-full px-2 py-0.5 text-[11px] font-medium" :class="r.warna" x-text="r.status"></span>
                        <p class="mt-0.5 text-xs font-semibold" x-text="rupiah(r.total)"></p>
                    </div>
                </a>
            </template>
            <p x-show="riwayat.length === 0" class="py-6 text-center text-sm text-gray-400">Belum ada pesanan dari perangkat ini.</p>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script>
    function pesananSaya() {
        return {
            keranjang: [],
            riwayat: [],
            jenis: @js(old('jenis_pesanan', 'Makan di Sini')),

            init() {
                this.keranjang = Keranjang.ambil();
                this.$watch('keranjang', isi => Keranjang.simpan(isi));
                this.muatRiwayat();
            },
            tambah(i) { this.keranjang[i].jumlah++; },
            kurang(i) { if (--this.keranjang[i].jumlah <= 0) this.keranjang.splice(i, 1); },
            subTotal() { return this.keranjang.reduce((t, i) => t + i.harga * i.jumlah, 0); },
            total() { return this.subTotal(); },
            rupiah(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); },

            muatRiwayat() {
                const kode = Keranjang.riwayat();
                if (kode.length === 0) return;
                const q = kode.map(k => 'kode[]=' + encodeURIComponent(k)).join('&');
                fetch('{{ route('pelanggan.riwayat', $meja->qr_code) }}?' + q)
                    .then(r => r.json())
                    .then(d => this.riwayat = d)
                    .catch(() => {});
            },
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
