<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
  Route::view('dashboard', 'dashboard')->name('dashboard');
  Route::livewire('barang', 'barang.index-barang')->name('barang');
  Route::livewire('satuan', 'satuan.index-satuan')->name('satuan');
  Route::livewire('barang-masuk', 'barang-masuk.index-barang-masuk')->name('barang-masuk');
  Route::livewire('barang-keluar', 'barang-keluar.index-barang-keluar')->name('barang-keluar');
  Route::livewire('stock-opname', 'stock-opname.index-stock-opname')->name('stock-opname');
  Route::livewire('laporan', 'laporan.index-laporan')->name('laporan');
});

require __DIR__ . '/settings.php';
