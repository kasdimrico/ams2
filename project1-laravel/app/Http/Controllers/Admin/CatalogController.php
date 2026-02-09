<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class CatalogController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls',
        ]);

        $file = $request->file('excel_file');
        $data = \PhpOffice\PhpSpreadsheet\IOFactory::load($file->getRealPath())
            ->getActiveSheet()
            ->toArray(null, true, true, true);

        $header = array_map('strtolower', $data[1]);
        unset($data[1]);

        $rows = [];
        foreach ($data as $row) {
            $rows[] = [
                'asset_id' => $row['A'] ?? null,
                'type' => $row['B'] ?? null,
                'classification' => $row['C'] ?? null,
                'category' => $row['D'] ?? null,
                'item_name' => $row['E'] ?? null,
                'detail_item' => $row['F'] ?? null,
                'description' => $row['G'] ?? null,
                'warranty' => $row['H'] ?? null,
                'price_estimate' => $row['I'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        DB::table('catalogs')->insert($rows);

        return redirect()->back()->with('success', 'Import data catalog berhasil!');
    }
}
