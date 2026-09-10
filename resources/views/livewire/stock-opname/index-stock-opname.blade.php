<div>
  <h1 class="text-2xl font-semibold">Stock Opname</h1>
  <p class="text-sm text-zinc-500 mt-1">Kelola sesi opname, input hasil hitung fisik, dan review selisih stok.</p>

  <flux:card class="mt-4 p-4">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div>
        <flux:label>Nama Opname</flux:label>
        <flux:input wire:model="formNamaOpname" placeholder="Contoh: Opname Bulan September" />
      </div>
      <div>
        <flux:label>Tanggal Opname</flux:label>
        <flux:input type="date" wire:model="formTanggalOpname" />
      </div>
      <div>
        <flux:label>Keterangan</flux:label>
        <flux:input wire:model="formKeterangan" placeholder="Opsional" />
      </div>
    </div>
    <div class="mt-4 flex justify-end">
      <flux:button variant="primary" wire:click="createStockOpname">Buat Sesi Opname</flux:button>
    </div>
  </flux:card>

  <flux:card class="mt-6">
    <div class="mb-4">
      <h2 class="text-lg font-semibold">Daftar Sesi Opname</h2>
    </div>

    <flux:table :paginate="$this->sessions" bleed container:class="overflow-x-auto">
      <flux:table.columns sticky>
        <flux:table.column>Nama</flux:table.column>
        <flux:table.column>Tanggal</flux:table.column>
        <flux:table.column>Status</flux:table.column>
        <flux:table.column>Dibuat oleh</flux:table.column>
        <flux:table.column>Aksi</flux:table.column>
      </flux:table.columns>
      <flux:table.rows>
        @forelse ($this->sessions as $session)
        <flux:table.row wire:key="session-{{ $session->id }}">
          <flux:table.cell>{{ $session->nama_opname }}</flux:table.cell>
          <flux:table.cell>{{ $session->tanggal_opname->format('d/m/Y') }}</flux:table.cell>
          <flux:table.cell>
            <span class="inline-flex rounded-full px-2 py-1 text-xs font-medium
                                @if($session->status === 'approved') bg-green-100 text-green-700
                                @elseif($session->status === 'draft') bg-yellow-100 text-yellow-700
                                @else bg-zinc-100 text-zinc-700 @endif">
              {{ ucfirst($session->status) }}
            </span>
          </flux:table.cell>
          <flux:table.cell>{{ $session->createdBy?->name ?? '-' }}</flux:table.cell>
          <flux:table.cell>
            <flux:button size="sm" variant="primary" wire:click="loadSession({{ $session->id }})">
              Detail
            </flux:button>
          </flux:table.cell>
        </flux:table.row>
        @empty
        <flux:table.row>
          <flux:table.cell colspan="5" class="text-center text-zinc-500">Belum ada sesi stock opname.</flux:table.cell>
        </flux:table.row>
        @endforelse
      </flux:table.rows>
    </flux:table>
  </flux:card>

  @if ($selectedSession)
  <flux:card class="mt-6">
    <div class="flex items-center justify-between mb-4">
      <div>
        <h2 class="text-lg font-semibold">Detail Sesi: {{ $selectedSession->nama_opname }}</h2>
        <p class="text-sm text-zinc-500">{{ $selectedSession->tanggal_opname->format('d/m/Y') }}</p>
      </div>
      @if ($selectedSession->status === 'draft')
      <flux:button variant="primary" wire:click="approveStockOpname">Setujui & Sesuaikan Stok</flux:button>
      @endif
    </div>

    <flux:table bleed container:class="overflow-x-auto">
      <flux:table.columns sticky>
        <flux:table.column>Barang</flux:table.column>
        <flux:table.column>Stok Sistem</flux:table.column>
        <flux:table.column>Stok Fisik</flux:table.column>
        <flux:table.column>Selisih</flux:table.column>
        <flux:table.column>Keterangan</flux:table.column>
      </flux:table.columns>
      <flux:table.rows>
        @foreach ($selectedSession->details as $detail)
        <flux:table.row wire:key="detail-{{ $detail->id }}">
          <flux:table.cell>
            <div>{{ $detail->barang?->nama_barang ?? '-' }}</div>
            <div class="text-xs text-zinc-500">{{ $detail->kode_barang }}</div>
          </flux:table.cell>
          <flux:table.cell>{{ $detail->stok_sistem }}</flux:table.cell>
          <flux:table.cell>
            <flux:input wire:model="details.{{ $detail->id }}.stok_fisik" type="number" min="0" step="1" />
          </flux:table.cell>
          <flux:table.cell>
            @php
            $selisih = $detail->stok_fisik === null ? '-' : ($detail->stok_fisik - $detail->stok_sistem);
            @endphp
            {{ $selisih }}
          </flux:table.cell>
          <flux:table.cell>
            <flux:input wire:model="details.{{ $detail->id }}.keterangan" placeholder="Opsional" />
          </flux:table.cell>
        </flux:table.row>
        @endforeach
      </flux:table.rows>
    </flux:table>

    <div class="flex justify-end mt-4">
      <flux:button variant="primary" wire:click="saveDetails">Simpan Hasil Opname</flux:button>
    </div>
  </flux:card>
  @endif
</div>