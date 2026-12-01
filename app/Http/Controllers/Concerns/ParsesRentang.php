<?php

namespace App\Http\Controllers\Concerns;

use Carbon\Carbon;
use Illuminate\Http\Request;

trait ParsesRentang
{
    /**
     * Membaca filter periode ?dari=&sampai= (default: awal bulan ini s.d. hari ini).
     *
     * @return array{0: Carbon, 1: Carbon}
     */
    protected function rentang(Request $request): array
    {
        $request->validate([
            'dari'   => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        $dari = Carbon::parse($request->query('dari') ?: now()->startOfMonth()->toDateString())->startOfDay();
        $sampai = Carbon::parse($request->query('sampai') ?: now()->toDateString())->endOfDay();

        return [$dari, $sampai];
    }
}
