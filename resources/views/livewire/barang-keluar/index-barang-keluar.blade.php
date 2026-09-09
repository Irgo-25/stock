<div>
  <h1 class="text-2xl font-semibold">Daftar Barang Keluar</h1>
  <p class="text-sm text-zinc-500 mt-1">Kelola transaksi barang keluar.</p>
  <div class="flex justify-end">
    <flux:button tooltip="Tambah Barang Keluar" variant="primary" size="sm" icon="plus"
      wire:click="$dispatch('create-barang-keluar')" wire:loading.attr="disabled">
      Tambah Barang Keluar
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
        <flux:input placeholder="Cari transaksi..." wire:model.live.debounce.900ms="search" size="sm" />
      </div>
    </div>
    <flux:table :paginate="$this->barangKeluars" bleed container:class="overflow-x-auto">
      <flux:table.columns sticky>
        <flux:table.column>
          <button type="button" class="flex items-center gap-1" wire:click="toggleSort('kode_transaksi')">
            Kode Transaksi
            @if ($sortColumn === 'kode_transaksi')
            <flux:icon :name="$sortDirection === 'asc' ? 'chevron-up' : 'chevron-down'" class="size-4" />
            @endif
          </button>
        </flux:table.column>
        <flux:table.column>
          <button type="button" class="flex items-center gap-1" wire:click="toggleSort('tanggal_keluar')">
            Tanggal Keluar
            @if ($sortColumn === 'tanggal_keluar')
            <flux:icon :name="$sortDirection === 'asc' ? 'chevron-up' : 'chevron-down'" class="size-4" />
            @endif
          </button>
        </flux:table.column>
        <flux:table.column>Barang</flux:table.column>
        <flux:table.column>
          <button type="button" class="flex items-center gap-1" wire:click="toggleSort('jumlah_keluar')">
            Jumlah
            @if ($sortColumn === 'jumlah_keluar')
            <flux:icon :name="$sortDirection === 'asc' ? 'chevron-up' : 'chevron-down'" class="size-4" />
            @endif
          </button>
        </flux:table.column>
        <flux:table.column>Satuan</flux:table.column>
        <flux:table.column>Keterangan</flux:table.column>
        <flux:table.column>Aksi</flux:table.column>
      </flux:table.columns>
      <flux:table.rows>
        @forelse ($this->barangKeluars as $barangKeluar)
        <flux:table.row wire:key="barang-keluar-{{ $barangKeluar->kode_transaksi }}" class="hover:bg-zinc-50">
          <flux:table.cell>{{ $barangKeluar->kode_transaksi }}</flux:table.cell>
          <flux:table.cell>{{ $barangKeluar->tanggal_keluar->format('d/m/Y') }}</flux:table.cell>
          <flux:table.cell>
            <div>{{ $barangKeluar->barang->nama_barang }}</div>
            <div class="text-xs text-zinc-500">{{ $barangKeluar->kode_barang }}</div>
          </flux:table.cell>
          <flux:table.cell>{{ $barangKeluar->jumlah_keluar }}</flux:table.cell>
          <flux:table.cell>{{ $barangKeluar->satuan->nama_satuan }}</flux:table.cell>
          <flux:table.cell>{{ $barangKeluar->keterangan ?: '-' }}</flux:table.cell>
          <flux:table.cell>
            <flux:button color="amber" variant="primary" size="sm" icon="pencil" tooltip="Edit Barang Keluar"
              wire:click="$dispatch('edit-barang-keluar', { kodeTransaksi: '{{ $barangKeluar->kode_transaksi }}' })" />
            <flux:button variant="danger" size="sm" icon="trash" tooltip="Hapus Barang Keluar"
              wire:click="confirmDelete('{{ $barangKeluar->kode_transaksi }}')" />
          </flux:table.cell>
        </flux:table.row>
        @empty
        <flux:table.row>
          <flux:table.cell colspan="7" class="text-center text-zinc-500">Tidak ada data barang keluar.</flux:table.cell>
        </flux:table.row>
        @endforelse
      </flux:table.rows>
    </flux:table>
  </flux:card>

  <livewire:barang-keluar.form-dialog-barang-keluar />

  <flux:modal wire:model="deleteModal" class="md:w-96">
    <div class="space-y-6">
      <div>
        <flux:heading size="lg">Hapus Barang Keluar?</flux:heading>
        <flux:text class="mt-2">Data transaksi yang dihapus tidak dapat dikembalikan.</flux:text>
      </div>
      <div class="flex justify-end gap-2">
        <flux:button wire:click="$set('deleteModal', false)">Batal</flux:button>
        <flux:button variant="danger" wire:click="deleteConfirmed">Hapus</flux:button>
      </div>
    </div>
  </flux:modal>
</div>