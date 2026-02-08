<?php

namespace App\Imports;

use App\Models\AssetRegistry;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AssetRegistryImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new AssetRegistry([
            // 'asset_code' adalah kolom di database
            // 'kode_asset' adalah nama header di kolom Excel Anda
            'asset_code' => strtoupper($row['kode_asset']),
            'status'     => 'available',
        ]);
    }
}