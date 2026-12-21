<?php

namespace App\Livewire;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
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
  public bool $showCustomRange = false;

  public function mount(): void
  {
    $this->startDate = now()->startOfMonth()->toDateString();
    $this->endDate = now()->toDateString();

    abort_unless(in_array($this->dateRange, ['today', 'week', 'month', 'custom'], true), 422);

    if ($this->dateRange === 'custom') {
      $this->appliedStartDate = $this->startDate;
      $this->appliedEndDate = $this->endDate;
      $this->showCustomRange = true;
    }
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
      $this->showCustomRange = true;
      $this->resetValidation();

      return;
    }

    $this->dateRange = $range;
    $this->showCustomRange = false;
    $this->resetValidation();
  }

  public function applyCustomDateRange(): void
  {
    $validated = $this->validate([
      'startDate' => ['required', 'date_format:Y-m-d'],
      'endDate' => ['required', 'date_format:Y-m-d', 'after_or_equal:startDate'],
    ]);

    $this->appliedStartDate = $validated['startDate'];
    $this->appliedEndDate = $validated['endDate'];
    $this->dateRange = 'custom';
    $this->showCustomRange = true;
  }

  private function dateRangeBounds(): array
  {
    $today = now()->toDateString();

    return match ($this->dateRange) {
      'today' => [$today, $today],
      'week' => [now()->startOfWeek()->toDateString(), $today],
      'month' => [now()->startOfMonth()->toDateString(), $today],
      'custom' => [$this->appliedStartDate, $this->appliedEndDate],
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

  public function render()
  {
    $data = $this->getStatsProperty();

    return view('livewire.dashboard',[
      'stats' => $data,
      'user' => auth()->user(),
    ]);
  }
}
