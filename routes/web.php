<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::livewire('barang','barang.index-barang')->name('barang');
    Route::livewire('satuan','satuan.index-satuan')->name('satuan');
});

require __DIR__.'/settings.php';
