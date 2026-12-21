<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class LaporanPdfReady extends Notification
{
  public function __construct(public string $label, public string $url) {}

  public function via(object $notifiable): array
  {
    return ['database'];
  }

  public function toArray(object $notifiable): array
  {
    return [
      'message' => "Laporan {$this->label} (PDF) siap diunduh.",
      'url' => $this->url,
    ];
  }
}