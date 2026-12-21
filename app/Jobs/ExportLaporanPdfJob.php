<?php

namespace App\Jobs;

use App\Models\User;
use App\Notifications\LaporanPdfReady;
use App\Support\LaporanReport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class ExportLaporanPdfJob implements ShouldQueue
{
  use Dispatchable, InteractsWithQueue, Queueable;

  public int $timeout = 900;
  public int $tries = 1;

  public function __construct(public int $userId, public array $filters) {}

  public function handle(): void
  {
    ini_set('memory_limit', '1G');

    $report = LaporanReport::fromArray($this->filters);
    $fileName = $report->fileName('pdf');

    $pdf = Pdf::loadView('laporan.export-pdf', $report->pdfData())
      ->setPaper('A4', 'landscape')
      ->setOption('defaultFont', 'DejaVu Sans');

    Storage::disk('local')->put('laporan/' . $this->userId . '/' . $fileName, $pdf->output());

    $url = URL::temporarySignedRoute('laporan.download', now()->addDay(), ['file' => $fileName]);

    User::find($this->userId)?->notify(new LaporanPdfReady($report->label(), $url));
  }
}