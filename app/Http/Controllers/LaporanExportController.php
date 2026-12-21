<?php

namespace App\Http\Controllers;

use App\Support\LaporanReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Spatie\SimpleExcel\SimpleExcelWriter;

class LaporanExportController extends Controller
{
  public function excel(Request $request)
  {
    $report = $this->makeReport($request);

    $writer = SimpleExcelWriter::streamDownload($report->fileName('xlsx'))
      ->addHeader($report->headers());

    $i = 0;
    foreach ($report->lazyRows() as $row) {
      $writer->addRow($report->values($row));

      if (++$i % 1000 === 0) {
        flush();
      }
    }

    return $writer->toBrowser();
  }

  public function pdf(Request $request)
  {
    $report = $this->makeReport($request);

    // Batas pengaman; di atas ini seharusnya lewat queue (lihat IndexLaporan::exportPdf).
    abort_if($report->count() > LaporanReport::PDF_QUEUE_THRESHOLD, 422, 'Data terlalu besar untuk diunduh langsung.');

    $pdf = Pdf::loadView('laporan.export-pdf', $report->pdfData())
      ->setPaper('A4', 'landscape')
      ->setOption('defaultFont', 'DejaVu Sans');

    return $pdf->download($report->fileName('pdf'));
  }

  /** Unduh PDF hasil queue (signed URL, hanya milik user yang login). */
  public function download(string $file)
  {
    $path = 'laporan/' . auth()->id() . '/' . basename($file);

    abort_unless(Storage::disk('local')->exists($path), 404);

    return Storage::disk('local')->download($path);
  }

  protected function makeReport(Request $request): LaporanReport
  {
    $data = $request->validate([
      'reportType' => ['required', 'in:' . implode(',', LaporanReport::TYPES)],
      'startDate' => ['nullable', 'date'],
      'endDate' => ['nullable', 'date'],
      'search' => ['nullable', 'string', 'max:100'],
    ]);

    return LaporanReport::fromArray($data);
  }
}