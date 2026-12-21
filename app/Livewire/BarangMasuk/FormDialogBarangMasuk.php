<?php

namespace App\Livewire\BarangMasuk;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangSatuan;
use Carbon\Carbon;
use Exception;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;

class FormDialogBarangMasuk extends Component
{
  public $barangMasuk;
  public $mode = 'create';
  public $modal = false;
  public $kode_transaksi;
  public $tanggal_masuk;
  public $kode_barang;
  public $jumlah_masuk;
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
      'tanggal_masuk' => 'required|date',
      'kode_barang' => 'required|exists:barangs,kode_barang',
      'jumlah_masuk' => 'required|integer|min:1',
      'keterangan' => 'nullable|string|max:255',
      'satuan_barang_id' => 'required|integer',
    ];
  }
  protected function messages(): array
  {
    return [
      'kode_transaksi.required' => 'Kode transaksi harus diisi.',
      'kode_transaksi.string' => 'Kode transaksi harus berupa teks.',
      'kode_transaksi.max' => 'Kode transaksi maksimal 20 karakter.',
      'tanggal_masuk.required' => 'Tanggal masuk harus diisi.',
      'tanggal_masuk.date' => 'Tanggal masuk harus berupa tanggal yang valid.',
      'kode_barang.required' => 'Barang harus dipilih.',
      'kode_barang.exists' => 'Barang yang dipilih tidak valid.',
      'jumlah_masuk.required' => 'Jumlah masuk harus diisi.',
      'jumlah_masuk.integer' => 'Jumlah masuk harus berupa angka.',
      'jumlah_masuk.min' => 'Jumlah masuk minimal 1.',
      'satuan_barang_id.required' => 'Satuan barang harus dipilih.',
      'keterangan.string' => 'Keterangan harus berupa teks.',
      'keterangan.max' => 'Keterangan maksimal 255 karakter.',
    ];
  }
  public function resetForm(): void
  {
    $this->reset(['kode_transaksi', 'tanggal_masuk', 'kode_barang', 'jumlah_masuk', 'satuan_barang_id', 'keterangan', 'currentStock', 'currentUnit', 'totalStock']);
    $this->satuanBarangs = [];
  }
  public function generateCodeTransaction()
  {
    $lastTransaction = BarangMasuk::query()
      ->orderByDesc('kode_transaksi')
      ->value('kode_transaksi');
    $nextNumber = $lastTransaction ? ((int) substr($lastTransaction, 8)) + 1 : 1;
    return 'TM-' . Carbon::now()->format('Y') . '-' . str_pad($nextNumber, 7, '0', STR_PAD_LEFT);
  }
  protected function loadSatuanBarangs(): void
  {
    if (! $this->kode_barang) {
      $this->satuanBarangs = [];
      $this->satuan_barang_id = null;
      return;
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
  public function updatedKodeBarang($kodeBarang)
  {
    $this->satuan_barang_id = null;
    $this->loadSatuanBarangs();
    $barang = Barang::query()
      ->with('satuan:id,nama_satuan')
      ->where('kode_barang', $kodeBarang)
      ->first();

    $this->currentStock = $barang?->stok ?? 0;
    $this->currentUnit = $barang?->satuan?->nama_satuan ?? '-';
    $this->totalStock = $this->currentStock;
    $this->updateTotalStockPreview();
  }

  public function getSelectedSatuanKonversi(): ?int
  {
    if (! $this->kode_barang || ! $this->satuan_barang_id) {
      return null;
    }
    return BarangSatuan::query()
      ->where('kode_barang', $this->kode_barang)
      ->where('satuan_id', $this->satuan_barang_id)
      ->value('konversi_ke_satuan_terkecil');
  }

  public function updatedJumlahMasuk($value): void
  {
    $this->updateTotalStockPreview();
  }

  public function updatedSatuanBarangId($value): void
  {
    $this->updateTotalStockPreview();
  }

  protected function updateTotalStockPreview(): void
  {
    // Jumlah belum valid
    if (! is_numeric($this->jumlah_masuk) || $this->jumlah_masuk < 1) {
      $this->totalStock = $this->currentStock ?? 0;
      return;
    }

    // Ambil konversi satuan yang dipilih
    $konversiBaru = $this->getSelectedSatuanKonversi();

    if ($konversiBaru === null) {
      $this->totalStock = $this->currentStock ?? 0;
      return;
    }

    $jumlahBaruDalamSatuanTerkecil =
      (int) $this->jumlah_masuk * $konversiBaru;

    if ($this->mode === 'create') {
      $this->totalStock =
        ($this->currentStock ?? 0)
        + $jumlahBaruDalamSatuanTerkecil;

      return;
    }

    if ($this->mode === 'edit' && ! $this->barangMasuk) {
      $this->totalStock = $this->currentStock ?? 0;
      return;
    }

    $kodeBarangLama = $this->barangMasuk->kode_barang;

    $satuanLama = $this->barangMasuk->satuan_barang_id;

    $jumlahLama = $this->barangMasuk->jumlah_masuk;

    // Ambil konversi lama
    $konversiLama = BarangSatuan::query()
      ->where('kode_barang', $kodeBarangLama)
      ->where('satuan_id', $satuanLama)
      ->value('konversi_ke_satuan_terkecil');

    if ($konversiLama === null) {
      $this->totalStock = $this->currentStock ?? 0;
      return;
    }

    $jumlahLamaDalamSatuanTerkecil =
      (int) $jumlahLama * $konversiLama;


    if ($kodeBarangLama === $this->kode_barang) {

      $this->totalStock =
        ($this->currentStock ?? 0)
        - $jumlahLamaDalamSatuanTerkecil
        + $jumlahBaruDalamSatuanTerkecil;

      return;
    }

    $this->totalStock =
      ($this->currentStock ?? 0)
      + $jumlahBaruDalamSatuanTerkecil;
  }
  #[On('create-barang-masuk')]
  public function createBarangMasuk()
  {
    $this->resetForm();
    $this->kode_transaksi = $this->generateCodeTransaction();
    $this->tanggal_masuk = Carbon::today()->format('Y-m-d');
    $this->mode = 'create';
    $this->modal = true;
  }
  #[On('edit-barang-masuk')]
  public function editBarangMasuk($kodeTransaksi)
  {
    abort_unless(
      auth()->user()->hasRole(['Administrator', 'Supervisor']),
      403
    );
    $barangMasuk = BarangMasuk::findOrFail($kodeTransaksi);
    $this->barangMasuk = $barangMasuk;
    $this->mode = 'edit';
    $this->kode_transaksi = $barangMasuk->kode_transaksi;
    $this->tanggal_masuk = Carbon::parse($barangMasuk->tanggal_masuk)
      ->format('Y-m-d');
    $this->kode_barang = $barangMasuk->kode_barang;
    $this->loadSatuanBarangs();
    $this->satuan_barang_id = $barangMasuk->satuan_barang_id;
    $this->jumlah_masuk = $barangMasuk->jumlah_masuk;
    $this->keterangan = $barangMasuk->keterangan;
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
    $this->validate();

    if ($this->mode === 'create') {
      $this->kode_transaksi = $this->generateCodeTransaction();
    }

    $konversi = $this->getSelectedSatuanKonversi();

    $jumlahDalamSatuanTerkecil = $this->jumlah_masuk * $konversi;
    DB::transaction(function () use ($jumlahDalamSatuanTerkecil) {
      if ($this->mode == 'create') {
        $this->barangMasuk = BarangMasuk::create([
          'kode_transaksi' => $this->kode_transaksi,
          'kode_barang' => $this->kode_barang,
          'tanggal_masuk' => $this->tanggal_masuk,
          'jumlah_masuk' => $this->jumlah_masuk,
          'satuan_barang_id' => $this->satuan_barang_id,
          'keterangan' => $this->keterangan,
          'created_user' => Auth::id(),
        ]);
        $this->barangMasuk->barang()->increment('stok', $jumlahDalamSatuanTerkecil);
      } else {
        // Data lama
        $barangMasukLama = $this->barangMasuk;
        $kodeBarangLama = $barangMasukLama->kode_barang;
        $satuanLama = $barangMasukLama->satuan_barang_id;
        $jumlahLama = $barangMasukLama->jumlah_masuk;

        //konversi lama
        $konversiLama = BarangSatuan::query()
          ->where('kode_barang', $kodeBarangLama)
          ->where('satuan_id', $satuanLama)
          ->value('konversi_ke_satuan_terkecil');
        $jumlahLamaDalamSatuanTerkecil = (int) $jumlahLama * $konversiLama;

        $barangLama = Barang::query()
          ->where('kode_barang', $kodeBarangLama)
          ->lockForUpdate()
          ->firstOrFail();
        // Jika ada perubahan
        if ($kodeBarangLama !== $this->kode_barang) {
          $barangBaru = Barang::query()
            ->where('kode_barang', $this->kode_barang)
            ->lockForUpdate()
            ->firstOrFail();
          if ($barangLama->stok < $jumlahLamaDalamSatuanTerkecil) {
            throw new Exception('Stok barang lama tidak mencukupi');
          } {
            $barangLama->decrement('stok', $jumlahLamaDalamSatuanTerkecil);
            $barangBaru->increment('stok', $jumlahDalamSatuanTerkecil);
          }
        } else {
          $selisih = $jumlahDalamSatuanTerkecil - $jumlahLamaDalamSatuanTerkecil;
          if ($selisih > 0) {
            $barangLama->increment('stok', $selisih);
          } elseif ($selisih < 0) {
            $pengurangan = abs($selisih);
            if ($barangLama->stok < $pengurangan) {
              throw new Exception('Stok barang lama tidak mencukupi');
            }
            $barangLama->decrement('stok', $pengurangan);
          }
        }
        $barangMasukLama->update([
          'kode_barang' => $this->kode_barang,
          'tanggal_masuk' => $this->tanggal_masuk,
          'jumlah_masuk' => $this->jumlah_masuk,
          'satuan_barang_id' => $this->satuan_barang_id,
          'keterangan' => $this->keterangan,
          'updated_user' => Auth::id(),
        ]);
        $this->barangMasuk = $barangMasukLama;
      }
      Flux::toast(
        $this->mode === 'create' ? 'Barang berhasil ditambahkan.' : 'Barang berhasil diubah.',
        variant: 'success',
      );
      $this->modal = false;
      $this->resetForm();
      $this->dispatch('barang-masuk-saved');
    });
  }
  public function render()
  {
    return view('livewire.barang-masuk.form-dialog-barang-masuk', [
      'barangs' => Barang::query()->get()
    ]);
  }
}
