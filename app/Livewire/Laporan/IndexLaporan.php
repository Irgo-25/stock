<?php

namespace App\Livewire\Laporan;

use App\Jobs\ExportLaporanPdfJob;
use App\Support\LaporanReport;
use Livewire\Component;
use Livewire\WithPagination;

class IndexLaporan extends Component
{
  use WithPagination;

  public $reportType = 'barang-masuk';
  public $startDate;
  public $endDate;
  public $search = '';

  public function mount(): void
  {
    abort_unless(
      auth()->user()->hasRole('Administrator'),403
    );
    $this->startDate = now()->subMonth()->toDateString();
    $this->endDate = now()->toDateString();
  }

  public function setReportType(string $reportType): void
  {
    if (in_array($reportType, LaporanReport::TYPES, true)) {
      $this->reportType = $reportType;
      $this->resetPage();
    }
  }

  public function updatedSearch($value): void
  {
    $this->search = $this->sanitizeValue($value);
    $this->resetPage();
  }

  public function updatedStartDate(): void
  {
    $this->resetPage();
  }

  public function updatedEndDate(): void
  {
    $this->resetPage();
  }

  public function getReportLabel(): string
  {
    return $this->report()->label();
  }

  /**
   * Seluruh baris (tanpa pagination). Tidak lagi dipakai render()/export,
   * dipertahankan agar kompatibel dengan pemanggil lama.
   */
  public function buildRows(): array
  {
    return match ($this->reportType) {
      'barang-keluar' => $this->buildBarangKeluarRows(),
      'stock-opname' => $this->buildStockOpnameRows(),
      default => $this->buildBarangMasukRows(),
    };
  }

  protected function buildBarangMasukRows(): array
  {
    return $this->report('barang-masuk')->rows();
  }

  protected function buildBarangKeluarRows(): array
  {
    return $this->report('barang-keluar')->rows();
  }

  protected function buildStockOpnameRows(): array
  {
    return $this->report('stock-opname')->rows();
  }

  public function exportExcel()
  {
    return redirect()->route('laporan.excel', $this->report()->toArray());
  }

  public function exportPdf()
  {
    $report = $this->report();

    // PDF besar -> queue, hasil dikirim lewat notifikasi berisi link unduh.
    if ($report->count() > LaporanReport::PDF_QUEUE_THRESHOLD) {
      ExportLaporanPdfJob::dispatch(auth()->id(), $report->toArray());
      session()->flash('laporan_message', 'Data cukup besar. PDF diproses di latar belakang, link unduh akan dikirim lewat notifikasi.');

      return;
    }

    return redirect()->route('laporan.pdf', $report->toArray());
  }

  protected function sanitizeRows(array $rows): array
  {
    return array_map(function (array $row): array {
      foreach ($row as $key => $value) {
        $row[$key] = $this->sanitizeValue($value);
      }

      return $row;
    }, $rows);
  }

  protected function sanitizeValue(mixed $value): mixed
  {
    return LaporanReport::sanitize($value);
  }

  protected function report(?string $type = null): LaporanReport
  {
    return new LaporanReport(
      $type ?? $this->reportType,
      $this->startDate,
      $this->endDate,
      (string) $this->search,
    );
  }

  public function render()
  {
    return view('livewire.laporan.index-laporan', [
      'rows' => $this->report()->paginate(25),
      'reportLabel' => $this->getReportLabel(),
    ]);
  }
}