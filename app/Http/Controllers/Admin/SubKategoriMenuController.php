<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use App\Models\Menu;
use App\Models\SubKategoriMenu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubKategoriMenuController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $subs = SubKategoriMenu::query()
            ->with('kategori')
            ->when($q !== '', fn ($w) => $w->where('nama_sub_kategori', 'like', "%{$q}%")
                ->orWhereHas('kategori', fn ($k) => $k->where('nama_kategori', 'like', "%{$q}%")))
            ->orderBy('kategori_menu_id')
            ->orderBy('nama_sub_kategori')
            ->paginate(10)
            ->withQueryString();

        return view('sub-kategori.index', compact('subs', 'q'));
    }

    public function create(): View
    {
        return view('sub-kategori.form', [
            'sub'       => new SubKategoriMenu(),
            'kategoris' => KategoriMenu::orderBy('nama_kategori')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        SubKategoriMenu::create($this->validasi($request));

        return redirect()->route('sub-kategori-menu.index')->with('success', 'Sub kategori menu berhasil ditambahkan.');
    }

    public function edit(SubKategoriMenu $sub): View
    {
        return view('sub-kategori.form', [
            'sub'       => $sub,
            'kategoris' => KategoriMenu::orderBy('nama_kategori')->get(),
        ]);
    }

    public function update(Request $request, SubKategoriMenu $sub): RedirectResponse
    {
        $sub->update($this->validasi($request));

        return redirect()->route('sub-kategori-menu.index')->with('success', 'Sub kategori menu berhasil diperbarui.');
    }

    public function destroy(SubKategoriMenu $sub): RedirectResponse
    {
        if (Menu::withTrashed()->where('sub_kategori_id', $sub->id)->exists()) {
            return back()->withErrors(['hapus' => 'Sub kategori masih dipakai oleh menu. Pindahkan atau hapus menunya terlebih dahulu.']);
        }

        $sub->delete();

        return redirect()->route('sub-kategori-menu.index')->with('success', 'Sub kategori menu berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'kategori_menu_id'  => ['required', 'integer', 'exists:kategori_menus,id'],
            'nama_sub_kategori' => ['required', 'string', 'max:50'],
        ]);
    }
}
