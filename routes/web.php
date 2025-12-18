<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

// MASTER DATA
use App\Http\Controllers\Master\BarangController;
use App\Http\Controllers\Master\VendorController;
use App\Http\Controllers\Master\SatuanController;
use App\Http\Controllers\Master\MarginController;
use App\Http\Controllers\Master\UserController;
use App\Http\Controllers\Master\RoleController;

// TRANSAKSI
use App\Http\Controllers\Transaksi\PengadaanController;
use App\Http\Controllers\Transaksi\PenerimaanController;
use App\Http\Controllers\Transaksi\PenjualanController;

// LAPORAN
use App\Http\Controllers\Laporan\LaporanTransaksiController;
use App\Http\Controllers\Laporan\StokSummaryController;


// ----------------------------------------------
// AUTH (BREEZE)
// ----------------------------------------------
require __DIR__ . '/auth.php';


// ----------------------------------------------
// ROOT
// ----------------------------------------------
Route::get('/', function () {
    return redirect()->route('dashboard');
});


// ----------------------------------------------
// SEMUA BUTUH LOGIN
// ----------------------------------------------
Route::middleware(['auth'])->group(function () {

    // ------------------------------------------
    // DASHBOARD
    // ------------------------------------------
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ------------------------------------------
    // PROFILE
    // ------------------------------------------
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    // ------------------------------------------
    // MASTER
    // ------------------------------------------
    Route::prefix('master')->name('master.')->group(function () {
        Route::resource('barang', BarangController::class);
        Route::resource('vendor', VendorController::class);
        Route::resource('satuan', SatuanController::class);
        Route::resource('margin', MarginController::class);
        Route::resource('user', UserController::class)->except(['show']);
        Route::resource('role', RoleController::class)->except(['show']);
    });


    // ------------------------------------------
    // TRANSAKSI
    // ------------------------------------------
    Route::prefix('transaksi')->name('transaksi.')->group(function () {

        // -----------------------------
        // PENGADAAN
        // -----------------------------
        Route::resource('pengadaan', PengadaanController::class);

    // -------------------------------
    // PENERIMAAN
    // -------------------------------
   Route::middleware(['auth'])->group(function () {

    Route::prefix('transaksi')->name('transaksi.')->group(function () {

        Route::prefix('penerimaan')->name('penerimaan.')->group(function () {

            // GET  /transaksi/penerimaan
            Route::get('/', [PenerimaanController::class, 'index'])
                ->name('index');

            // GET  /transaksi/penerimaan/create
            Route::get('/create', [PenerimaanController::class, 'create'])
                ->name('create');

            // POST /transaksi/penerimaan
            Route::post('/', [PenerimaanController::class, 'store'])
                ->name('store');
        });
    });

});

    // 🔹 AJAX: ambil detail pengadaan untuk form penerimaan


        // -----------------------------
        // PENJUALAN
        // /transaksi/penjualan/...
        // -----------------------------
        Route::prefix('penjualan')->name('penjualan.')->group(function () {
            Route::get('/', [PenjualanController::class, 'index'])->name('index');
            Route::get('/create', [PenjualanController::class, 'create'])->name('create');
            Route::post('/', [PenjualanController::class, 'store'])->name('store');
            Route::get('/{id}', [PenjualanController::class, 'show'])->name('show');
        });
    });


    // ------------------------------------------
    // LAPORAN
    // ------------------------------------------
    Route::prefix('laporan')->name('laporan.')->group(function () {

        Route::get('transaksi', [LaporanTransaksiController::class, 'index'])
            ->name('transaksi.index');

        Route::get('stok', [StokSummaryController::class, 'index'])
            ->name('stok.index');
    });

});
