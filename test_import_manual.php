<?php

// Manual import test
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Asset;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\CatalogImport;

echo "=== MANUAL IMPORT TEST ===\n\n";

// Create test file
$testData = <<<CSV
asset_id,type,classification,category,item_name,detail_item,description,warranty,price_estimate
101,Hardware,Office Equipment,Furniture,Meja Kerja,Standar,Meja kerja kantor,12,2500000
102,Hardware,Electronic Device,Computer,Laptop,Business,Laptop office,24,8500000
CSV;

$testFile = storage_path('test_import_' . time() . '.csv');
file_put_contents($testFile, $testData);

echo "Test file created: {$testFile}\n\n";

// Import test
echo "Running import...\n";
try {
    $import = new CatalogImport();
    Excel::import($import, $testFile);
    
    echo "✓ Import completed\n";
    echo "  Row count: " . $import->getRowCount() . "\n";
    
    if (!empty($import->getErrors())) {
        echo "  Errors:\n";
        foreach ($import->getErrors() as $error) {
            echo "    - {$error}\n";
        }
    }
} catch (\Exception $e) {
    echo "✗ Import failed: " . $e->getMessage() . "\n";
}

// Check how many assets now
echo "\nAfter import:\n";
$count = Asset::count();
echo "Total Assets: {$count}\n";

if ($count > 0) {
    echo "\nAssets created:\n";
    Asset::latest()->limit(5)->get()->each(function($a) {
        echo "  - {$a->asset_id}: {$a->item_name}\n";
    });
}

// Cleanup
unlink($testFile);
echo "\nTest file cleaned up.\n";
