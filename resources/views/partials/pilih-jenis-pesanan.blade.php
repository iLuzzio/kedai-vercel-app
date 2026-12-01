{{-- Pilihan jenis pesanan. Dipakai di dalam komponen Alpine yang memiliki variabel `jenis`. --}}
<div>
    <span class="label">Jenis Pesanan</span>
    <div class="grid grid-cols-2 gap-2">
        @foreach (['Makan di Sini' => 'building-storefront', 'Takeaway' => 'shopping-bag'] as $opsi => $ikon)
            <label class="flex cursor-pointer items-center justify-center gap-1.5 rounded-lg border-2 px-3 py-2 text-sm font-semibold transition"
                   :class="jenis === @js($opsi) ? 'border-orange-500 bg-orange-50 text-orange-700' : 'border-gray-200 text-gray-600 hover:border-gray-300'">
                <input type="radio" name="jenis_pesanan" value="{{ $opsi }}" x-model="jenis" class="sr-only">
                @svg('heroicon-o-' . $ikon, 'h-5 w-5')
                {{ $opsi }}
            </label>
        @endforeach
    </div>
</div>
