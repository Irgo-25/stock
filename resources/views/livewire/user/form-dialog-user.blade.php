<div>
  <flux:modal wire:model="modal" name="edit-profile" class="md:w-96">
    <form wire:submit="save">
      <div class="space-y-6">
        <div>
          <flux:heading size="lg">{{ $mode === 'create' ? 'Tambah User Baru' : 'Ubah User' }}</flux:heading>
          <flux:text class="mt-2">
            {{ $mode === 'create' ? 'Masukan Data User Baru' : 'Ubah Data User Yang Sudah Ada' }}
          </flux:text>
        </div>
        <flux:field>
          <flux:input type="text" label="Name" wire:model="name" placeholder="e.g. John Doe" />
        </flux:field>
        <flux:field>
          <flux:input label="Email" wire:model="email" placeholder="e.g. xxxxx@gmail.com" />
        </flux:field>
        <flux:field>
          <flux:input type="password" label="Password" wire:model="password" placeholder="Masukan Password" viewable />
        </flux:field>
        <flux:field>
          <flux:select size="md" label="Role" wire:model="role_id">
            <flux:select.option>Pilih Role</flux:select.option>
            @foreach ($roles as $role)
            <flux:select.option value="{{ $role->id }}">{{$role->name}}</flux:select.option>
            @endforeach
          </flux:select>
        </flux:field>
        <div class="flex">
          <flux:spacer />
          <flux:button type="submit" variant="primary">Save changes</flux:button>
        </div>
      </div>
    </form>
  </flux:modal>
</div>