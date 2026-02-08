<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use Illuminate\Http\Request;

class AssetController extends Controller
{
    public function index() 
    {
        // 1. Ambil data aset terbaru
        $assets = Asset::latest()->get();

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
        return view('admin.catalog.index', compact('assets', 'masterData')); 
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