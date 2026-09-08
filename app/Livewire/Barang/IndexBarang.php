<?php

namespace App\Livewire\Barang;

use App\Models\Barang;
use App\Models\Satuan;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class IndexBarang extends Component
{
  use WithPagination;

  public $perPage = 5;
  public $search = '';
  public $sortColumn = 'nama_barang';
  public $sortDirection = 'asc';
  public $deleteKodeBarang;
  public $deleteModal = false;

  public function updatedPerPage()
  {
    $this->resetPage();
  }

  public function updatedSearch()
  {
    $this->resetPage();
  }

  public function toggleSort($column)
  {
    if (! in_array($column, ['kode_barang', 'nama_barang', 'satuan', 'stok'], true)) {
      return;
    }

    if ($this->sortColumn === $column) {
      $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
    } else {
      $this->sortColumn = $column;
      $this->sortDirection = 'asc';
    }

    $this->resetPage();
    unset($this->barangs);
  }

  #[Computed]
  public function barangs()
  {
    $query = Barang::with('satuan')
      ->where('nama_barang', 'like', "%{$this->search}%")
      ->orWhere('kode_barang', 'like', "%{$this->search}%");

    if ($this->sortColumn === 'satuan') {
      $query->orderBy(
        Satuan::select('nama_satuan')
          ->whereColumn('satuans.id', 'barangs.satuan_id'),
        $this->sortDirection,
      );
    } else {
      $query->orderBy($this->sortColumn, $this->sortDirection);
    }

    return $query->paginate($this->perPage);
  }

  #[On('barang-saved')]
  public function refreshTable()
  {
    unset($this->barangs);
  }

  public function confirmDelete($kodeBarang)
  {
    $this->deleteKodeBarang = $kodeBarang;
    $this->deleteModal = true;
  }

  public function deleteConfirmed()
  {
    Barang::findOrFail($this->deleteKodeBarang)->delete();

    $this->deleteModal = false;
    $this->deleteKodeBarang = null;

    unset($this->barangs);

    if ($this->getPage() > 1 && $this->barangs->isEmpty()) {
      $this->previousPage();
      unset($this->barangs);
    }
  }



  public function render()
  {
    return view('livewire.barang.index-barang');
  }
}
