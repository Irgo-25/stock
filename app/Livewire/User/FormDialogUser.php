<?php

namespace App\Livewire\User;

use App\Models\User;
use Flux\Flux;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\On;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class FormDialogUser extends Component
{
  public $user;
  public $modal = false;
  public $mode = 'create';
  public $role_id;

  public $name = '', $email = '', $password = '';


  protected function rules(): array
  {
    return [
      'name' => ['required', 'string', 'max:100'],
      'email' => ['required', 'email:rfc,dns', Rule::unique('users', 'email')->ignore($this->user?->id)],
      'password' => ['min:8', $this->mode === 'create' ? 'required' : 'nullable'],
      'role_id' => ['required', Rule::exists('roles', 'id')],
    ];
  }

  protected function messages(): array
  {
    return [
      'name.required' => "Nama wajib diisi",
      'name.string' => "Nama hanya bisa text",
      'email.required' => "Email wajib diisi",
      'email.email' => "Format email tidak sesuai",
      'email.unique' => "email sudah pernah digunakan",
      'password.required' => "Password wajib diisi",
      'password.min' => "Password minimal 8 karakter",
      'role_id.required' => "Role wajib dipilih",
      'role_id.exists' => "Role tidak valid",
    ];
  }

  public function resetForm()
  {
    $this->reset(['name', 'email', 'password', 'role_id']);
    $this->resetValidation();
  }

  public function updatedModal($value): void
  {
    if (! $value) {
      $this->resetForm();
    }
  }
  #[On('create-user')]
  public function createUser()
  {
    $this->user = null;
    $this->mode = 'create';
    $this->modal = true;
  }

  #[On('edit-user')]
  public function editUser($userId): void
  {

    $user = User::with('roles')->findOrFail($userId);
    $this->user = $user;
    $this->mode = 'edit';
    $this->name = $user->name;
    $this->email = $user->email;
    $this->role_id = $user->roles->first()?->id;
    $this->modal = true;
  }
  public function save()
  {
    $this->validate();

    DB::transaction(function () {
      $role = Role::findOrFail($this->role_id);

      if ($this->mode === 'create') {
        $user = new User;
        $user->name = $this->name;
        $user->email = $this->email;
        $user->password = bcrypt($this->password);
        $user->save();
        $user->assignRole($role);

        Flux::toast('User berhasil dibuat', variant: 'success');
      } else {
        $this->user->name = $this->name;
        $this->user->email = $this->email;

        if (filled($this->password)) {
          $this->user->password = bcrypt($this->password);
        }

        $this->user->save();
        $this->user->syncRoles([$role]);

        Flux::toast('User berhasil diubah', variant: 'success');
      }
    });

    $this->modal = false;
    $this->resetForm();
    $this->dispatch('user-saved');
  }
  public function render()
  {
    $roles = Role::query()->get();
    return view('livewire.user.form-dialog-user', [
      'roles' => $roles
    ]);
  }
}
