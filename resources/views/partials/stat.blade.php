@php
    $warna = $warna ?? 'orange';
    $ikon = $ikon ?? 'arrow-trending-up';
@endphp
<div class="card flex items-center gap-4 p-5">
    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-{{ $warna }}-100 text-{{ $warna }}-600">@svg('heroicon-o-' . $ikon, 'h-6 w-6')</div>
    <div class="min-w-0">
        <p class="truncate text-xs font-medium uppercase tracking-wide text-gray-500">{{ $label }}</p>
        <p class="truncate text-xl font-bold text-gray-800">{{ $nilai }}</p>
    </div>
</div>
