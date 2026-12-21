<?php

namespace App\Livewire\User;

use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class IndexUser extends Component
{
  use WithPagination;
  public $perPage = 5;
  public $sortBy = 'name';
  public $sortDirection = 'asc';
  public $search = '';

  public function sort($column)
  {
    if ($this->sortBy === $column) {
      $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
    } else {
      $this->sortBy = $column;
      $this->sortDirection = 'asc';
    }
    $this->resetPage();
    unset($this->satuans);
  }
  public function mount()
  {
    abort_unless(
      auth()->user()->hasRole('Administrator'),
      403
    );
  }

  #[Computed]
  #[On('user-saved')]
  public function users()
  {
    return User::with('roles')->when($this->search, function ($q) {
      $q->where('name', 'like', "{$this->search}%");
    })
      ->orderBy($this->sortBy, $this->sortDirection)
      ->paginate($this->perPage);
  }
  public function render()
  {
    return view('livewire.user.index-user');
  }
}
