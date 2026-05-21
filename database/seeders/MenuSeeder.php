<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            ['nama_menu' => 'Ayam Crispy Original', 'kategori' => 'Makanan', 'harga' => 18000],
            ['nama_menu' => 'Ayam Crispy Pedas', 'kategori' => 'Makanan', 'harga' => 19000],
            ['nama_menu' => 'Paket Nasi Ayam', 'kategori' => 'Paket', 'harga' => 25000],
            ['nama_menu' => 'Kentang Goreng', 'kategori' => 'Snack', 'harga' => 15000],
            ['nama_menu' => 'Es Teh', 'kategori' => 'Minuman', 'harga' => 7000],
            ['nama_menu' => 'Es Jeruk', 'kategori' => 'Minuman', 'harga' => 9000],
        ];

        foreach ($menus as $menu) {
            Menu::updateOrCreate(
                ['nama_menu' => $menu['nama_menu']],
                array_merge($menu, ['status' => 'aktif'])
            );
        }
    }
}
