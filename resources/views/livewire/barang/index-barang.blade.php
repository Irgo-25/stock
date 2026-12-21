<div>
  <h1 class="text-2xl font-semibold">Daftar Barang</h1>
  <p class="text-sm text-zinc-500 mt-1">Kelola data barang.</p>
  <div class="flex justify-end">
    <flux:button tooltip="Tambah Barang" variant="primary" size="sm" icon="plus"
      wire:click="$dispatch('create-barang')">
      Tambah Barang
    </flux:button>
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
        <flux:input placeholder="Cari barang..." wire:model.live.debounce.900ms="search" size="sm" />
      </div>
    </div>
    <flux:table :paginate="$this->barangs" bleed container:class="overflow-x-auto">
      <flux:table.columns sticky>
        <flux:table.column sortable :sorted="$sortBy === 'kode_barang'" :direction="$sortDirection" wire:click="sort('kode_barang')">
          Kode Barang
        </flux:table.column>
        <flux:table.column sortable :sorted="$sortBy === 'nama_barang'" :direction="$sortDirection" wire:click="sort('nama_barang')">
          Nama Barang
        </flux:table.column>
        <flux:table.column sortable :sorted="$sortBy === 'stok'" :direction="$sortDirection" wire:click="sort('stok')">
          Stok
        </flux:table.column>
        <flux:table.column sortable :sorted="$sortBy === 'satuan'" :direction="$sortDirection" wire:click="sort('satuan')">
          Satuan
        </flux:table.column>
        <flux:table.column>Aksi</flux:table.column>
      </flux:table.columns>
      <flux:table.rows>
        @forelse ($this->barangs as $barang)
        <flux:table.row wire:key="barang-{{ $barang->kode_barang }}" class="hover:bg-zinc-50">
          <flux:table.cell>{{ $barang->kode_barang }}</flux:table.cell>
          <flux:table.cell>{{ $barang->nama_barang }}</flux:table.cell>
          <flux:table.cell>{{ $barang->stok }}</flux:table.cell>
          <flux:table.cell>{{ $barang->satuan->nama_satuan }}</flux:table.cell>
          <flux:table.cell>
            <flux:button color="amber" variant="primary" size="sm" icon="pencil" tooltip="Edit Barang"
              wire:click="$dispatch('edit-barang', { kodeBarang: '{{ $barang->kode_barang }}' })" />
            <flux:button variant="danger" size="sm" icon="trash" tooltip="Hapus Barang"
              wire:click="confirmDelete('{{ $barang->kode_barang }}')" />
          </flux:table.cell>
        </flux:table.row>
        @empty
        <flux:table.row>
          <flux:table.cell colspan="5" class="text-center text-zinc-500">Tidak ada data barang.</flux:table.cell>
        </flux:table.row>
        @endforelse
      </flux:table.rows>
    </flux:table>
  </flux:card>
  <livewire:barang.form-dialog-barang />

  <flux:modal wire:model="deleteModal" class="md:w-96">
    <div class="space-y-6">
      <div>
        <flux:heading size="lg">Hapus Barang?</flux:heading>
        <flux:text class="mt-2">Data barang yang dihapus tidak dapat dikembalikan.</flux:text>
      </div>
      <div class="flex justify-end gap-2">
        <flux:button wire:click="$set('deleteModal', false)">Batal</flux:button>
        <flux:button variant="danger" wire:click="deleteConfirmed">Hapus</flux:button>
      </div>
    </div>
  </flux:modal>
</div>