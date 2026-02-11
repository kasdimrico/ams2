<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Imports\CatalogImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class CatalogController extends Controller
{
    public function import(Request $request)
    {
        try {
            $request->validate([
                'excel_file' => 'required|file|mimes:xlsx,xls,csv',
            ]);

            $import = new CatalogImport();
            Excel::import($import, $request->file('excel_file'));
            
            $rowCount = $import->getRowCount();
            $errors = $import->getErrors();

            if ($rowCount > 0) {
                $message = "✓ Import berhasil! {$rowCount} data catalog ditambahkan.";
                if (!empty($errors)) {
                    $message .= " ⚠ ({count($errors)} warning)";
                }
                return redirect()->back()->with('success', $message);
            } else {
                return redirect()->back()->with('error', 'Tidak ada data valid untuk diimport! Pastikan file memiliki kolom "asset_id"');
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors());
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error saat import: ' . $e->getMessage());
        }
    }
}
