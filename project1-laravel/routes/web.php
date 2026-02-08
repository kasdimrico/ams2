<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\AssetController;
use App\Http\Controllers\Admin\AssetInventoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- PUBLIC ROUTES ---
Route::get('/', function () {
    return view('welcome');
})->name('login');

Route::get('/homepage', function () {
    return view('homepage');
})->name('homepage');


// --- ADMIN ROUTES ---
Route::prefix('admin')->name('admin.')->group(function () {
    
    // Redirect /admin ke list-asset agar tidak kosong
    Route::get('/', function () { 
        return redirect()->route('admin.list-asset'); 
    });

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // --- MANAJEMEN ASSET (LIST REAL / PHYSICAL) ---
    // Menampilkan daftar fisik barang yang sudah punya Serial Number
    Route::get('/list-asset', [AssetInventoryController::class, 'index'])->name('list-asset');
    Route::post('/list-asset/store', [AssetInventoryController::class, 'store'])->name('list-asset.store');
    // Jika nanti butuh edit/delete fisik, tambahkan di sini:
    // Route::put('/list-asset/{id}', [AssetInventoryController::class, 'update'])->name('list-asset.update');
    // Route::delete('/list-asset/{id}', [AssetInventoryController::class, 'destroy'])->name('list-asset.destroy');

    // --- MANAJEMEN ASSET ID (REGISTRY) ---
    // Tempat mendaftarkan Kode unik Asset ID (Master Data/Pool ID)
    Route::get('/asset-id-management', [AssetInventoryController::class, 'idIndex'])->name('id-management');
    Route::post('/asset-id-management/store', [AssetInventoryController::class, 'idStore'])->name('id-management.store');
    Route::delete('/asset-id-management/{id}', [AssetInventoryController::class, 'idDestroy'])->name('id-management.destroy');

    // --- MANAJEMEN CATALOG ---
    // Mengelola Master Katalog (Tipe, Merk, Model) menggunakan Resource Controller
    Route::resource('catalog', AssetController::class);

    // --- MANAJEMEN USERS ---
    Route::get('/users', function () { 
        return view('admin.users.index'); 
    })->name('users');

    Route::post('/asset-id-management/import', [AssetInventoryController::class, 'idImport'])->name('id-management.import');
    
    // --- MANAJEMEN POP-UP / ANNOUNCEMENT ---
    Route::get('/popup', [AnnouncementController::class, 'index'])->name('popup');
    Route::post('/popup/store', [AnnouncementController::class, 'store'])->name('popup.store');
    Route::delete('/popup/{announcement}', [AnnouncementController::class, 'destroy'])->name('popup.destroy');
});