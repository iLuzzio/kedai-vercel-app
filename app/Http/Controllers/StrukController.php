<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\View\View;

class StrukController extends Controller
{
    /** Struk pelanggan / struk pembayaran (dicetak ulang pun memakai halaman ini). */
    public function struk(Pesanan $pesanan): View
    {
        $pesanan->load(['details.menu', 'meja', 'transaksi.kasir']);

        return view('struk.struk', compact('pesanan'));
    }

}
