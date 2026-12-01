<?php

namespace App\Http\Controllers;

use App\Exports\LaporanPenjualanExport;
use App\Http\Controllers\Concerns\ParsesRentang;
use App\Services\LaporanService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class LaporanController extends Controller
{
    use ParsesRentang;

    public function index(Request $request, LaporanService $laporan): View
    {
        [$dari, $sampai] = $this->rentang($request);

        return view('laporan.index', [
            'dari'      => $dari,
            'sampai'    => $sampai,
            'ringkasan' => $laporan->ringkasan($dari, $sampai),
            'tren'      => $laporan->tren($dari, $sampai),
            'perMenu'   => $laporan->perMenu($dari, $sampai),
        ]);
    }

    public function export(Request $request, LaporanService $laporan): BinaryFileResponse
    {
        [$dari, $sampai] = $this->rentang($request);

        $nama = 'laporan-penjualan-'.$dari->format('Ymd').'-'.$sampai->format('Ymd').'.xlsx';

        return Excel::download(
            new LaporanPenjualanExport($dari, $sampai, $laporan->perMenu($dari, $sampai), $laporan->ringkasan($dari, $sampai)),
            $nama
        );
    }
}
