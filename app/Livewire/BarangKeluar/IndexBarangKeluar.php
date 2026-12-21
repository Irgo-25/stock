<?php

namespace App\Livewire\BarangKeluar;

use App\Models\BarangKeluar;
use App\Models\Satuan;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class IndexBarangKeluar extends Component
{
  use WithPagination;

  public $perPage = 5;
  public $search = '';
  public $sortBy = 'tanggal_keluar';
  public $sortDirection = 'desc';
  public $deleteKodeTransaksi;
  public $deleteModal = false;

  public function mount()
  {
    abort_unless(
      auth()->user()->hasRole(['Administrator', 'Supervisor', 'Staff']),
      403
    );
  }
  public function updatedPerPage()
  {
    $this->resetPage();
  }

  public function updatedSearch()
  {
    $this->resetPage();
  }

  public function sort($column)
  {
    if (! in_array($column, ['kode_transaksi', 'tanggal_keluar', 'kode_barang', 'jumlah_keluar', 'satuan_id'], true)) {
      return;
    }

    if ($this->sortBy === $column) {
      $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
    } else {
      $this->sortBy = $column;
      $this->sortDirection = 'asc';
    }

    $this->resetPage();
    unset($this->barangKeluars);
  }

  #[Computed]
  public function barangKeluars()
  {
    $query = BarangKeluar::with(['barang', 'satuan'])
      ->when($this->search, function ($query) {
        $query->where('kode_transaksi', 'like', "%{$this->search}%")
          ->orWhere('kode_barang', 'like', "%{$this->search}%")
          ->orWhere('keterangan', 'like', "%{$this->search}%")
          ->orWhereHas('barang', function ($query) {
            $query->where('nama_barang', 'like', "%{$this->search}%");
          });
      });

    if ($this->sortBy === 'satuan_id') {
      $query->orderBy(
        Satuan::select('nama_satuan')
          ->whereColumn('satuans.id', 'barang_keluar.satuan_id'),
        $this->sortDirection,
      );
    } else {
      $query->orderBy($this->sortBy, $this->sortDirection);
    }

    return $query->paginate($this->perPage);
  }

  #[On('barang-keluar-saved')]
  public function refreshTable()
  {
    unset($this->barangKeluars);
  }

  public function confirmDelete($kodeTransaksi)
  {
    abort_unless(
      auth()->user()->hasRole(['Administrator', 'Supervisor',]),
      403
    );
    $this->deleteKodeTransaksi = $kodeTransaksi;
    $this->deleteModal = true;
  }

  public function deleteConfirmed()
  {
    BarangKeluar::findOrFail($this->deleteKodeTransaksi)->delete();

    $this->deleteModal = false;
    $this->deleteKodeTransaksi = null;
    unset($this->barangKeluars);

    if ($this->getPage() > 1 && $this->barangKeluars->isEmpty()) {
      $this->previousPage();
      unset($this->barangKeluars);
    }
  }

  public function render()
  {
    return view('livewire.barang-keluar.index-barang-keluar');
  }
}
