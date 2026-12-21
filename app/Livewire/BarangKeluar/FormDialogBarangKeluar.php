<?php

namespace App\Livewire\BarangKeluar;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\BarangSatuan;
use Carbon\Carbon;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;

class FormDialogBarangKeluar extends Component
{
  public $barangKeluar;
  public $mode = 'create';
  public $modal = false;
  public $kode_transaksi;
  public $tanggal_keluar;
  public $kode_barang;
  public $jumlah_keluar;
  public $satuan_barang_id = null;
  public $satuanBarangs = [];
  public $currentStock;
  public $currentUnit;
  public $totalStock;
  public $keterangan;

  public function updatedModal($value): void
  {
    if (! $value) {
      $this->resetForm();
    }
  }

  protected function rules(): array
  {
    return [
      'kode_transaksi' => 'required|string|max:20',
      'tanggal_keluar' => 'required|date',
      'kode_barang' => 'required|exists:barangs,kode_barang',
      'jumlah_keluar' => 'required|integer|min:1',
      'keterangan' => 'nullable|string|max:255',
      'satuan_barang_id' => 'required|integer'
    ];
  }

  protected function messages(): array
  {
    return [
      'kode_transaksi.required' => 'Kode transaksi harus diisi.',
      'kode_transaksi.string' => 'Kode transaksi harus berupa teks.',
      'kode_transaksi.max' => 'Kode transaksi maksimal 20 karakter.',
      'tanggal_keluar.required' => 'Tanggal keluar harus diisi.',
      'tanggal_keluar.date' => 'Tanggal keluar harus berupa tanggal yang valid.',
      'kode_barang.required' => 'Barang harus dipilih.',
      'kode_barang.exists' => 'Barang yang dipilih tidak valid.',
      'jumlah_keluar.required' => 'Jumlah keluar harus diisi.',
      'jumlah_keluar.integer' => 'Jumlah keluar harus berupa angka.',
      'jumlah_keluar.min' => 'Jumlah keluar minimal 1.',
      'satuan_barang_id.required' => 'Satuan barang harus dipilih.',
      'keterangan.string' => 'Keterangan harus berupa teks.',
      'keterangan.max' => 'Keterangan maksimal 255 karakter.',
    ];
  }

  public function resetForm(): void
  {
    $this->reset(['kode_transaksi', 'tanggal_keluar', 'kode_barang', 'jumlah_keluar', 'satuan_barang_id', 'keterangan', 'currentStock', 'currentUnit', 'totalStock']);
    $this->satuanBarangs = [];
  }
  public function generateCodeTransaction()
  {
    $lastTransaction = BarangKeluar::query()
      ->orderByDesc('kode_transaksi')
      ->value('kode_transaksi');

    $nextNumber = $lastTransaction ? ((int) substr($lastTransaction, 8)) + 1 : 1;

    return 'TK-' . Carbon::now()->format('Y') . '-' . str_pad($nextNumber, 7, '0', STR_PAD_LEFT);
  }

  public function updatedKodeBarang($kodeBarang)
  {
    $this->satuan_barang_id = null;
    $this->satuanBarangs = BarangSatuan::query()
      ->with('satuan:id,nama_satuan')
      ->where('kode_barang', $kodeBarang)
      ->get()
      ->map(fn(BarangSatuan $barangSatuan) => [
        'id' => $barangSatuan->satuan_id,
        'nama_satuan' => $barangSatuan->satuan?->nama_satuan,
        'konversi' => $barangSatuan->konversi_ke_satuan_terkecil,
        'is_satuan_terkecil' => $barangSatuan->is_satuan_terkecil,
      ])
      ->all();

    $barang = Barang::query()
      ->with('satuan:id,nama_satuan')
      ->where('kode_barang', $kodeBarang)
      ->first();

    $this->currentStock = $barang?->stok ?? 0;
    $this->currentUnit = $barang?->satuan?->nama_satuan ?? '-';
    $this->totalStock = $this->currentStock;
    $this->updateTotalStockPreview();
  }
  protected function loadSatuanBarangs()
  {
    if (!$this->kode_barang) {
      $this->satuanBarangs = [];
      $this->satuan_barang_id = null;
    }
    $this->satuanBarangs = BarangSatuan::query()
      ->with('satuan:id,nama_satuan')
      ->where('kode_barang', $this->kode_barang)
      ->get()
      ->map(fn(BarangSatuan $barangSatuan) => [
        'id' => $barangSatuan->satuan_id,
        'nama_satuan' => $barangSatuan->satuan?->nama_satuan,
        'konversi' => $barangSatuan->konversi_ke_satuan_terkecil,
        'is_satuan_terkecil' => $barangSatuan->is_satuan_terkecil
      ])
      ->all();
  }
  public function getSelectedSatuanKonversi(): ?int
  {
    if (!$this->kode_barang || !$this->satuan_barang_id) {
      return null;
    }
    return BarangSatuan::query()
      ->where('kode_barang', $this->kode_barang)
      ->where('satuan_id', $this->satuan_barang_id)
      ->value('konversi_ke_satuan_terkecil');
  }

  public function updatedJumlahKeluar($value): void
  {
    $this->updateTotalStockPreview();
  }

  public function updatedSatuanBarangId($value): void
  {
    $this->updateTotalStockPreview();
  }

  protected function updateTotalStockPreview(): void
  {
    if (!$this->kode_barang) {
      $this->totalStock = 0;
      return;
    }
    if (!$this->satuan_barang_id) {
      $this->totalStock = $this->currentStock ?? 0;
      return;
    }

    if (! is_numeric($this->jumlah_keluar) || $this->jumlah_keluar < 1) {
      $this->totalStock = $this->currentStock ?? 0;
      return;
    }

    $konversiBaru = $this->getSelectedSatuanKonversi();

    if ($konversiBaru === null) {
      $this->totalStock = $this->currentStock ?? 0;
      return;
    }
    $jumlahBaruDalamSatuanTerkecil = (int)$this->jumlah_keluar * $konversiBaru;

    if ($this->mode === "create") {
      $this->totalStock = ($this->currentStock ?? 0) - $jumlahBaruDalamSatuanTerkecil;
      return;
    }

    if (!$this->barangKeluar) {
      $this->totalStock = ($this->currentStock ?? 0)  - $jumlahBaruDalamSatuanTerkecil;
      return;
    }
    $kodeBarangLama = $this->barangKeluar->kode_barang;
    $satuanLama = $this->barangKeluar->satuan_barang_id;
    $jumlahKeluarLama = $this->barangKeluar->jumlah_keluar;

    $konversiLama = BarangSatuan::query()
      ->where('kode_barang', $kodeBarangLama)
      ->where('satuan_id', $satuanLama)
      ->value('konversi_ke_satuan_terkecil');
    if ($konversiLama == null) {
      $this->totalStock = $this->currentStock ?? 0;
      return;
    }
    $jumlahKeluarLamaDalamSatuanTerkecil = (int) $jumlahKeluarLama * $konversiLama;

    if ($kodeBarangLama == $this->kode_barang) {
      $this->totalStock = ($this->currentStock ?? 0) + $jumlahKeluarLamaDalamSatuanTerkecil - $jumlahBaruDalamSatuanTerkecil;
      return;
    }
    $this->totalStock = ($this->currentStock ?? 0) - $jumlahBaruDalamSatuanTerkecil;

    if ($this->totalStock < 0) {
      $this->addError('jumlah_keluar', 'Stok barang tidak cukup. Jumlah keluar melebihi stok tersedia.');
      return;
    }

    $this->clearValidation('jumlah_keluar');
  }

  #[On('create-barang-keluar')]
  public function createBarangKeluar()
  {
    $this->resetForm();
    $this->kode_transaksi = $this->generateCodeTransaction();
    $this->tanggal_keluar = Carbon::today()->format('Y-m-d');
    $this->mode = 'create';
    $this->modal = true;
  }
  #[On('edit-barang-keluar')]
  public function editBarangMasuk($kodeTransaksi)
  {
    abort_unless(
      auth()->user()->hasRole(['Administrator', 'Supervisor']),
      403
    );
    $barangKeluar = BarangKeluar::findOrFail($kodeTransaksi);
    $this->barangKeluar = $barangKeluar;
    $this->mode = 'edit';
    $this->kode_transaksi = $barangKeluar->kode_transaksi;
    $this->tanggal_keluar = Carbon::parse($barangKeluar->tanggal_masuk)
      ->format('Y-m-d');
    $this->kode_barang = $barangKeluar->kode_barang;
    $this->loadSatuanBarangs();
    $this->satuan_barang_id = $barangKeluar->satuan_barang_id;
    $this->jumlah_keluar = $barangKeluar->jumlah_keluar;
    $this->keterangan = $barangKeluar->keterangan;
    $barang = Barang::query()
      ->with('satuan:id,nama_satuan')
      ->where('kode_barang', $this->kode_barang)
      ->first();
    $this->currentStock = $barang?->stok ?? 0;
    $this->currentUnit = $barang?->satuan?->nama_satuan ?? '-';
    $this->updateTotalStockPreview();
    $this->modal = true;
  }

  public function save()
  {
    $this->updateTotalStockPreview();

    if (($this->totalStock ?? 0) < 0) {
      $this->addError('jumlah_keluar', 'Stok barang tidak cukup. Jumlah keluar melebihi stok tersedia.');
      return;
    }

    $this->validate();

    if ($this->mode === 'create') {
      $this->kode_transaksi = $this->generateCodeTransaction();
    }

    $konversi = $this->getSelectedSatuanKonversi();

    $jumlahDalamSatuanTerkecil = $this->jumlah_keluar * $konversi;

    DB::transaction(function () use ($jumlahDalamSatuanTerkecil) {
      if ($this->mode == 'create') {
        $this->barangKeluar = BarangKeluar::create([
          'kode_transaksi' => $this->kode_transaksi,
          'kode_barang' => $this->kode_barang,
          'tanggal_keluar' => $this->tanggal_keluar,
          'jumlah_keluar' => $this->jumlah_keluar,
          'satuan_barang_id' => $this->satuan_barang_id,
          'keterangan' => $this->keterangan,
          'created_user' => Auth::id(),
        ]);

        $this->barangKeluar->barang()->decrement('stok', $jumlahDalamSatuanTerkecil);
      }

      Flux::toast(
        $this->mode === 'create' ? 'Barang berhasil ditambahkan.' : 'Barang berhasil diubah.',
        variant: 'success',
      );

      $this->modal = false;
      $this->resetForm();
      $this->dispatch('barang-keluar-saved');
    });
  }

  public function render()
  {
    return view('livewire.barang-keluar.form-dialog-barang-keluar', [
      'barangs' => Barang::query()->get(),
    ]);
  }
}
