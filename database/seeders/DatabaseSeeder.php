<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::firstOrCreate(
            ['email' => 'admin@atelier.com'],
            [
                'name'     => 'Admin ATELIER',
                'password' => Hash::make('password'),
                'role'     => 'admin',
            ]
        );

        // Akun Customer Contoh
        User::firstOrCreate(
            ['email' => 'customer@atelier.com'],
            [
                'name'     => 'Customer Demo',
                'password' => Hash::make('password'),
                'role'     => 'customer',
            ]
        );

        // Kategori Fashion (Outerwear, Baju, Celana, Aksesoris)
        $categories = [
            ['name' => 'Outerwear', 'slug' => 'outerwear', 'description' => 'Jaket, overshirt, dan luaran minimalis'],
            ['name' => 'Baju', 'slug' => 'baju', 'description' => 'Kemeja, kaus, dan rajutan esensial'],
            ['name' => 'Celana', 'slug' => 'celana', 'description' => 'Celana chino, bahan, dan denim potongan bersih'],
            ['name' => 'Aksesoris', 'slug' => 'aksesoris', 'description' => 'Topi, tas, dan pelengkap harian'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }
    }
}