<?php

use App\Http\Controllers\LaporanExportController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
  Route::livewire('dashboard', 'dashboard')->name('dashboard');
  Route::livewire('barang', 'barang.index-barang')->name('barang');
  Route::livewire('satuan', 'satuan.index-satuan')->name('satuan');
  Route::livewire('barang-masuk', 'barang-masuk.index-barang-masuk')->name('barang-masuk');
  Route::livewire('barang-keluar', 'barang-keluar.index-barang-keluar')->name('barang-keluar');
  Route::livewire('stock-opname', 'stock-opname.index-stock-opname')->name('stock-opname');
  Route::livewire('laporan', 'laporan.index-laporan')->name('laporan');
  Route::livewire('user', 'user.index-user')->name('index.user');
});
Route::middleware(['auth'])
  ->prefix('laporan')
  ->name('laporan.')
  ->group(function () {
    Route::get('export/excel', [LaporanExportController::class, 'excel'])->name('excel');
    Route::get('export/pdf', [LaporanExportController::class, 'pdf'])->name('pdf');
    Route::get('download/{file}', [LaporanExportController::class, 'download'])
      ->middleware('signed')
      ->name('download');
  });
require __DIR__ . '/settings.php';
