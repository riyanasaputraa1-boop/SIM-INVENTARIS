<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    /**
     * Seed the items table with 10 sample items.
     * 
     * Note: quantity is set to 0 initially.
     * The StockObserver will auto-increment quantity when stock 'in' records are created.
     */
    public function run(): void
    {
        $items = [
            // Elektronik (category_id: 1)
            ['name' => 'Laptop ASUS VivoBook 14',     'category_id' => 1, 'sku' => 'ELK-001', 'unit' => 'unit', 'price' => 8500000, 'quantity' => 0],
            ['name' => 'Monitor LG 24 inch',          'category_id' => 1, 'sku' => 'ELK-002', 'unit' => 'unit', 'price' => 2200000, 'quantity' => 0],
            ['name' => 'Printer Epson L3210',          'category_id' => 1, 'sku' => 'ELK-003', 'unit' => 'unit', 'price' => 3100000, 'quantity' => 0],

            // Furniture (category_id: 2)
            ['name' => 'Meja Kerja Minimalis 120cm',   'category_id' => 2, 'sku' => 'FRN-001', 'unit' => 'unit', 'price' => 1500000, 'quantity' => 0],
            ['name' => 'Kursi Kantor Ergonomis',       'category_id' => 2, 'sku' => 'FRN-002', 'unit' => 'unit', 'price' => 2800000, 'quantity' => 0],

            // Alat Tulis Kantor (category_id: 3)
            ['name' => 'Kertas HVS A4 70gsm',         'category_id' => 3, 'sku' => 'ATK-001', 'unit' => 'rim',  'price' => 55000,   'quantity' => 0],
            ['name' => 'Pulpen Pilot G-2 0.5mm',       'category_id' => 3, 'sku' => 'ATK-002', 'unit' => 'lusin','price' => 84000,   'quantity' => 0],

            // Peralatan Gudang (category_id: 4)
            ['name' => 'Trolley Barang 300kg',         'category_id' => 4, 'sku' => 'GDG-001', 'unit' => 'unit', 'price' => 1200000, 'quantity' => 0],

            // Keamanan & Safety (category_id: 5)
            ['name' => 'Helm Safety Proyek',           'category_id' => 5, 'sku' => 'SFT-001', 'unit' => 'pcs',  'price' => 75000,   'quantity' => 0],
            ['name' => 'APAR Powder 3kg',              'category_id' => 5, 'sku' => 'SFT-002', 'unit' => 'unit', 'price' => 350000,  'quantity' => 0],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }
    }
}
