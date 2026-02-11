
<?php

use App\Http\Controllers\LocalAuthController;
// --- LOCAL ADMIN LOGIN ROUTES ---
Route::get('/admin/login', [LocalAuthController::class, 'showLoginForm'])->name('local.login.form');
Route::post('/admin/login', [LocalAuthController::class, 'login'])->name('local.login');
Route::post('/admin/logout', [LocalAuthController::class, 'logout'])->name('local.logout');

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EssAuthController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\AssetController;
use App\Http\Controllers\Admin\AssetInventoryController;
use App\Http\Controllers\Admin\UserController;

// --- ESS LOGIN ROUTES ---
Route::get('/login', [EssAuthController::class, 'showLoginForm'])->name('ess.login.form');
Route::post('/login', [EssAuthController::class, 'login'])->name('ess.login');
Route::post('/logout', [EssAuthController::class, 'logout'])->name('ess.logout');

// --- PUBLIC ROUTES ---
Route::get('/', function () {
    return view('welcome');
})->name('login');

Route::get('/homepage', function () {
    return view('homepage');
})->middleware('auth')->name('homepage');

// --- ADMIN ROUTES ---
Route::prefix('admin')->name('admin.')->middleware(\App\Http\Middleware\AdminMiddleware::class)->group(function () {

    // Redirect /admin ke list-asset agar tidak kosong
    Route::get('/', function () { 
        return redirect()->route('admin.list-asset'); 
    });

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // --- MANAJEMEN ASSET (MASTER DATA) ---
    Route::resource('assets', AssetController::class);
    Route::post('assets/import', [AssetController::class, 'import'])->name('assets.import');

    // --- MANAJEMEN ASSET (LIST REAL / PHYSICAL) ---
    Route::get('/list-asset', [AssetInventoryController::class, 'index'])->name('list-asset');
    Route::post('/list-asset/store', [AssetInventoryController::class, 'store'])->name('list-asset.store');
    // Route::put('/list-asset/{id}', [AssetInventoryController::class, 'update'])->name('list-asset.update');
    // Route::delete('/list-asset/{id}', [AssetInventoryController::class, 'destroy'])->name('list-asset.destroy');

    // --- MANAJEMEN ASSET ID (REGISTRY) ---
    Route::get('/asset-id-management', [AssetInventoryController::class, 'idIndex'])->name('id-management');
    Route::post('/asset-id-management/store', [AssetInventoryController::class, 'idStore'])->name('id-management.store');
    Route::delete('/asset-id-management/{id}', [AssetInventoryController::class, 'idDestroy'])->name('id-management.destroy');

    // --- MANAJEMEN CATALOG (DEPRECATED - gunakan /admin/assets saja) ---
    Route::resource('catalog', AssetController::class);
    Route::post('catalog/import', [AssetController::class, 'import'])->name('catalog.import');

    // --- MANAJEMEN USERS ---
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::patch('/users/{id}/role', [UserController::class, 'updateRole'])->name('users.updateRole');

    Route::post('/asset-id-management/import', [AssetInventoryController::class, 'idImport'])->name('id-management.import');

    // --- MANAJEMEN POP-UP / ANNOUNCEMENT ---
    Route::get('/popup', [AnnouncementController::class, 'index'])->name('popup');
    Route::post('/popup/store', [AnnouncementController::class, 'store'])->name('popup.store');
    Route::delete('/popup/{announcement}', [AnnouncementController::class, 'destroy'])->name('popup.destroy');
});