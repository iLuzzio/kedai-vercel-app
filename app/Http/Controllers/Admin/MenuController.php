<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $menus = Menu::query()
            ->with('subKategori.kategori')
            ->when($q !== '', fn ($w) => $w->where('nama_menu', 'like', "%{$q}%"))
            ->orderBy('nama_menu')
            ->paginate(10)
            ->withQueryString();

        return view('menu.index', [
            'menus'      => $menus,
            'q'          => $q,
        ]);
    }

    public function create(): View
    {
        return view('menu.form', [
            'menu'      => new Menu(['status' => 'Tersedia', 'stok' => 0]),
            'kategoris' => KategoriMenu::with('subKategoris')->orderBy('nama_kategori')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('menu', 'public');
        }

        Menu::create($this->selaraskanStatus($data));

        return redirect()->route('menu.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu): View
    {
        return view('menu.form', [
            'menu'      => $menu,
            'kategoris' => KategoriMenu::with('subKategoris')->orderBy('nama_kategori')->get(),
        ]);
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            if ($menu->gambar) {
                Storage::disk('public')->delete($menu->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('menu', 'public');
        }

        $menu->update($this->selaraskanStatus($data));

        return redirect()->route('menu.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        $menu->delete(); // soft delete: pesanan lama tetap menampilkan nama menunya

        return redirect()->route('menu.index')->with('success', 'Menu berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_menu'       => ['required', 'string', 'max:100'],
            'sub_kategori_id' => ['required', 'integer', 'exists:sub_kategori_menus,id'],
            'harga'           => ['required', 'numeric', 'min:0', 'max:99999999'],
            'stok'            => ['required', 'integer', 'min:0', 'max:100000'],
            'deskripsi'       => ['nullable', 'string', 'max:255'],
            'gambar'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status'          => ['required', Rule::in(['Tersedia', 'Habis'])],
            'populer'         => ['required', Rule::in(['Ya', 'Tidak'])],
        ]);
    }

    /** Stok 0 selalu berstatus Habis. */
    private function selaraskanStatus(array $data): array
    {
        if ((int) $data['stok'] === 0) {
            $data['status'] = 'Habis';
        }

        return $data;
    }
}
