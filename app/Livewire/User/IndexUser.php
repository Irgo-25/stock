<?php

namespace App\Livewire\User;

use App\Models\User;
use Flux\Flux;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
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
  public $deleteId;
  public $deleteModal = false;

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
    if ($this->sortBy === $column) {
      $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
    } else {
      $this->sortBy = $column;
      $this->sortDirection = 'asc';
    }
    $this->resetPage();
    unset($this->users);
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

  public function confirmDelete($id)
  {
    if ((int) $id === (int) auth()->id()) {
      Flux::toast('Anda tidak dapat menghapus akun yang sedang digunakan.', variant: 'danger');
      return;
    }

    $this->deleteId = $id;
    $this->deleteModal = true;
  }

  public function deleteConfirmed()
  {
    if (! $this->deleteId) {
      $this->deleteModal = false;
      return;
    }

    if ((int) $this->deleteId === (int) auth()->id()) {
      $this->deleteModal = false;
      $this->deleteId = null;
      Flux::toast('Anda tidak dapat menghapus akun yang sedang digunakan.', variant: 'danger');
      return;
    }

    try {
      DB::transaction(function () {
        $user = User::findOrFail($this->deleteId);
        $user->syncRoles([]);
        $user->delete();
      });

      $this->deleteModal = false;
      $this->deleteId = null;
      unset($this->users);

      if ($this->getPage() > 1 && $this->users->isEmpty()) {
        $this->previousPage();
        unset($this->users);
      }

      Flux::toast('User berhasil dihapus.', variant: 'success');
    } catch (QueryException) {
      $this->deleteModal = false;
      $this->deleteId = null;
      Flux::toast('User tidak dapat dihapus karena masih digunakan oleh data lain.', variant: 'danger');
    }
  }

  public function render()
  {
    return view('livewire.user.index-user');
  }
}
