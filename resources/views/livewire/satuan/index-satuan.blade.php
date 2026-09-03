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
    <flux:table bleed container:class="overflow-x-auto">
      <flux:table.columns>
        <flux:table.column>Customer</flux:table.column>
        <flux:table.column>Date</flux:table.column>
        <flux:table.column>Status</flux:table.column>
        <flux:table.column>Amount</flux:table.column>
      </flux:table.columns>

      <flux:table.rows>
        <flux:table.row>
          <flux:table.cell>Lindsey Aminoff</flux:table.cell>
          <flux:table.cell>Jul 29, 10:45 AM</flux:table.cell>
          <flux:table.cell class="py-0">
            <flux:badge color="green" size="sm">Paid</flux:badge>
          </flux:table.cell>
          <flux:table.cell variant="strong">$49.00</flux:table.cell>
        </flux:table.row>

        <flux:table.row>
          <flux:table.cell>Hanna Lubin</flux:table.cell>
          <flux:table.cell>Jul 28, 2:15 PM</flux:table.cell>
          <flux:table.cell class="py-0">
            <flux:badge color="green" size="sm">Paid</flux:badge>
          </flux:table.cell>
          <flux:table.cell variant="strong">$312.00</flux:table.cell>
        </flux:table.row>

        <flux:table.row>
          <flux:table.cell>Kianna Bushevi</flux:table.cell>
          <flux:table.cell>Jul 30, 4:05 PM</flux:table.cell>
          <flux:table.cell class="py-0">
            <flux:badge color="zinc" size="sm">Refunded</flux:badge>
          </flux:table.cell>
          <flux:table.cell variant="strong">$132.00</flux:table.cell>
        </flux:table.row>

        <flux:table.row>
          <flux:table.cell>Gustavo Geidt</flux:table.cell>
          <flux:table.cell>Jul 27, 9:30 AM</flux:table.cell>
          <flux:table.cell class="py-0">
            <flux:badge color="green" size="sm">Paid</flux:badge>
          </flux:table.cell>
          <flux:table.cell variant="strong">$31.00</flux:table.cell>
        </flux:table.row>
      </flux:table.rows>
    </flux:table>
  </flux:card>

  <livewire:satuan.form-dialog-satuan />
</div>