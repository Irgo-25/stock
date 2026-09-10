<?php

namespace App\Livewire\Laporan;

use App\Models\BarangKeluar;
use App\Models\BarangMasuk;
use App\Models\StockOpnameDetail;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class IndexLaporan extends Component
{
  public $reportType = 'barang-masuk';
  public $startDate;
  public $endDate;
  public $search = '';

  public function mount(): void
  {
    $this->startDate = now()->subMonth()->toDateString();
    $this->endDate = now()->toDateString();
  }

  public function setReportType(string $reportType): void
  {
    if (in_array($reportType, ['barang-masuk', 'barang-keluar', 'stock-opname'], true)) {
      $this->reportType = $reportType;
    }
  }

  public function getReportLabel(): string
  {
    return match ($this->reportType) {
      'barang-keluar' => 'Barang Keluar',
      'stock-opname' => 'Stock Opname',
      default => 'Barang Masuk',
    };
  }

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
    $rows = [];

    $barangMasuk = BarangMasuk::with(['barang', 'satuan'])
      ->when($this->startDate, fn($query) => $query->whereDate('tanggal_masuk', '>=', $this->startDate))
      ->when($this->endDate, fn($query) => $query->whereDate('tanggal_masuk', '<=', $this->endDate))
      ->when($this->search, function ($query) {
        $query->where(function ($query) {
          $query->where('kode_transaksi', 'like', "%{$this->search}%")
            ->orWhere('kode_barang', 'like', "%{$this->search}%")
            ->orWhere('keterangan', 'like', "%{$this->search}%")
            ->orWhereHas('barang', function ($query) {
              $query->where('nama_barang', 'like', "%{$this->search}%");
            });
        });
      })
      ->orderBy('tanggal_masuk', 'desc')
      ->get();

    foreach ($barangMasuk as $item) {
      $rows[] = [
        'tanggal' => $item->tanggal_masuk?->toDateString(),
        'referensi' => $item->kode_transaksi,
        'kode_barang' => $item->kode_barang,
        'barang' => $item->barang?->nama_barang,
        'jumlah' => $item->jumlah_masuk,
        'satuan' => $item->satuan?->nama_satuan,
        'keterangan' => $item->keterangan,
      ];
    }

    return $rows;
  }

  protected function buildBarangKeluarRows(): array
  {
    $rows = [];

    $barangKeluar = BarangKeluar::with(['barang', 'satuan'])
      ->when($this->startDate, fn($query) => $query->whereDate('tanggal_keluar', '>=', $this->startDate))
      ->when($this->endDate, fn($query) => $query->whereDate('tanggal_keluar', '<=', $this->endDate))
      ->when($this->search, function ($query) {
        $query->where(function ($query) {
          $query->where('kode_transaksi', 'like', "%{$this->search}%")
            ->orWhere('kode_barang', 'like', "%{$this->search}%")
            ->orWhere('keterangan', 'like', "%{$this->search}%")
            ->orWhereHas('barang', function ($query) {
              $query->where('nama_barang', 'like', "%{$this->search}%");
            });
        });
      })
      ->orderBy('tanggal_keluar', 'desc')
      ->get();

    foreach ($barangKeluar as $item) {
      $rows[] = [
        'tanggal' => $item->tanggal_keluar?->toDateString(),
        'referensi' => $item->kode_transaksi,
        'kode_barang' => $item->kode_barang,
        'barang' => $item->barang?->nama_barang,
        'jumlah' => $item->jumlah_keluar,
        'satuan' => $item->satuan?->nama_satuan,
        'keterangan' => $item->keterangan,
      ];
    }

    return $rows;
  }

  protected function buildStockOpnameRows(): array
  {
    $rows = [];

    $stockOpname = StockOpnameDetail::with(['stockOpname', 'barang.satuan'])
      ->when($this->search, function ($query) {
        $query->where(function ($query) {
          $query->where('kode_barang', 'like', "%{$this->search}%")
            ->orWhere('keterangan', 'like', "%{$this->search}%")
            ->orWhereHas('barang', function ($query) {
              $query->where('nama_barang', 'like', "%{$this->search}%");
            })
            ->orWhereHas('stockOpname', function ($query) {
              $query->where('nama_opname', 'like', "%{$this->search}%");
            });
        });
      })
      ->whereHas('stockOpname', function ($query) {
        $query->when($this->startDate, fn($q) => $q->whereDate('tanggal_opname', '>=', $this->startDate))
          ->when($this->endDate, fn($q) => $q->whereDate('tanggal_opname', '<=', $this->endDate));
      })
      ->orderBy('created_at', 'desc')
      ->get();

    foreach ($stockOpname as $item) {
      $rows[] = [
        'tanggal' => $item->stockOpname?->tanggal_opname?->toDateString(),
        'referensi' => $item->stockOpname?->nama_opname,
        'kode_barang' => $item->kode_barang,
        'barang' => $item->barang?->nama_barang,
        'stok_sistem' => $item->stok_sistem,
        'stok_fisik' => $item->stok_fisik,
        'selisih' => $item->selisih,
        'status' => $item->stockOpname?->status,
        'keterangan' => $item->keterangan ?: $item->stockOpname?->keterangan,
      ];
    }

    return $rows;
  }

  public function exportExcel()
  {
    $rows = $this->buildRows();

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $headers = $this->reportType === 'stock-opname'
      ? ['Tanggal', 'Nama Opname', 'Kode Barang', 'Barang', 'Stok Sistem', 'Stok Fisik', 'Selisih', 'Status', 'Keterangan']
      : ['Tanggal', 'Kode Transaksi', 'Kode Barang', 'Barang', 'Jumlah', 'Satuan', 'Keterangan'];

    $sheet->fromArray([$headers], null, 'A1');

    $rowIndex = 2;

    foreach ($rows as $row) {
      $sheet->fromArray(
        $this->reportType === 'stock-opname'
          ? [
            $row['tanggal'],
            $row['referensi'],
            $row['kode_barang'],
            $row['barang'],
            $row['stok_sistem'],
            $row['stok_fisik'],
            $row['selisih'],
            $row['status'],
            $row['keterangan'],
          ]
          : [
            $row['tanggal'],
            $row['referensi'],
            $row['kode_barang'],
            $row['barang'],
            $row['jumlah'],
            $row['satuan'],
            $row['keterangan'],
          ],
        null,
        'A' . $rowIndex,
      );

      $rowIndex++;
    }

    $fileName = 'laporan-' . str($this->reportType)->slug('-') . '-' . now()->format('YmdHis') . '.xlsx';

    return response()->streamDownload(function () use ($spreadsheet) {
      $writer = new Xlsx($spreadsheet);
      $writer->save('php://output');
    }, $fileName, [
      'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
    ]);
  }

  public function exportPdf()
  {
    $rows = $this->normalizePdfData($this->buildRows());

    $pdf = Pdf::loadView('laporan.export-pdf', [
      'rows' => $rows,
      'startDate' => $this->normalizePdfValue($this->startDate),
      'endDate' => $this->normalizePdfValue($this->endDate),
      'reportLabel' => $this->normalizePdfValue($this->getReportLabel()),
      'reportType' => $this->normalizePdfValue($this->reportType),
    ])->setPaper('A4', 'landscape')
      ->setOption('defaultFont', 'DejaVu Sans');

    return $pdf->download('laporan-' . str($this->reportType)->slug('-') . '-' . now()->format('YmdHis') . '.pdf');
  }

  protected function normalizePdfData(array $rows): array
  {
    return array_map(function (array $row): array {
      foreach ($row as $key => $value) {
        $row[$key] = $this->normalizePdfValue($value);
      }

      return $row;
    }, $rows);
  }

  protected function normalizePdfValue(mixed $value): mixed
  {
    if ($value === null || is_bool($value) || is_int($value) || is_float($value)) {
      return $value;
    }

    $text = (string) $value;

    if (preg_match('//u', $text) === false) {
      $text = iconv('UTF-8', 'UTF-8//IGNORE', $text) ?: '';
    }

    $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $text) ?? $text;
    $text = preg_replace('/[\x{2028}\x{2029}]/u', ' ', $text) ?? $text;

    return $text;
  }

  public function render()
  {
    return view('livewire.laporan.index-laporan', [
      'rows' => $this->buildRows(),
      'reportLabel' => $this->getReportLabel(),
    ]);
  }
}
