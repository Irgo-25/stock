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
          <flux:label badge="required">Satuan Terkecil</flux:label>
          <flux:text class="text-sm text-zinc-500">Dasar semua konversi barang.</flux:text>
          <flux:select wire:model="satuanTerkecilId" placeholder="Pilih satuan terkecil">
            @foreach ($satuans as $satuan)
            <flux:select.option value="{{ $satuan->id }}">{{ $satuan->nama_satuan }}</flux:select.option>
            @endforeach
          </flux:select>
          <flux:error name="satuanTerkecilId" />
        </flux:field>
        <flux:field>
          <div class="flex items-center justify-between">
            <div>
              <flux:label>Satuan Turunan</flux:label>
              <flux:text class="text-sm text-zinc-500">Contoh: 1 dus = 12 satuan terkecil.</flux:text>
            </div>
            <flux:button type="button" size="sm" icon="plus" wire:click="addSatuanTurunan">
              Tambah Satuan
            </flux:button>
          </div>

          <div class="space-y-3 mt-3">
            @forelse ($satuanTurunan as $index => $unit)
            <div wire:key="satuan-turunan-{{ $index }}" class="flex items-start gap-2">
              <div class="flex-1">
                <flux:select wire:model="satuanTurunan.{{ $index }}.satuan_id" placeholder="Pilih satuan">
                  @foreach ($satuans as $satuan)
                  <flux:select.option value="{{ $satuan->id }}">{{ $satuan->nama_satuan }}</flux:select.option>
                  @endforeach
                </flux:select>
              </div>
              <div class="w-36">
                <flux:input.group>
                  <flux:input type="number" min="2" wire:model="satuanTurunan.{{ $index }}.konversi"
                    placeholder="Konversi" />
                  <flux:input.group.suffix>
                    {{ $satuans->firstWhere('id', $satuanTerkecilId)?->kode_satuan ?? 'satuan terkecil' }}
                  </flux:input.group.suffix>
                </flux:input.group>
              </div>
              <flux:button type="button" variant="danger" size="sm" icon="trash" tooltip="Hapus satuan"
                wire:click="removeSatuanTurunan({{ $index }})" />
            </div>
            @empty
            <flux:text class="text-sm text-zinc-500">Belum ada satuan turunan.</flux:text>
            @endforelse
          </div>
          <flux:error name="satuanTurunan" />
          @foreach ($satuanTurunan as $index => $unit)
          <flux:error name="satuanTurunan.{{ $index }}.satuan_id" />
          <flux:error name="satuanTurunan.{{ $index }}.konversi" />
          @endforeach
        </flux:field>
        <div class="flex">
          <flux:spacer />
          <flux:button type="submit" variant="primary">Simpan</flux:button>
        </div>
      </form>
    </div>
  </flux:modal>
</div>