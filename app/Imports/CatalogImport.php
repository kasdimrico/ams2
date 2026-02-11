<?php

namespace App\Imports;

use App\Models\Asset;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;

class CatalogImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    private $rowCount = 0;
    private $errors = [];
    private $successCount = 0;

    public function model(array $row)
    {
        try {
            // Skip jika asset_id kosong
            if (empty($row['asset_id'] ?? null)) {
                Log::info('Skipping empty asset_id row', ['row' => $row]);
                return null;
            }

            $assetId = trim((string)$row['asset_id']);
            
            Log::info('Processing row', [
                'asset_id' => $assetId,
                'row' => $row,
            ]);

            // Process price - handle berbagai format angka
            $price = null;
            if (!empty($row['price_estimate'] ?? null)) {
                $priceStr = (string)$row['price_estimate'];
                // Remove formatting: ubah 1.000.000 menjadi 1000000
                $priceStr = str_replace(['.', ','], '', $priceStr);
                // Jika masih ada koma di akhir (1000,5) ubah jadi 1000.5
                $priceStr = str_replace(',', '.', $priceStr);
                if (is_numeric($priceStr)) {
                    $price = (int)$priceStr;
                }
            }

            // Process warranty
            $warranty = null;
            if (!empty($row['warranty'] ?? null)) {
                $warrantyStr = (string)$row['warranty'];
                // Ambil hanya angka
                preg_match('/\d+/', $warrantyStr, $matches);
                if (!empty($matches)) {
                    $warranty = $matches[0]; // Simpan sebagai string
                } else {
                    $warranty = $warrantyStr; // Jika string, simpan as-is
                }
            }

            $asset = new Asset([
                'asset_id' => $assetId,
                'type' => trim($row['type'] ?? ''),
                'classification' => trim($row['classification'] ?? ''),
                'category' => trim($row['category'] ?? ''),
                'item_name' => trim($row['item_name'] ?? ''),
                'detail_item' => trim($row['detail_item'] ?? ''),
                'description' => trim($row['description'] ?? ''),
                'warranty' => $warranty,
                'price_estimate' => $price,
                'status' => 'Publish', // Default status
            ]);

            $this->rowCount++;
            Log::info('Asset created successfully', [
                'asset_id' => $assetId,
                'rowCount' => $this->rowCount,
            ]);

            return $asset;
            
        } catch (QueryException $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false || strpos($e->getMessage(), 'UNIQUE constraint') !== false) {
                $errorMsg = "Asset ID '{$row['asset_id']}' sudah ada di database!";
            } else {
                $errorMsg = "Database error: " . $e->getMessage();
            }
            
            $this->errors[] = $errorMsg;
            Log::warning('Current row error', [
                'asset_id' => $row['asset_id'] ?? 'unknown',
                'error' => $errorMsg,
                'exception' => $e->getMessage(),
            ]);
            return null;
            
        } catch (\Exception $e) {
            $this->errors[] = "Row error: " . $e->getMessage();
            Log::warning('Catalog import row error', [
                'row' => $row,
                'error' => $e->getMessage(),
                'exception' => get_class($e),
            ]);
            return null;
        }
    }

    public function getRowCount()
    {
        return $this->rowCount;
    }

    public function getErrors()
    {
        return $this->errors;
    }
}


