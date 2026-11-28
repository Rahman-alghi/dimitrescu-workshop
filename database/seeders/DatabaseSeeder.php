<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\OwnerVerification;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Owner 1 (verified) - the first owner
        $owner1 = User::create([
            'name' => 'Owner Utama',
            'email' => 'owner@dimitrescu.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
            'is_verified' => true,
        ]);

        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@dimitrescu.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_verified' => true,
        ]);

        // Customer
        User::create([
            'name' => 'Customer',
            'email' => 'customer@dimitrescu.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'is_verified' => true,
        ]);

        // Categories
        $categories = [
            ['name' => 'Mesin', 'slug' => 'mesin', 'description' => 'Sparepart mesin'],
            ['name' => 'Body', 'slug' => 'body', 'description' => 'Sparepart body'],
            ['name' => 'Kelistrikan', 'slug' => 'kelistrikan', 'description' => 'Sparepart kelistrikan'],
            ['name' => 'Suspensi', 'slug' => 'suspensi', 'description' => 'Sparepart suspensi'],
            ['name' => 'Rem', 'slug' => 'rem', 'description' => 'Sparepart rem'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Products
        $products = [
            ['category_id' => 1, 'name' => 'Busi Iridium', 'slug' => 'busi-iridium', 'price' => 85000, 'stock' => 50],
            ['category_id' => 1, 'name' => 'Oli Mesin 10W-40', 'slug' => 'oli-mesin-10w-40', 'price' => 45000, 'stock' => 100],
            ['category_id' => 1, 'name' => 'Filter Udara', 'slug' => 'filter-udara', 'price' => 35000, 'stock' => 75],
            ['category_id' => 1, 'name' => 'V-belt', 'slug' => 'v-belt', 'price' => 55000, 'stock' => 60],
            ['category_id' => 2, 'name' => 'Lampu Depan LED', 'slug' => 'lampu-depan-led', 'price' => 125000, 'stock' => 30],
            ['category_id' => 2, 'name' => 'Spion Retro', 'slug' => 'spion-retro', 'price' => 65000, 'stock' => 40],
            ['category_id' => 2, 'name' => 'Stang Custom', 'slug' => 'stang-custom', 'price' => 95000, 'stock' => 25],
            ['category_id' => 3, 'name' => 'Aki Kering 12V', 'slug' => 'aki-kering-12v', 'price' => 185000, 'stock' => 20],
            ['category_id' => 3, 'name' => 'Kabel Body Set', 'slug' => 'kabel-body-set', 'price' => 75000, 'stock' => 35],
            ['category_id' => 4, 'name' => 'Shockbreaker Belakang', 'slug' => 'shockbreaker-belakang', 'price' => 250000, 'stock' => 15],
            ['category_id' => 5, 'name' => 'Kampas Rem Depan', 'slug' => 'kampas-rem-depan', 'price' => 40000, 'stock' => 80],
            ['category_id' => 5, 'name' => 'Cakram Racing', 'slug' => 'cakram-racing', 'price' => 175000, 'stock' => 20],
        ];

        foreach ($products as $p) {
            Product::create($p);
        }
    }
}
