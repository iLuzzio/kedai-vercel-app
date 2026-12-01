<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KategoriMenuController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $kategoris = KategoriMenu::query()
            ->withCount('subKategoris')
            ->when($q !== '', fn ($w) => $w->where('nama_kategori', 'like', "%{$q}%"))
            ->orderBy('nama_kategori')
            ->paginate(10)
            ->withQueryString();

        return view('kategori.index', compact('kategoris', 'q'));
    }

    public function create(): View
    {
        return view('kategori.form', ['kategori' => new KategoriMenu()]);
    }

    public function store(Request $request): RedirectResponse
    {
        KategoriMenu::create($request->validate(['nama_kategori' => ['required', 'string', 'max:50']]));

        return redirect()->route('kategori-menu.index')->with('success', 'Kategori menu berhasil ditambahkan.');
    }

    public function edit(KategoriMenu $kategori): View
    {
        return view('kategori.form', compact('kategori'));
    }

    public function update(Request $request, KategoriMenu $kategori): RedirectResponse
    {
        $kategori->update($request->validate(['nama_kategori' => ['required', 'string', 'max:50']]));

        return redirect()->route('kategori-menu.index')->with('success', 'Kategori menu berhasil diperbarui.');
    }

    public function destroy(KategoriMenu $kategori): RedirectResponse
    {
        if ($kategori->subKategoris()->exists()) {
            return back()->withErrors(['hapus' => 'Kategori masih memiliki sub kategori. Hapus atau pindahkan sub kategorinya terlebih dahulu.']);
        }

        $kategori->delete();

        return redirect()->route('kategori-menu.index')->with('success', 'Kategori menu berhasil dihapus.');
    }
}
