<div>
  <div>
    <h1 class="text-2xl font-semibold">Daftar User</h1>
    <p class="text-sm text-zinc-500 mt-1">Kelola User Yang terdaftar</p>
  </div>
  <div class="flex items-center justify-end">
    <flux:button icon="plus" variant="primary" size="sm" wire:click="$dispatch('create-user')">Tambah User</flux:button>
  </div>
  <flux:card class="mt-4">
    <div class="flex items-center gap-2 mb-2">
      <div class="flex items-center gap-2">
        <flux:label>Page</flux:label>
        <flux:select class="w-20" wire:model.live="perPage" size="sm">
          <flux:select.option value="5">5</flux:select.option>
          <flux:select.option value="10">10</flux:select.option>
          <flux:select.option value="25">25</flux:select.option>
          <flux:select.option value="50">50</flux:select.option>
        </flux:select>
      </div>
      <div class="w-40">
        <flux:input placeholder="Cari User..." wire:model.live.debounce.900ms="search" size="sm" />
      </div>
    </div>
    <flux:table :paginate="$this->users" bleed container:class="overflow-x-auto">
      <flux:table.columns>
        <flux:table.column sortable :sorted="$sortBy === 'name'" :direction="$sortDirection" wire:click="sort('name')">
          Nama</flux:table.column>
        <flux:table.column sortable :sorted="$sortBy === 'email'" :direction="$sortDirection"
          wire:click="sort('email')">Email</flux:table.column>
        <flux:table.column>Role</flux:table.column>
        <flux:table.column></flux:table.column>
      </flux:table.columns>
      <flux:table.rows>
        @forelse ($this->users as $user)
        <flux:table.row wire:key="user-{{ $user->id }}" class="hover:bg-zinc-50">
          <flux:table.cell>{{ $user->name }}</flux:table.cell>
          <flux:table.cell>{{ $user->email }}</flux:table.cell>
          <flux:table.cell>{{ $user->roles->pluck('name')->implode(', ') }}</flux:table.cell>
          <flux:table.cell>
            <flux:button color="amber" variant="primary" align="center" size="sm" icon="pencil" tooltip="Edit User"
              wire:click="$dispatch('edit-user', { userId: '{{ $user->id }}' })" />
            <flux:button variant="danger" icon:align="center" size="sm" icon="trash" tooltip="Hapus User"
              wire:click="confirmDelete({{ $user->id }})" />
          </flux:table.cell>
        </flux:table.row>
        @empty
        <flux:table.row>
          <flux:table.cell colspan="3" class="text-center text-zinc-500">
            Tidak ada data satuan.
          </flux:table.cell>
        </flux:table.row>
        @endforelse
      </flux:table.rows>
    </flux:table>
  </flux:card>
  <livewire:user.form-dialog-user />

  <flux:modal wire:model="deleteModal" class="md:w-96">
    <div class="space-y-6">
      <div>
        <flux:heading size="lg">Hapus User?</flux:heading>
        <flux:text class="mt-2">Data user yang dihapus tidak dapat dikembalikan.</flux:text>
      </div>
      <div class="flex justify-end gap-2">
        <flux:button wire:click="$set('deleteModal', false)">Batal</flux:button>
        <flux:button variant="danger" wire:click="deleteConfirmed">Hapus</flux:button>
      </div>
    </div>
  </flux:modal>
</div>