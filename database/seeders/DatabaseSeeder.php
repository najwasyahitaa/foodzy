<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'name' => 'Foodzy Double Cheese Burger',
                'category' => 'Burger',
                'price' => 38000,
                'description' => 'Daging sapi panggang ganda dengan keju cheddar lumer.',
                'image' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=500&q=80',
            ],
            [
                'name' => 'Ayam Geprek Sambal Matah',
                'category' => 'Nasi & Ayam',
                'price' => 28000,
                'description' => 'Ayam krispi dengan nasi hangat dan sambal matah segar.',
                'image' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?w=500&q=80',
            ],
            [
                'name' => 'Pepperoni Supreme Pizza',
                'category' => 'Pizza',
                'price' => 65000,
                'description' => 'Pizza tipis renyah dengan topping pepperoni & mozzarella.',
                'image' => 'https://images.unsplash.com/photo-1628840042765-356cda07504e?w=500&q=80',
            ],
            [
                'name' => 'Iced Brown Sugar Boba',
                'category' => 'Minuman',
                'price' => 18000,
                'description' => 'Susu segar dengan gula aren organik dan boba kenyal.',
                'image' => 'https://images.unsplash.com/photo-1558857563-b371033873b8?w=500&q=80',
            ],
        ];

        foreach ($menus as $menu) {
            Menu::firstOrCreate(['name' => $menu['name']], $menu);
        }
    }
}