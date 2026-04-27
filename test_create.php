<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

try {
    $item = App\Models\Item::create([
        'name' => 'Test',
        'category_id' => 1,
        'sku' => 'TEST-002',
        'unit' => 'Pcs',
        'price' => 10000
    ]);
    echo 'SUCCESS: ' . $item->id;
} catch (\Exception $e) {
    echo 'ERROR: ' . $e->getMessage();
}
