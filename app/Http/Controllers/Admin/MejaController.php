<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Meja;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MejaController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $mejas = Meja::query()
            ->when($q !== '', fn ($w) => $w->where(
                fn ($x) => $x->where('nomor_meja', 'like', "%{$q}%")->orWhere('status', 'like', "%{$q}%")
            ))
            ->orderBy('nomor_meja')
            ->paginate(12)
            ->withQueryString();

        return view('meja.index', [
            'mejas'      => $mejas,
            'q'          => $q,
        ]);
    }

    public function create(): View
    {
        return view('meja.form', ['meja' => new Meja()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nomor_meja' => ['required', 'string', 'max:10', 'unique:mejas,nomor_meja'],
        ]);

        Meja::create($data + ['status' => 'Kosong']); // QR Code dibuat otomatis oleh model

        return redirect()->route('meja.index')->with('success', 'Meja berhasil ditambahkan.');
    }

    public function edit(Meja $meja): View
    {
        return view('meja.form', compact('meja'));
    }

    public function update(Request $request, Meja $meja): RedirectResponse
    {
        $data = $request->validate([
            'nomor_meja' => ['required', 'string', 'max:10', Rule::unique('mejas', 'nomor_meja')->ignore($meja->id)],
            'status'     => ['required', Rule::in(['Kosong', 'Digunakan'])],
        ]);

        $meja->update($data);

        return redirect()->route('meja.index')->with('success', 'Data meja berhasil diperbarui.');
    }

    public function destroy(Meja $meja): RedirectResponse
    {
        if ($meja->pesanansAktif()->exists()) {
            return back()->withErrors(['hapus' => "Meja {$meja->nomor_meja} masih memiliki pesanan aktif."]);
        }

        $meja->delete();

        return redirect()->route('meja.index')->with('success', 'Meja berhasil dihapus.');
    }

    /** Halaman QR Code siap cetak untuk ditempel di meja. */
    public function qr(Meja $meja): View
    {
        return view('meja.qr', compact('meja'));
    }
}
