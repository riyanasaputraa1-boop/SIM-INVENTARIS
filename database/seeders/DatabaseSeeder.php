<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * 
     * Run order matters:
     * 1. Users   → Admin & Staff accounts
     * 2. Categories → 5 kategori barang
     * 3. Items   → 10 barang (quantity starts at 0)
     * 4. Stocks  → Transaksi in/out (StockObserver auto-updates item quantity)
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            ItemSeeder::class,
            StockSeeder::class,
        ]);
    }
}
