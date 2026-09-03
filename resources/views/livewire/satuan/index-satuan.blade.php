<div>
  <h1 class="text-2xl font-semibold">Daftar Satuan</h1>
  <p class="text-sm text-zinc-500 mt-1">
    Kelola data satuan barang.
  </p>
  <div class="flex justify-end">
    <flux:button tooltip="Tambah Satuan" variant="primary" size="sm" href="" icon="plus"
      wire:click="$dispatch('create-satuan')" wire:navigate wire:loading.attr="disabled">
      Tambah Satuan
    </flux:button>
  </div>
  <flux:card class="mt-4">
    <flux:table :paginate="$this->Satuans" bleed container:class="overflow-x-auto">
      <flux:table.columns sticky>
        <flux:table.column>Nama Satuan</flux:table.column>
        <flux:table.column>Kode Satuan</flux:table.column>
        <flux:table.column>Aksi</flux:table.column>
      </flux:table.columns>

      <flux:table.rows>
        @foreach ($this->Satuans as $satuan)
        <flux:table.row wire:key="satuan-{{ $satuan->id }}" class="hover:bg-zinc-50">
          <flux:table.cell>{{ $satuan->nama_satuan }}</flux:table.cell>
          <flux:table.cell>{{ $satuan->kode_satuan }}</flux:table.cell>
          <flux:table.cell>
            <flux:button color="amber" variant="primary" align="center" size="sm" icon="pencil" tooltip="Edit Satuan"
              wire:click="$dispatch('edit-satuan', { id: {{ $satuan->id }} })"/>
            <flux:button variant="danger" icon:align="center" size="sm" icon="trash" tooltip="Hapus Satuan"
              wire:click="$dispatch('delete-satuan', { id: {{ $satuan->id }} })" wire:navigate />
          </flux:table.cell>
        </flux:table.row>
        @endforeach
      </flux:table.rows>
    </flux:table>
  </flux:card>

  <livewire:satuan.form-dialog-satuan />
</div>