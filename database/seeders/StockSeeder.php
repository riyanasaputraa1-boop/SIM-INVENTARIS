<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Stock;
use Carbon\Carbon;

class StockSeeder extends Seeder
{
    /**
     * Seed the stocks table with dummy stock-in and stock-out transactions.
     * 
     * The StockObserver will automatically update each item's quantity field
     * as these records are created.
     * 
     * Some items are intentionally left with low stock (< 5) to trigger
     * the Low Stock Alert feature on the Dashboard.
     */
    public function run(): void
    {
        $today = Carbon::today();

        $stocks = [
            // ── Laptop ASUS (item_id: 1) → in 10, out 3 = net 7
            ['item_id' => 1, 'type' => 'in',  'quantity' => 10, 'note' => 'Pembelian awal laptop',         'created_at' => $today->copy()->subDays(5)],
            ['item_id' => 1, 'type' => 'out', 'quantity' => 3,  'note' => 'Distribusi ke Divisi IT',       'created_at' => $today->copy()->subDays(2)],

            // ── Monitor LG (item_id: 2) → in 8, out 5 = net 3 ⚠️ LOW STOCK
            ['item_id' => 2, 'type' => 'in',  'quantity' => 8,  'note' => 'Pembelian monitor baru',        'created_at' => $today->copy()->subDays(6)],
            ['item_id' => 2, 'type' => 'out', 'quantity' => 5,  'note' => 'Setup ruang meeting',            'created_at' => $today->copy()->subDays(3)],

            // ── Printer Epson (item_id: 3) → in 5, out 3 = net 2 ⚠️ LOW STOCK
            ['item_id' => 3, 'type' => 'in',  'quantity' => 5,  'note' => 'Pembelian printer',              'created_at' => $today->copy()->subDays(6)],
            ['item_id' => 3, 'type' => 'out', 'quantity' => 3,  'note' => 'Distribusi ke cabang',           'created_at' => $today->copy()->subDays(1)],

            // ── Meja Kerja (item_id: 4) → in 15 = net 15
            ['item_id' => 4, 'type' => 'in',  'quantity' => 15, 'note' => 'Pengadaan meja kerja baru',     'created_at' => $today->copy()->subDays(4)],

            // ── Kursi Kantor (item_id: 5) → in 12, out 8 = net 4 ⚠️ LOW STOCK
            ['item_id' => 5, 'type' => 'in',  'quantity' => 12, 'note' => 'Pembelian kursi ergonomis',     'created_at' => $today->copy()->subDays(5)],
            ['item_id' => 5, 'type' => 'out', 'quantity' => 8,  'note' => 'Distribusi ke lantai 2',        'created_at' => $today->copy()->subDays(2)],

            // ── Kertas HVS (item_id: 6) → in 50, out 10 = net 40
            ['item_id' => 6, 'type' => 'in',  'quantity' => 50, 'note' => 'Stok kertas bulanan',            'created_at' => $today->copy()->subDays(3)],
            ['item_id' => 6, 'type' => 'out', 'quantity' => 10, 'note' => 'Penggunaan kantor harian',       'created_at' => $today->copy()->subDays(1)],

            // ── Pulpen Pilot (item_id: 7) → in 20 = net 20
            ['item_id' => 7, 'type' => 'in',  'quantity' => 20, 'note' => 'Restock pulpen',                 'created_at' => $today->copy()->subDays(4)],

            // ── Trolley Barang (item_id: 8) → in 3 = net 3 ⚠️ LOW STOCK
            ['item_id' => 8, 'type' => 'in',  'quantity' => 3,  'note' => 'Pembelian trolley gudang',       'created_at' => $today->copy()->subDays(6)],

            // ── Helm Safety (item_id: 9) → in 25, out 24 = net 1 ⚠️ LOW STOCK
            ['item_id' => 9, 'type' => 'in',  'quantity' => 25, 'note' => 'Pengadaan helm keselamatan',     'created_at' => $today->copy()->subDays(5)],
            ['item_id' => 9, 'type' => 'out', 'quantity' => 24, 'note' => 'Distribusi ke semua pekerja',    'created_at' => $today->copy()->subDays(1)],

            // ── APAR (item_id: 10) → in 6 = net 6
            ['item_id' => 10, 'type' => 'in', 'quantity' => 6,  'note' => 'Pembelian APAR baru',            'created_at' => $today->copy()->subDays(3)],

            // ── Additional stock-in today (for chart "Stok Masuk Hari Ini")
            ['item_id' => 6, 'type' => 'in',  'quantity' => 5,  'note' => 'Tambahan kertas darurat',        'created_at' => $today],
            ['item_id' => 7, 'type' => 'in',  'quantity' => 3,  'note' => 'Tambahan pulpen',                'created_at' => $today],
        ];

        foreach ($stocks as $stock) {
            Stock::create($stock);
        }
    }
}
