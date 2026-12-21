<div class="space-y-6">
  {{-- header --}}
  <div>
    <flux:card size="xs" class="relative overflow-hidden">
      <div class="flex justify-between items-center">
        <div>
          <h2 class="text-xl font-semibold">Selamat Datang, {{ $user?->name }} 🤫🎈</h2>
          <p>{{ $user?->email }}</p>
        </div>
        <div>
          <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <flux:menu.item as="button" type="submit" class="w-full cursor-pointer gap-2 bg-red-200 hover:bg-red-300"
              data-test="logout-button">
              <flux:icon.arrow-right-start-on-rectangle class="w-5 h-5 text-red-500" />
              <span class="text-red-500">{{ __('Log out') }}</span>
            </flux:menu.item>
          </form>
        </div>
      </div>
      <div class="w-full h-2 bg-accent absolute bottom-0 left-0"></div>
    </flux:card>
  </div>
  <div wire:poll.5s x-data="{stats}" class="flex flex-col gap-2 sm:grid sm:grid-cols-3 sm:gap-3">
    {{-- Data Barang --}}
    <flux:card size="xs"
      class="relative overflow-hidden bg-blue-100/50 hover:bg-blue-200/50 inset-shadow-sm inset-shadow-blue-100 shadow-md shadow-blue-100 ease-in-out duration-300 transition delay-75 hover:scale-105">
      {{-- Heading --}}
      <div class="flex items-center justify-between mb-5">
        <div class="space-y-3">
          <h3 class="text-lg font-medium">Data Barang</h3>
          <p class="text-2xl font-bold text-accent">{{ $stats['statsBarang'] }}</p>
        </div>
        <flux:icon.circle-stack class="w-15 h-15 text-blue-200" />
      </div>
      <div class="absolute bottom-0 left-0 h-8 w-full bg-amber-500 hover:bg-amber-600">
        <div class="w-fit absolute right-2 top-2">
          <a wire:click="routeToBarang" class="cursor-pointer text-white flex justify-center items-center gap-2">
            <span class="text-xs">view details</span>
            <flux:icon.arrow-right-circle variant="micro" />
          </a>
        </div>
      </div>
    </flux:card>
    <flux:card size="xs"
      class="relative overflow-hidden bg-blue-100/50 hover:bg-blue-200/50 inset-shadow-sm inset-shadow-blue-100 shadow-md shadow-blue-100 ease-in-out duration-300 transition delay-75 hover:scale-105">
      {{-- Heading --}}
      <div class="flex items-center justify-between mb-5">
        <div class="space-y-3">
          <h3 class="text-lg font-medium">Data Barang Masuk</h3>
          <p class="text-2xl font-bold text-accent">{{ $stats['statsBarangMasuk'] }}</p>
        </div>
        <flux:icon.document-plus class="w-15 h-15 text-blue-200" />
      </div>
      <div class="absolute bottom-0 left-0 h-8 w-full bg-amber-500 hover:bg-amber-600">
        <div class="w-fit absolute right-2 top-2">
          <a wire:click="routeToBarangMasuk" class="cursor-pointer text-white flex justify-center items-center gap-2">
            <span class="text-xs">view details</span>
            <flux:icon.arrow-right-circle variant="micro" />
          </a>
        </div>
      </div>
    </flux:card>
    <flux:card size="xs"
      class="relative overflow-hidden bg-blue-100/50 hover:bg-blue-200/50 inset-shadow-sm inset-shadow-blue-100 shadow-md shadow-blue-100 ease-in-out duration-300 transition delay-75 hover:scale-105">
      {{-- Heading --}}
      <div class="flex items-center justify-between mb-5">
        <div class="space-y-3">
          <h3 class="text-lg font-medium">Data Barang Keluar</h3>
          <p class="text-2xl font-bold text-accent">{{ $stats['statsBarangKeluar'] }}</p>
        </div>
        <flux:icon.document-minus class="w-15 h-15 text-blue-200" />
      </div>
      <div class="absolute bottom-0 left-0 h-8 w-full bg-amber-500 hover:bg-amber-600">
        <div class="w-fit absolute right-2 top-2">
          <a wire:click="routeToBarangKeluar" class="cursor-pointer text-white flex justify-center items-center gap-2">
            <span class="text-xs">view details</span>
            <flux:icon.arrow-right-circle variant="micro" />
          </a>
        </div>
      </div>
    </flux:card>
  </div>
  {{-- Chart --}}
  <flux:card>
    <div>
      <div class="flex items-center justify-between">
        <flux:badge size="lg" color="blue" icon="chart-bar" variant="solid">Chart Arus Stok</flux:badge>
        <div>
          <flux:button.group>
            @foreach (['today' => 'Hari ini', 'week' => 'Minggu ini', 'month' => 'Bulan ini', 'custom' => 'Rentang kustom'] as $range => $label)
            <flux:button
              wire:click="updateDateRange('{{ $range }}')"
              :variant="($dateRange === $range || ($range === 'custom' && $showCustomRange)) ? 'primary' : 'outline'"
              size="sm"
              class="cursor-pointer"
            >
              {{ $label }}
            </flux:button>
            @endforeach
          </flux:button.group>
        </div>
      </div>
    </div>
    @if ($showCustomRange)
      <div class="mt-4 grid grid-cols-1 items-end gap-4 sm:grid-cols-3">
        <div>
          <flux:label>Mulai tanggal</flux:label>
          <flux:input type="date" wire:model="startDate" />
          <flux:error name="startDate" />
        </div>
        <div>
          <flux:label>Sampai tanggal</flux:label>
          <flux:input type="date" wire:model="endDate" />
          <flux:error name="endDate" />
        </div>
        <div>
          <flux:button variant="primary" wire:click="applyCustomDateRange">
            Terapkan rentang
          </flux:button>
        </div>
      </div>
    @endif
  </flux:card>
</div>