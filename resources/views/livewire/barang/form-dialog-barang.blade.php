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
          <flux:label>Kode Barang</flux:label>
          <flux:input wire:model="kode_barang" readonly />
        </flux:field>
        <flux:field>
          <flux:label badge="required">Nama Barang</flux:label>
          <flux:input placeholder="e.g. Pulpen" wire:model="nama_barang" autofocus />
          <flux:error name="nama_barang" />
        </flux:field>
        <flux:field>
          <flux:label badge="required">Satuan</flux:label>
          <flux:text>Tentukan satuan terkecil dari barang ini</flux:text>
          <flux:select wire:model="satuanTerkecilId">
            <flux:select.option value="">Pilih satuan terkecil</flux:select.option>
            @foreach ($satuans as $satuan)
            <flux:select.option value="{{ $satuan->id }}">{{ $satuan->nama_satuan }}</flux:select.option>
            @endforeach
          </flux:select>
          <flux:error name="satuanTerkecilId" />
        </flux:field>
        <flux:field>
          <div class="flex items-center justify-between">
            <div>
              <flux:label badge="required">Satuan Turunan</flux:label>
              <flux:text>Contoh: 1 lusin = 12 Pcs</flux:text>
            </div>
            <flux:button type="button" variant="primary" color="amber" size="sm" icon="plus"
              wire:click="addSatuanTurunan">
              Satuan Turunan
            </flux:button>
          </div>
        </flux:field>
        <flux:field>
          <div class="space-y-2">
            @forelse ($satuanTurunan as $index => $unit)
            <div wire:key="satuan-turunan-{{ $index }}" class="flex items-center justify-start gap-2">
              <div class="w-56">
                <flux:select wire:model="satuanTurunan.{{ $index }}.satuan_id">
                  <flux:select.option value="">Pilih satuan turunan</flux:select.option>
                  @foreach ($satuans as $satuan)
                  <flux:select.option value="{{ $satuan->id }}" :disabled="$satuan->id == $satuanTerkecilId">
                    {{ $satuan->nama_satuan }}
                  </flux:select.option>
                  @endforeach
                </flux:select>
                <flux:error name="satuanTurunan.{{ $index }}.satuan_id" />
              </div>
              <div class="w-44">
                <flux:input.group>
                  <flux:input type="number" min="2" wire:model="satuanTurunan.{{ $index }}.konversi"
                    placeholder="Konversi" />
                    <flux:input.group.suffix>
                      {{ $satuans->firstWhere('id', $satuanTerkecilId)?->kode_satuan ?? '-' }}
                    </flux:input.group.suffix>
                  </flux:input.group>
                  <flux:error name="satuanTurunan.{{ $index }}.konversi" />
              </div>
              <flux:button type="button" variant="danger" size="sm" icon="trash" tooltip="Hapus Satuan Turunan"
                wire:click="removeSatuanTurunan({{ $index }})" />
            </div>
            @empty
            <flux:text>Belum ada satuan turunan</flux:text>
            @endforelse
          </div>
        </flux:field>
        <div class="flex">
          <flux:spacer />
          <flux:button type="submit" variant="primary">Simpan</flux:button>
        </div>
      </form>
    </div>
  </flux:modal>
</div>