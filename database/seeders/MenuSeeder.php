<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;
use App\Models\KategoriMenu;

class MenuSeeder extends Seeder {
    public function run() {
        KategoriMenu::create(['nama_kategori' => 'Makanan Utama', 'deskripsi' => 'Menu utama']);
        Menu::create([
            'kategori_id' => 1,
            'nama_menu' => 'Nasi Gudeg',
            'deskripsi' => 'Nasi dengan gudeg khas',
            'harga' => 50000,
            'gambar' => 'uploads/sample.jpg', // Upload gambar manual
        ]);
    }
}