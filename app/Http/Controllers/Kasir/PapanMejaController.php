<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Meja;
use Illuminate\View\View;

class PapanMejaController extends Controller
{
    public function index(): View
    {
        return view('kasir.papan-meja', [
            'mejas' => Meja::with('pesanansAktif')->orderBy('nomor_meja')->get(),
        ]);
    }
}
