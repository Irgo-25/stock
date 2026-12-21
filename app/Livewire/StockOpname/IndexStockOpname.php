<?php

namespace App\Livewire\StockOpname;

use App\Models\Barang;
use App\Models\StockOpname;
use App\Models\StockOpnameDetail;
use Carbon\Carbon;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Component;

class IndexStockOpname extends Component
{
  public $formNamaOpname = '';
  public $formTanggalOpname;
  public $formKeterangan = '';
  public $activeSessionId;
  public $details = [];
  public $selectedSession;

  public function mount(): void
  {
    abort_unless(
      auth()->user()->hasRole('Administrator'),
      403
    );
    $this->formTanggalOpname = Carbon::today()->format('Y-m-d');
  }

  public function createStockOpname(): void
  {
    $this->validate([
      'formNamaOpname' => 'required|string|max:255',
      'formTanggalOpname' => 'required|date',
    ]);

    $session = StockOpname::create([
      'nama_opname' => $this->formNamaOpname,
      'tanggal_opname' => $this->formTanggalOpname,
      'keterangan' => $this->formKeterangan,
      'status' => 'draft',
      'created_by' => Auth::id(),
    ]);

    $barangs = Barang::with('satuan')->get();

    foreach ($barangs as $barang) {
      StockOpnameDetail::create([
        'stock_opname_id' => $session->id,
        'kode_barang' => $barang->kode_barang,
        'stok_sistem' => (int) $barang->stok,
        'stok_fisik' => null,
        'selisih' => null,
        'keterangan' => null,
      ]);
    }

    $this->activeSessionId = $session->id;
    $this->selectedSession = $session->load('details.barang.satuan');

    $this->formNamaOpname = '';
    $this->formTanggalOpname = Carbon::today()->format('Y-m-d');
    $this->formKeterangan = '';

    Flux::toast('Sesi stock opname berhasil dibuat.', variant: 'success');
  }

  public function loadSession(int $sessionId): void
  {
    $this->activeSessionId = $sessionId;
    $this->selectedSession = StockOpname::with('details.barang.satuan')->findOrFail($sessionId);
    $this->details = $this->selectedSession->details
      ->mapWithKeys(fn(StockOpnameDetail $detail) => [
        $detail->id => [
          'stok_fisik' => $detail->stok_fisik,
          'keterangan' => $detail->keterangan,
        ],
      ])
      ->all();
  }

  public function saveDetails(): void
  {
    if (! $this->selectedSession) {
      return;
    }

    foreach ($this->details as $detailId => $data) {
      $detail = StockOpnameDetail::findOrFail($detailId);

      $stokFisik = $data['stok_fisik'] ?? null;
      $selisih = $stokFisik === null ? null : ((int) $stokFisik - $detail->stok_sistem);

      $detail->update([
        'stok_fisik' => $stokFisik,
        'selisih' => $selisih,
        'keterangan' => $data['keterangan'] ?? null,
      ]);
    }

    $this->selectedSession = $this->selectedSession->fresh(['details.barang.satuan']);

    Flux::toast('Data hasil opname berhasil disimpan.', variant: 'success');
  }

  public function approveStockOpname(): void
  {
    $session = StockOpname::findOrFail($this->activeSessionId);

    if ($session->status !== 'draft') {
      Flux::toast('Sesi opname tidak dalam status draft.', variant: 'danger');
      return;
    }

    DB::transaction(function () use ($session) {
      foreach ($session->details as $detail) {
        if ($detail->stok_fisik === null) {
          continue;
        }

        $detail->barang()->update([
          'stok' => $detail->stok_fisik,
          'updated_user' => Auth::id(),
        ]);
      }

      $session->update([
        'status' => 'approved',
        'approved_by' => Auth::id(),
        'approved_at' => now(),
      ]);
    });

    $this->selectedSession = $session->fresh(['details.barang.satuan']);

    Flux::toast('Stock opname berhasil disetujui dan stok telah disesuaikan.', variant: 'success');
  }

  #[Computed]
  public function sessions()
  {
    return StockOpname::with('createdBy')->orderByDesc('tanggal_opname')->paginate(10);
  }

  public function render()
  {
    return view('livewire.stock-opname.index-stock-opname');
  }
}
