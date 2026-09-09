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
      <form wire:submit.prevent="save">
        <div class="flex flex-col space-y-4">
          <div class="flex gap-2">
            <flux:field class="w-full">
              <flux:label>Kode Transaksi</flux:label>
              <flux:input wire:model="kode_transaksi" readonly disabled />
            </flux:field>
            <flux:field class="w-full">
              <flux:label>Tanggal Masuk</flux:label>
              <flux:input type="date" wire:model="tanggal_masuk" format="d-m-Y" />
              <flux:error name="tanggal_masuk" />
            </flux:field>
          </div>
          <flux:field>
            <flux:label>Barang</flux:label>
            <flux:select wire:model.live="kode_barang">
              <option value="">Pilih Barang</option>
              @foreach ($barangs as $barang)
              <option value="{{ $barang->kode_barang }}">{{ $barang->nama_barang }}</option>
              @endforeach
            </flux:select>
            <flux:error name="kode_barang" />
          </flux:field>
          <flux:field>
            <flux:input.group label="Jumlah Masuk">
              <flux:input placeholder="Masukan Jumlah Masuk" wire:model="jumlah_masuk" />
              <flux:select class="max-w-fit" wire:model.live="satuan_barang_id">
                <flux:select.option value="">Pilih Satuan
                </flux:select.option>
                @foreach ($satuanBarangs as $index=> $satuanBarang)
                <flux:select.option value="{{ $satuanBarang['id'] }}">{{$satuanBarang['nama_satuan']}}
                </flux:select.option>
                @endforeach
              </flux:select>
            </flux:input.group>
            @php
            $selectedSatuan = collect($satuanBarangs)->firstWhere('id', $satuan_barang_id);
            $satuanTerkecil = collect($satuanBarangs)->firstWhere('is_satuan_terkecil', true);
            @endphp
            @if($selectedSatuan && !($selectedSatuan['is_satuan_terkecil'] ?? false))
            <flux:badge class="w-fit" color="amber" size="sm">1 {{$selectedSatuan['nama_satuan']}} =
              {{$selectedSatuan['konversi']}} {{$satuanTerkecil['nama_satuan']}}</flux:badge>
            @endif
            <div class="flex justify-between">
              <flux:error name="jumlah_masuk" />
              <flux:error name="satuan_barang_id" />
            </div>
          </flux:field>
          <flux:field>
            <flux:textarea label="Keterangan" placeholder="Masukan Keterangan" wire:model="keterangan" />
          </flux:field>
        </div>
        <div class="flex">
          <flux:spacer />
          <flux:button type="submit" class="mt-4" variant="primary">Simpan</flux:button>
        </div>
      </form>
    </div>
  </flux:modal>
</div>