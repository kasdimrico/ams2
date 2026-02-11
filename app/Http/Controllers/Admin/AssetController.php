<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Imports\CatalogImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class AssetController extends Controller
{
    public function index() 
    {
        // 1. Ambil data aset terbaru
        $assets = Asset::latest()->get();
        
        // DEBUG: Log berapa banyak assets
        Log::info('Assets count: ' . $assets->count());

        // 2. Definisi Master Data (Cukup edit di sini untuk merubah semua dropdown)
        $masterData = [
            'available_ids'   => ['101', '102', '103', '104', '105'],
            'types'           => ['Hardware', 'Software'],
            'classifications' => ['IT Asset', 'IT Access'],
            'categories'      => ['Laptop', 'Printer', 'Corporate Account', 'Monitor', 'Workstation'],
            'jobFunctions'    => ['IT', 'HC', 'Legal', 'Finance', 'Operation', 'Procurement'],
            'levels'          => ['Non Officer', 'Officer', 'Supervisor', 'Manager', 'General Manager', 'Direksi'],
        ];

        // 3. Kirim assets dan masterData ke view
        return view('admin.assets.index', compact('assets', 'masterData')); 
    }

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
                $message = "✓ Import berhasil! {$rowCount} data asset ditambahkan.";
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

    public function store(Request $request) 
    {
        $request->validate([
            'asset_id' => 'required|unique:assets,asset_id',
            'item_name' => 'required',
            'type' => 'required',
        ]);

        $data = $request->all();

        if ($request->has('level_jabatan')) {
            $data['level_jabatan'] = json_encode($request->input('level_jabatan'));
        }
        if ($request->has('job_function')) {
            $data['job_function'] = json_encode($request->input('job_function'));
        }

        Asset::create($data);
        return back()->with('success', 'Item katalog berhasil diterbitkan!');
    }

    public function update(Request $request, $id) 
    {
        $asset = Asset::findOrFail($id);
        $data = $request->all();

        if ($request->has('level_jabatan')) {
            $data['level_jabatan'] = json_encode($request->input('level_jabatan'));
        } else {
            $data['level_jabatan'] = json_encode([]); 
        }

        if ($request->has('job_function')) {
            $data['job_function'] = json_encode($request->input('job_function'));
        } else {
            $data['job_function'] = json_encode([]);
        }

        $asset->update($data);
        return back()->with('success', 'Data katalog berhasil diperbarui!');
    }

    public function destroy($id) 
    {
        $asset = Asset::findOrFail($id);
        $asset->delete();
        return back()->with('success', 'Item berhasil dihapus dari katalog!');
    }
}