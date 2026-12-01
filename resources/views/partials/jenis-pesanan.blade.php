{{-- Label jenis pesanan. Parameter: $jenis ('Makan di Sini' | 'Takeaway') --}}
@php $takeaway = ($jenis ?? 'Makan di Sini') === 'Takeaway'; @endphp
<span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-[11px] font-medium {{ $takeaway ? 'bg-amber-100 text-amber-800' : 'bg-sky-100 text-sky-700' }}">
    @if ($takeaway)
        <x-heroicon-o-shopping-bag class="h-3 w-3" />
    @else
        <x-heroicon-o-building-storefront class="h-3 w-3" />
    @endif
    {{ $jenis ?? 'Makan di Sini' }}
</span>
