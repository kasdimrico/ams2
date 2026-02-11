<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset; // Model Katalog
use App\Models\AssetRegistry; // Model Registry ID
use App\Models\AssetInventory; // Model Fisik Barang
use Illuminate\Http\Request;
use App\Imports\AssetRegistryImport;
use Maatwebsite\Excel\Facades\Excel;

class AssetInventoryController extends Controller
{
    /**
     * Menampilkan daftar fisik aset (Inventory)
     */
    public function index()
    {
        // 1. Ambil data fisik asset beserta relasi katalognya
        $assets = AssetInventory::with('catalog')->latest()->get(); 

        // 2. Ambil semua data Master Katalog untuk pilihan di modal
        $catalogItems = Asset::all();

        // 3. Ambil data Master ID yang masih berstatus 'available' untuk dropdown manual
        $availableCodes = AssetRegistry::where('status', 'available')->get();

        return view('admin.list-asset.index', compact('assets', 'catalogItems', 'availableCodes'));
    }

    /**
     * Menyimpan fisik aset baru dan mengunci ID-nya (Status menjadi 'used')
     */
    public function store(Request $request)
    {
        $request->validate([
            'asset_id' => 'required|exists:asset_registries,asset_code',
            'catalog_id' => 'required|exists:assets,id',
            'serial_number' => 'required|string|unique:asset_inventories,serial_number',
        ]);

        // 1. Simpan ke tabel inventory fisik
        AssetInventory::create([
            'asset_id' => $request->asset_id,
            'catalog_id' => $request->catalog_id,
            'serial_number' => strtoupper($request->serial_number),
            'condition' => $request->condition ?? 'Good',
            'spec_processor' => $request->spec_processor,
            'spec_ram' => $request->spec_ram,
            'spec_storage' => $request->spec_storage,
            'warranty_start' => $request->warranty_start,
            'warranty_end' => $request->warranty_end,
        ]);

        // 2. Update status ID di registry menjadi 'used' agar tidak muncul lagi di dropdown
        AssetRegistry::where('asset_code', $request->asset_id)
            ->update(['status' => 'used']);

        return back()->with('success', 'Asset fisik berhasil didaftarkan dan ID dikunci!');
    }

    /* -------------------------------------------------------------------------- */
    /* MANAJEMEN ID (REGISTRY)                            */
    /* -------------------------------------------------------------------------- */

    /**
     * Menampilkan Halaman Manajemen ID (Registry)
     */
    public function idIndex()
    {
        // Mengambil semua data registry untuk ditampilkan di list sebelah kanan
        $availableCodes = AssetRegistry::latest()->get();
        return view('admin.asset-id.index', compact('availableCodes'));
    }

    /**
     * Simpan Manual Asset ID ke Registry
     */
    public function idStore(Request $request)
    {
        $request->validate([
            'asset_code' => 'required|string|unique:asset_registries,asset_code|max:50',
        ]);

        AssetRegistry::create([
            'asset_code' => strtoupper($request->asset_code),
            'status' => 'available'
        ]);

        return back()->with('success', 'Asset ID berhasil dibuat!');
    }

    /**
     * Import Asset ID dari Excel
     */
    public function idImport(Request $request) 
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);

        try {
            Excel::import(new AssetRegistryImport, $request->file('file'));
            return back()->with('success', 'Bulk Import Asset ID berhasil!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    /**
     * Hapus Asset ID dari Registry
     */
    public function idDestroy($id)
    {
        $registry = AssetRegistry::findOrFail($id);
        
        // Proteksi: Jika ID sudah digunakan oleh barang fisik, jangan boleh dihapus
        if ($registry->status == 'used') {
            return back()->with('error', 'ID tidak bisa dihapus karena sudah dipakai barang fisik!');
        }

        $registry->delete();
        return back()->with('success', 'Asset ID berhasil dihapus dari database!');
    }
}