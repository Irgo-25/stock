<?php

namespace App\Livewire\Satuan;

use App\Models\Satuan;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class IndexSatuan extends Component
{
  use WithPagination;
  #[Computed]
  public function Satuans()
  {
    return Satuan::latest()->paginate(5);
  }
  #[On('satuan-saved')]
  public function refreshTable()
  {
    unset($this->satuans);
  }

  public function render()
  {
    return view('livewire.satuan.index-satuan');
  }
}
