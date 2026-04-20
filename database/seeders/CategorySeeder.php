<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Seed the categories table with 5 sample categories.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Elektronik',       'description' => 'Perangkat elektronik seperti laptop, monitor, printer, dan aksesoris IT.'],
            ['name' => 'Furniture',         'description' => 'Meja, kursi, lemari, dan perabotan kantor lainnya.'],
            ['name' => 'Alat Tulis Kantor', 'description' => 'Perlengkapan kantor seperti kertas, pulpen, stapler, dan tinta.'],
            ['name' => 'Peralatan Gudang',  'description' => 'Peralatan penunjang aktivitas gudang seperti trolley, rak, dan palet.'],
            ['name' => 'Keamanan & Safety', 'description' => 'Alat keamanan dan keselamatan kerja seperti helm, rompi, dan APAR.'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
