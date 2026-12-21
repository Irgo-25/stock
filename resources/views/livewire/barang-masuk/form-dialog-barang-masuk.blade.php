<div class="rounded-[30px] shadow-[0_25px_70px_-20px_rgba(15,23,42,0.45)] backdrop-blur-sm">
  <flux:modal wire:model="modal" class="w-full max-w-4xl">
    <div class="space-y-3 rounded-3xl p-2 sm:p-4">
      <div
        class="overflow-hidden rounded-2xl bg-linear-to-r from-cyan-600 via-violet-500 to-cyan-500 py-2 px-4 text-white shadow-lg shadow-indigo-500/20">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
          <div>
            <flux:heading size="lg" class="mt-1 text-white">
              {{ $mode === 'create' ? 'Tambah Barang Masuk' : 'Edit Barang Masuk' }}
            </flux:heading>
          </div>
        </div>
        <flux:text class="mt-1 text-sm text-indigo-100">
          {{ $mode === 'create' ? 'Lengkapi data barang masuk' : 'Perbarui data barang masuk yang sudah ada.' }}
        </flux:text>
      </div>

      <form wire:submit.prevent="save" class="space-y-1">
        <div class="grid gap-3 lg:grid-cols-2">
          <flux:field>
            <flux:label>Kode Transaksi</flux:label>
            <flux:input wire:model="kode_transaksi" readonly disabled class="bg-slate-100 text-slate-700" />
          </flux:field>

          <flux:field>
            <flux:label>Tanggal Masuk</flux:label>
            <flux:input type="date" wire:model="tanggal_masuk" format="d-m-Y" class="text-slate-700" />
            <flux:error name="tanggal_masuk" />
          </flux:field>
        </div>

        <div class="grid gap-4 lg:grid-cols-2 lg:items-end">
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
              <flux:input placeholder="Masukan Jumlah Masuk" wire:model.live="jumlah_masuk" class="text-slate-700" />
              <flux:select class="max-w-fit" wire:model.live="satuan_barang_id">
                <flux:select.option value="">Pilih Satuan</flux:select.option>
                @foreach ($satuanBarangs as $satuanBarang)
                <flux:select.option value="{{ $satuanBarang['id'] }}">{{ $satuanBarang['nama_satuan'] }}
                </flux:select.option>
                @endforeach
              </flux:select>
            </flux:input.group>
        </div>
        <div class="mt-2 flex flex-col gap-1">
          <flux:error name="jumlah_masuk" />
          <flux:error name="satuan_barang_id" />
        </div>
        </flux:field>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm ring-1 ring-slate-100">
          <div class="mb-4 flex items-center justify-between gap-3">
            <div class="text-sm font-semibold text-slate-700">Informasi Stok</div>
            @php
            $selectedSatuan = collect($satuanBarangs)->firstWhere('id', $satuan_barang_id);
            $satuanTerkecil = collect($satuanBarangs)->firstWhere('is_satuan_terkecil', true);
            @endphp

            @if($selectedSatuan && !($selectedSatuan['is_satuan_terkecil'] ?? false))
            <flux:badge class="w-fit" color="amber" size="sm">
              1 {{ $selectedSatuan['nama_satuan'] }} = {{ $selectedSatuan['konversi'] }}
              {{ $satuanTerkecil['nama_satuan'] ?? '-' }}
            </flux:badge>
            @endif
            <flux:badge color="green" size="sm">{{ $currentUnit ?? 'Satuan' }}</flux:badge>
          </div>

          <div class="grid gap-3 sm:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
              <div class="text-[10px] font-semibold uppercase tracking-[0.2em] text-slate-500">Stok Awal</div>
              <div class="mt-3 flex items-end justify-between gap-3">
                <span class="text-xl font-bold text-slate-800">{{ $currentStock ?? 0 }}</span>
                <span class="text-sm text-slate-500">{{ $currentUnit ?? '-' }}</span>
              </div>
            </div>

            <div class="rounded-2xl border border-emerald-200 bg-linear-to-br from-emerald-50 to-emerald-100 p-4">
              <div class="text-[10px] font-semibold uppercase tracking-[0.2em] text-emerald-700">Stok Akhir</div>
              <div class="mt-3 flex items-end justify-between gap-3">
                <span class="text-xl font-bold text-emerald-700">{{ $totalStock ?? 0 }}</span>
                <span class="text-sm text-emerald-700/80">{{ $currentUnit ?? '-' }}</span>
              </div>
            </div>
          </div>
        </div>
        <flux:field>
          <flux:textarea label="Keterangan" placeholder="Masukan Keterangan" wire:model="keterangan" />
        </flux:field>

        <div class="flex justify-end pt-2">
          <flux:button type="submit" variant="primary"
            class="w-full rounded-xl px-5 py-2.5 text-sm font-semibold shadow-lg shadow-indigo-500/20 sm:w-auto">
            Simpan
          </flux:button>
        </div>
      </form>
    </div>
  </flux:modal>
</div>