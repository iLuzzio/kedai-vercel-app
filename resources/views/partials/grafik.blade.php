{{-- Grafik garis sederhana (SVG murni, tanpa pustaka eksternal). Variabel: $labels, $data, $judul --}}
@php
    $judul = $judul ?? 'Tren Penjualan';
    $data = array_map('floatval', $data ?? []);
    $labels = $labels ?? [];
    $maks = max(1, max($data ?: [0]));
    $n = max(1, count($data) - 1);
    $titik = [];
    foreach ($data as $i => $nilai) {
        $titik[] = round(($i / $n) * 100, 2) . ',' . round(100 - ($nilai / $maks * 90), 2);
    }
    $garis = implode(' ', $titik);
    $area = $garis ? "0,100 {$garis} 100,100" : '';
@endphp
<div class="card p-5">
    <div class="mb-4 flex items-baseline justify-between">
        <h3 class="text-sm font-semibold text-gray-700">{{ $judul }}</h3>
        <span class="text-xs text-gray-400">Tertinggi: Rp {{ number_format($maks, 0, ',', '.') }}</span>
    </div>
    @if (array_sum($data) <= 0)
        <p class="py-10 text-center text-sm text-gray-400">Belum ada data penjualan pada periode ini.</p>
    @else
        <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="h-48 w-full" role="img" aria-label="{{ $judul }}">
            @foreach ([10, 32.5, 55, 77.5, 100] as $y)
                <line x1="0" y1="{{ $y }}" x2="100" y2="{{ $y }}" stroke="#f1f5f9" stroke-width="0.4" vector-effect="non-scaling-stroke" />
            @endforeach
            <polygon points="{{ $area }}" fill="rgba(249,115,22,0.12)" />
            <polyline points="{{ $garis }}" fill="none" stroke="#f97316" stroke-width="2" vector-effect="non-scaling-stroke" stroke-linejoin="round" />
        </svg>
        <div class="mt-2 flex justify-between text-[11px] text-gray-400">
            <span>{{ $labels[0] ?? '' }}</span>
            @if (count($labels) > 2)<span>{{ $labels[intdiv(count($labels), 2)] }}</span>@endif
            <span>{{ $labels[count($labels) - 1] ?? '' }}</span>
        </div>
    @endif
</div>
