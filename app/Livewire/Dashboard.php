<?php

namespace App\Livewire;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use Illuminate\Support\Facades\Cache;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;

class Dashboard extends Component
{
  #[Url]
  public string $dateRange = 'month';

  #[Locked]
  public ?string $appliedStartDate = null;

  #[Locked]
  public ?string $appliedEndDate = null;

  public string $startDate = '';
  public string $endDate = '';
  public bool $showCustomDate = false;

  public function mount(): void
  {
    abort_unless(
      in_array($this->dateRange, ['today', 'week', 'month', 'custom'], true),
      422,
    );

    $this->startDate = now()->startOfMonth()->toDateString();
    $this->endDate = now()->toDateString();
  }

  public function routeToBarang(): void
  {
    $this->redirectRoute('barang', navigate: true);
  }
  public function routeToBarangMasuk(): void
  {
    $this->redirectRoute('barang-masuk', navigate: true);
  }
  public function routeToBarangKeluar(): void
  {
    $this->redirectRoute('barang-keluar', navigate: true);
  }

  public function updateDateRange(string $range): void
  {
    abort_unless(in_array($range, ['today', 'week', 'month', 'custom'], true), 422);

    if ($range === 'custom') {
      $this->startDate = $this->appliedStartDate ?? $this->startDate;
      $this->endDate = $this->appliedEndDate ?? $this->endDate;
      $this->showCustomDate = true;
      $this->resetValidation();

      return;
    }

    $this->dateRange = $range;
    $this->showCustomDate = false;
    Cache::forget($this->chartCacheKey());
    $this->resetValidation();
  }

  public function applyCustomDate(): void
  {
    $validated = $this->validate([
      'startDate' => ['required', 'date_format:Y-m-d'],
      'endDate' => ['required', 'date_format:Y-m-d', 'after_or_equal:startDate'],
    ], [
      'startDate.required' => 'Tanggal mulai wajib diisi.',
      'startDate.date_format' => 'Tanggal mulai tidak valid.',
      'endDate.required' => 'Tanggal akhir wajib diisi.',
      'endDate.after_or_equal' => 'Tanggal akhir harus sama atau setelah tanggal mulai.',
    ]);

    $this->appliedStartDate = $validated['startDate'];
    $this->appliedEndDate = $validated['endDate'];
    $this->dateRange = 'custom';
    $this->showCustomDate = true;
    Cache::forget($this->chartCacheKey());
  }

  public function dateRangeBounds(): array
  {
    $today = now()->toDateString();

    return match ($this->dateRange) {
      'today' => [$today, $today],
      'week' => [now()->copy()->startOfWeek()->toDateString(), $today],
      'month' => [now()->copy()->startOfMonth()->toDateString(), $today],
      'custom' => [
        $this->appliedStartDate ?? $this->startDate,
        $this->appliedEndDate ?? $this->endDate,
      ],
      default => abort(422, 'Rentang tanggal tidak valid.'),
    };
  }

  public function getStatsProperty(): array
  {
    [$startDate, $endDate] = $this->dateRangeBounds();

    return [
      'statsBarang' => Barang::count(),
      'statsBarangMasuk' => BarangMasuk::query()
        ->whereBetween('tanggal_masuk', [$startDate, $endDate])
        ->count(),
      'statsBarangKeluar' => BarangKeluar::query()
        ->whereBetween('tanggal_keluar', [$startDate, $endDate])
        ->count(),
    ];
  }

  public function getChartData(): array
  {
    [$startDate, $endDate] = $this->dateRangeBounds();
    $cacheKey = $this->chartCacheKey();

    return Cache::remember($cacheKey, 60, function () use ($startDate, $endDate) {
      $incoming = BarangMasuk::query()
        ->join('barangs', 'barang_masuk.kode_barang', '=', 'barangs.kode_barang')
        ->whereBetween('tanggal_masuk', [$startDate, $endDate])
        ->selectRaw('barangs.nama_barang, SUM(barang_masuk.jumlah_masuk) as total')
        ->groupBy('barangs.kode_barang', 'barangs.nama_barang')
        ->orderBy('barangs.nama_barang')
        ->get();

      $outgoing = BarangKeluar::query()
        ->join('barangs', 'barang_keluar.kode_barang', '=', 'barangs.kode_barang')
        ->whereBetween('tanggal_keluar', [$startDate, $endDate])
        ->selectRaw('barangs.nama_barang, SUM(barang_keluar.jumlah_keluar) as total')
        ->groupBy('barangs.kode_barang', 'barangs.nama_barang')
        ->orderBy('barangs.nama_barang')
        ->get();

      return [
        'incoming' => [
          'labels' => $incoming->pluck('nama_barang')->all(),
          'values' => $incoming->pluck('total')->map(fn ($total) => (int) $total)->all(),
        ],
        'outgoing' => [
          'labels' => $outgoing->pluck('nama_barang')->all(),
          'values' => $outgoing->pluck('total')->map(fn ($total) => (int) $total)->all(),
        ],
      ];
    });
  }

  public function refreshDashboard(): void
  {
    Cache::forget($this->chartCacheKey());
    $this->dispatch('charts-updated', chartData: $this->getChartData());
  }

  private function chartCacheKey(): string
  {
    [$startDate, $endDate] = $this->dateRangeBounds();

    return "dashboard.charts.stock-by-item.{$this->dateRange}.{$startDate}.{$endDate}";
  }

  public function render()
  {
    $data = $this->getStatsProperty();

    return view('livewire.dashboard', [
      'stats' => $data,
      'user' => auth()->user(),
      'chartData' => $this->getChartData(),
    ]);
  }
}
