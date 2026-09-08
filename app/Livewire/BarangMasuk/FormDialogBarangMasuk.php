<?php

namespace App\Livewire\BarangMasuk;

use App\Models\Barang;
use App\Models\BarangMasuk;
use Carbon\Carbon;
use Livewire\Attributes\On;
use Livewire\Component;

class FormDialogBarangMasuk extends Component
{
  public $mode = 'create';
  public $modal = false;
  public $kode_transaksi;
  public $tanggal_masuk;
  public $kode_barang;
  public $jumlah_masuk;
  public $satuan_barang_id;
  public $keterangan;

  public function updatedModal($value): void
  {
    if (! $value) {
      $this->resetForm();
    }
  }
  public function resetForm(): void
  {
    $this->reset(['kode_transaksi', 'tanggal_masuk', 'kode_barang', 'jumlah_masuk', 'satuan_barang_id', 'keterangan']);
  }
  #[On('create-barang-masuk')]
  public function createBarangMasuk()
  {
    $this->resetForm();
    $this->kode_transaksi = $this->generateCodeTransaction();
    $this->tanggal_masuk = Carbon::today()->format('Y-m-d');
    $this->mode = 'create';
    $this->modal = true;
  }
  public function generateCodeTransaction()
  {
    $lastTransaction = BarangMasuk::query()
      ->orderByDesc('kode_transaksi')
      ->value('kode_transaksi');
    $nextNumber = $lastTransaction ? ((int) substr($lastTransaction, 3)) + 1 : 1;
    return 'TM-' . Carbon::now()->format('Y') . '-' . str_pad($nextNumber, 7, '0', STR_PAD_LEFT);
  }
  public function render()
  {
    return view('livewire.barang-masuk.form-dialog-barang-masuk', [
      'barangs' => Barang::query()->get()
    ]);
  }
}
