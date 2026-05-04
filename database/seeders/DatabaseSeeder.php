<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::factory()->create([
            'name' => 'Admin User',
            'username' => 'admin',
            'email' => 'admin@kasir.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Kasir User',
            'username' => 'kasir',
            'email' => 'kasir@kasir.com',
            'password' => bcrypt('kasir123'),
            'role' => 'kasir',
        ]);

        $products = [
            ['nama_produk' => 'Kopi Susu', 'kategori' => 'Minuman', 'harga' => 15000, 'stok' => 50],
            ['nama_produk' => 'Nasi Goreng', 'kategori' => 'Makanan', 'harga' => 25000, 'stok' => 30],
            ['nama_produk' => 'Teh Manis', 'kategori' => 'Minuman', 'harga' => 8000, 'stok' => 100],
            ['nama_produk' => 'Mie Goreng', 'kategori' => 'Makanan', 'harga' => 20000, 'stok' => 40],
        ];

        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }
    }
}
