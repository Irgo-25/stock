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
  public $sortBy = 'kode_barang';
  public $sortDirection = 'desc';
  public $deleteKodeBarang;
  public $deleteModal = false;

  public function mount()
  {
    abort_unless(
      auth()->user()->hasRole(['Administrator', 'Staff', 'Supervisor']),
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
    if (! in_array($column, ['kode_barang', 'nama_barang', 'satuan', 'stok'], true)) {
      return;
    }

    if ($this->sortBy === $column) {
      $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
    } else {
      $this->sortBy = $column;
      $this->sortDirection = 'desc';
    }

    $this->resetPage();
    unset($this->barangs);
  }

  #[Computed]
  public function barangs()
  {
    $query = Barang::with('satuan')
      ->when($this->search, function ($query) {
        $query->where('nama_barang', 'like', "{$this->search}%")
          ->orWhere('kode_barang', 'like', "{$this->search}%");
      });


    if ($this->sortBy === 'satuan') {
      $query->orderBy(
        Satuan::select('nama_satuan')
          ->whereColumn('satuans.id', 'barangs.satuan_id'),
        $this->sortDirection,
      );
    } else {
      $query->orderBy($this->sortBy, $this->sortDirection);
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
    abort_unless(
      auth()->user()->hasRole(['Administrator', 'Supervisor']),
      403
    );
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
