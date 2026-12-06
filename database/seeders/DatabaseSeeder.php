<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin' => 'Admin', 'user' => 'Pelanggan'] as $role => $name) {
            $user = User::firstOrNew(['email' => "$role@kopi.test"]);
            $user->fill(['name' => $name, 'password' => 'password123']);
            $user->role = $role;
            $user->save();
        }

        $data = [
            'Kopi' => ['Espresso' => 15000, 'Americano' => 18000, 'Cappuccino' => 22000, 'Kopi Susu Gula Aren' => 20000],
            'Non Kopi' => ['Matcha Latte' => 23000, 'Cokelat' => 20000],
            'Snack' => ['Croissant' => 18000, 'Kentang Goreng' => 15000],
        ];

        foreach ($data as $categoryName => $menus) {
            $category = Category::firstOrCreate(['name' => $categoryName]);
            foreach ($menus as $name => $price) {
                $category->menus()->firstOrCreate(['name' => $name], ['price' => $price]);
            }
        }
    }
}
