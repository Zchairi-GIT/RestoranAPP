<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [ 'name' => 'Ayam Goreng Kering', 'category' => 'Ayam', 'price' => 100000, 'stock' => 50, 'image' => 'https://images.unsplash.com/photo-1626645738196-c2a7c87a8f58?auto=format&fit=crop&w=500&q=80' ],
            [ 'name' => 'Ayam Panggang Kecap', 'category' => 'Ayam', 'price' => 100000, 'stock' => 30, 'image' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=500&q=80' ],
            [ 'name' => 'Es Teh Manis', 'category' => 'Minuman', 'price' => 10000, 'stock' => 100, 'image' => 'https://images.unsplash.com/photo-1499638673689-79a0b5115d87?auto=format&fit=crop&w=500&q=80' ],
            [ 'name' => 'Jus Jeruk Segar', 'category' => 'Minuman', 'price' => 20000, 'stock' => 40, 'image' => 'https://images.unsplash.com/photo-1613478223719-2ab802602423?auto=format&fit=crop&w=500&q=80' ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
