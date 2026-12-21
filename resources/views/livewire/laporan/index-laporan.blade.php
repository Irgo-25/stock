<div>
  <h1 class="text-2xl font-semibold">Laporan {{ $reportLabel }}</h1>
  <p class="text-sm text-zinc-500 mt-1">Kelola dan ekspor laporan {{ strtolower($reportLabel) }} sesuai periode dan
    pencarian.</p>
   @if (session('laporan_message'))
     <div class="alert">{{ session('laporan_message') }}</div>
   @endif
  <flux:card class="mt-4 p-4">
    <div class="flex flex-wrap gap-2 mb-4">
      <flux:button variant="{{ $reportType === 'barang-masuk' ? 'primary' : 'outline' }}"
        wire:click="setReportType('barang-masuk')" size="sm">
        Barang Masuk
      </flux:button>
      <flux:button variant="{{ $reportType === 'barang-keluar' ? 'primary' : 'outline' }}"
        wire:click="setReportType('barang-keluar')" size="sm">
        Barang Keluar
      </flux:button>
      <flux:button variant="{{ $reportType === 'stock-opname' ? 'primary' : 'outline' }}"
        wire:click="setReportType('stock-opname')" size="sm">
        Stock Opname
      </flux:button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
      <div>
        <flux:label>Mulai</flux:label>
        <flux:input type="date" wire:model="startDate" />
      </div>
      <div>
        <flux:label>Sampai</flux:label>
        <flux:input type="date" wire:model.live.debounce.500ms="endDate" />
      </div>
      <div class="md:col-span-2">
        <flux:label>Cari</flux:label>
        <flux:input wire:model.live.debounce.500ms="search" placeholder="Kode, nama barang, referensi..." />
      </div>
    </div>

    <div class="mt-4 flex justify-end gap-2">
      <flux:button variant="primary" wire:loading.attr="disabled" wire:click="exportExcel">Export Excel</flux:button>
      <flux:button variant="outline" wire:loading.attr="disabled" wire:click="exportPdf">Export PDF</flux:button>
    </div>
  </flux:card>

  <flux:card class="mt-6">
    <div class="mb-4">
      <h2 class="text-lg font-semibold">Data {{ $reportLabel }}</h2>
    </div>

    <flux:table bleed container:class="overflow-x-auto">
      <flux:table.columns sticky>
        @if ($reportType === 'stock-opname')
        <flux:table.column>Tanggal</flux:table.column>
        <flux:table.column>Nama Opname</flux:table.column>
        <flux:table.column>Barang</flux:table.column>
        <flux:table.column>Stok Sistem</flux:table.column>
        <flux:table.column>Stok Fisik</flux:table.column>
        <flux:table.column>Selisih</flux:table.column>
        <flux:table.column>Status</flux:table.column>
        <flux:table.column>Keterangan</flux:table.column>
        @else
        <flux:table.column>Tanggal</flux:table.column>
        <flux:table.column>Kode Transaksi</flux:table.column>
        <flux:table.column>Barang</flux:table.column>
        <flux:table.column>Jumlah</flux:table.column>
        <flux:table.column>Satuan</flux:table.column>
        <flux:table.column>Keterangan</flux:table.column>
        @endif
      </flux:table.columns>
      <flux:table.rows>
        @forelse ($rows as $row)
        <flux:table.row>
          @if ($reportType === 'stock-opname')
          <flux:table.cell>{{ $row['tanggal'] ?? '-' }}</flux:table.cell>
          <flux:table.cell>{{ $row['referensi'] ?? '-' }}</flux:table.cell>
          <flux:table.cell>
            <div>{{ $row['barang'] ?? '-' }}</div>
            <div class="text-xs text-zinc-500">{{ $row['kode_barang'] ?? '-' }}</div>
          </flux:table.cell>
          <flux:table.cell>{{ $row['stok_sistem'] ?? '-' }}</flux:table.cell>
          <flux:table.cell>{{ $row['stok_fisik'] ?? '-' }}</flux:table.cell>
          <flux:table.cell>{{ $row['selisih'] ?? '-' }}</flux:table.cell>
          <flux:table.cell>{{ $row['status'] ?? '-' }}</flux:table.cell>
          <flux:table.cell>{{ $row['keterangan'] ?? '-' }}</flux:table.cell>
          @else
          <flux:table.cell>{{ $row['tanggal'] ?? '-' }}</flux:table.cell>
          <flux:table.cell>{{ $row['referensi'] ?? '-' }}</flux:table.cell>
          <flux:table.cell>
            <div>{{ $row['barang'] ?? '-' }}</div>
            <div class="text-xs text-zinc-500">{{ $row['kode_barang'] ?? '-' }}</div>
          </flux:table.cell>
          <flux:table.cell>{{ $row['jumlah'] ?? '-' }}</flux:table.cell>
          <flux:table.cell>{{ $row['satuan'] ?? '-' }}</flux:table.cell>
          <flux:table.cell>{{ $row['keterangan'] ?? '-' }}</flux:table.cell>
          @endif
        </flux:table.row>
        @empty
        <flux:table.row>
          <flux:table.cell colspan="{{ $reportType === 'stock-opname' ? 8 : 6 }}" class="text-center text-zinc-500">
            Tidak ada data sesuai filter.
          </flux:table.cell>
        </flux:table.row>
        @endforelse
      </flux:table.rows>
    </flux:table>
    {{ $rows->links() }}
  </flux:card>
</div>