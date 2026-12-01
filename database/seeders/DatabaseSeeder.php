<?php

namespace Database\Seeders;

use App\Models\KategoriMenu;
use App\Models\Meja;
use App\Models\Menu;
use App\Models\SubKategoriMenu;
use App\Models\User;
use Illuminate\Database\Seeder;

/** Data awal untuk mencoba sistem. Ganti password akun bawaan sebelum dipakai sungguhan. */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun bawaan (password: password)
        User::create(['name' => 'Administrator', 'username' => 'admin', 'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'Kasir Satu', 'username' => 'kasir', 'password' => 'password', 'role' => 'kasir']);

        // Meja M01..M08 (token QR dibuat otomatis oleh model)
        foreach (range(1, 8) as $n) {
            Meja::create(['nomor_meja' => sprintf('M%02d', $n), 'status' => 'Kosong']);
        }

        // Kategori -> sub kategori -> menu contoh
        $makanan = KategoriMenu::create(['nama_kategori' => 'Makanan']);
        $minuman = KategoriMenu::create(['nama_kategori' => 'Minuman']);

        $ayam = SubKategoriMenu::create(['kategori_menu_id' => $makanan->id, 'nama_sub_kategori' => 'Aneka Ayam']);
        $nasi = SubKategoriMenu::create(['kategori_menu_id' => $makanan->id, 'nama_sub_kategori' => 'Aneka Nasi']);
        $mie = SubKategoriMenu::create(['kategori_menu_id' => $makanan->id, 'nama_sub_kategori' => 'Aneka Mie']);
        $dingin = SubKategoriMenu::create(['kategori_menu_id' => $minuman->id, 'nama_sub_kategori' => 'Minuman Dingin']);
        $panas = SubKategoriMenu::create(['kategori_menu_id' => $minuman->id, 'nama_sub_kategori' => 'Minuman Panas']);

        $menus = [
            [$ayam, 'Ayam Goreng Paha', 'Ayam goreng bumbu khas, bagian paha', 18000, 50],
            [$ayam, 'Ayam Goreng Dada', 'Ayam goreng bumbu khas, bagian dada', 18000, 50],
            [$ayam, 'Ayam Goreng Sayap', 'Ayam goreng bumbu khas, bagian sayap', 15000, 40],
            [$nasi, 'Nasi Putih', 'Seporsi nasi putih hangat', 5000, 100],
            [$nasi, 'Nasi Goreng Spesial', 'Nasi goreng dengan telur dan ayam suwir', 15000, 40],
            [$nasi, 'Nasi Ayam Goreng', 'Nasi putih dengan ayam goreng, lalapan, dan sambal', 24000, 50],
            [$mie, 'Mie Goreng Spesial', 'Mie goreng dengan telur dan sayuran', 15000, 40],
            [$mie, 'Bakmi Goreng', 'Bakmi goreng bumbu kecap', 15000, 40],
            [$dingin, 'Es Teh Manis', 'Teh manis dingin', 5000, 100],
            [$dingin, 'Es Jeruk', 'Jeruk peras segar dengan es', 5000, 100],
            [$panas, 'Teh Hangat', 'Teh manis hangat', 4000, 100],
            [$panas, 'Kopi Hitam', 'Kopi hitam panas', 6000, 100],
        ];

        foreach ($menus as [$sub, $nama, $deskripsi, $harga, $stok]) {
            Menu::create([
                'sub_kategori_id' => $sub->id,
                'nama_menu'       => $nama,
                'deskripsi'       => $deskripsi,
                'harga'           => $harga,
                'stok'            => $stok,
                'status'          => 'Tersedia',
            ]);
        }
    }
}
