<div>
  <flux:modal wire:model="modal" class="md:w-2xl">
    <div class="space-y-6">
      <div>
        <flux:heading size="lg">
          {{ $mode === 'create' ? 'Tambah Barang' : 'Edit Barang' }}
        </flux:heading>
        <flux:text class="mt-2">{{ $mode === 'create' ? 'Tambahkan barang baru' : 'Ubah barang yang sudah ada' }}
        </flux:text>
      </div>
      <form wire:submit.prevent="save" class="space-y-4">
        <flux:field>
          <flux:label>Kode Transaksi</flux:label>
          <flux:input wire:model="kode_transaksi" readonly />
        </flux:field>
        <flux:field>
          <flux:label>Tanggal Masuk</flux:label>
          <flux:input type="date" wire:model="tanggal_masuk" format="d-m-Y" />
        </flux:field>
        <flux:field>
          <flux:label>Barang</flux:label>
          <flux:select wire:model="kode_barang">
            <option value="">Pilih Barang</option>
            @foreach ($barangs as $barang)
            <option value="{{ $barang->kode_barang }}">{{ $barang->nama_barang }}</option>
            @endforeach
          </flux:select>
        </flux:field>
        <div class="flex">
          <flux:spacer />
          <flux:button type="submit" variant="primary">Simpan</flux:button>
        </div>
      </form>
    </div>
  </flux:modal>
</div>