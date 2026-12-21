<?php

namespace App\Livewire\Satuan;

use App\Models\Satuan;
use Exception;
use Flux\Flux;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class IndexSatuan extends Component
{
  use WithPagination;

  public $perPage = 5;
  public $search = '';
  public $sortColumn = 'nama_satuan';
  public $sortDirection = 'asc';
  public $deleteId;
  public $deleteModal = false;

  public function mount()
  {
    abort_unless(
      auth()->user()->hasRole(['Administrator', 'Supervisor']),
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

  public function toggleSort($column)
  {
    if (! in_array($column, ['nama_satuan', 'kode_satuan'], true)) {
      return;
    }

    if ($this->sortColumn === $column) {
      $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
    } else {
      $this->sortColumn = $column;
      $this->sortDirection = 'asc';
    }

    $this->resetPage();
    unset($this->satuans);
  }

  #[Computed]
  public function satuans()
  {
    return Satuan::when($this->search, function($q){
      $q->where('nama_satuan', 'like', "{$this->search}%");
    })
      ->orderBy($this->sortColumn, $this->sortDirection)
      ->paginate($this->perPage);
  }
  #[On('satuan-saved')]
  public function refreshTable()
  {
    unset($this->satuans);
  }

  public function confirmDelete($id)
  {
    $this->deleteId = $id;
    $this->deleteModal = true;
  }

  public function deleteConfirmed()
  {
    try {
      $satuan = Satuan::findOrFail($this->deleteId);
      $satuan->delete();

      $this->deleteModal = false;
      $this->deleteId = null;

      unset($this->satuans);

      if ($this->getPage() > 1 && $this->satuans->isEmpty()) {
        $this->previousPage();
        unset($this->satuans);
      }
    } catch (Exception $e) {
      if ($e->getCode() === '23000') {
        return Flux::toast('Satuan tidak dapat dihapus karena masih digunakan di barang.', variant: 'danger');
      }
    }
  }

  public function render()
  {
    return view('livewire.satuan.index-satuan');
  }
}
