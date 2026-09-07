<div>
  <flux:modal wire:model="modal" class="md:w-96">
    <div class="space-y-6">
      <div>
        <flux:heading size="lg">
          {{ $mode === 'create' ? 'Tambah Satuan' : 'Edit Satuan' }}
        </flux:heading>
        <flux:text class="mt-2">{{ $mode === 'create' ? "Tambahkan satuan baru" : "Ubah satuan yang sudah ada" }}
        </flux:text>
      </div>
      <form wire:submit.prevent="save" class="space-y-4">
        <flux:field>
          <flux:label badge="required">Nama Satuan</flux:label>
          <flux:input id="nama_satuan" placeholder="e.g. Pieces" wire:model="nama_satuan" autofocus />
          <flux-error for="nama_satuan" class="text-sm text-red-500">{{$errors->first('nama_satuan')}}</flux-error>
        </flux:field>
        <flux:field>
          <flux:label badge="required">Kode Satuan</flux:label>
          <flux:input id="kode_satuan" placeholder="e.g. PCS" wire:model="kode_satuan" />
          <flux-error for="kode_satuan" class="text-sm text-red-500">{{$errors->first('kode_satuan')}}</flux-error>
        </flux:field>

        <div class="flex">
          <flux:spacer />

          <flux:button type="submit" variant="primary">Save changes</flux:button>
        </div>
      </form>
    </div>
  </flux:modal>
</div>