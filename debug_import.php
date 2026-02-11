<?php

// Script untuk debug import data
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Asset;
use Illuminate\Support\Facades\DB;

echo "=== DATABASE DEBUG ===\n\n";

// 1. Total assets
$count = Asset::count();
echo "Total Assets in DB: " . $count . "\n";

// 2. Lihat asset_id yang sudah ada
echo "\nExisting Asset IDs:\n";
Asset::select('id', 'asset_id', 'type', 'item_name', 'created_at')
    ->orderBy('id', 'DESC')
    ->limit(20)
    ->get()
    ->each(function($asset) {
        echo "  - {$asset->id}: {$asset->asset_id} | {$asset->type} | {$asset->item_name} | {$asset->created_at}\n";
    });

// 3. Check apakah ada error saat create
echo "\n\nTesting manual create:\n";
try {
    $test = new Asset([
        'asset_id' => 'TEST_' . time(),
        'type' => 'Test',
        'classification' => 'Test',
        'category' => 'Test',
        'item_name' => 'Test Item',
        'detail_item' => 'Detail',
        'description' => 'Deskripsi',
        'warranty' => '12',
        'price_estimate' => 1000000,
        'status' => 'Publish',
    ]);
    
    if ($test->save()) {
        echo "✓ Manual create test BERHASIL\n";
        echo "  Asset ID: {$test->asset_id}\n";
        echo "  Created at: {$test->created_at}\n";
    }
} catch (\Exception $e) {
    echo "✗ Manual create test GAGAL\n";
    echo "  Error: " . $e->getMessage() . "\n";
}

echo "\n";
