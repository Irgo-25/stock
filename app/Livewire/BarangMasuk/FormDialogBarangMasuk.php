<?php

namespace App\Livewire\BarangMasuk;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangSatuan;
use Carbon\Carbon;
use Flux\Flux;
use GuzzleHttp\Promise\Create;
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
      'satuan_barang_id' => 'required|exists:barang_satuans,id',
      'keterangan' => 'nullable|string|max:255',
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
      'satuan_barang_id.exists' => 'Satuan barang yang dipilih tidak valid.',
      'keterangan.string' => 'Keterangan harus berupa teks.',
      'keterangan.max' => 'Keterangan maksimal 255 karakter.',
    ];
  }
  public function resetForm(): void
  {
    $this->reset(['kode_transaksi', 'tanggal_masuk', 'kode_barang', 'jumlah_masuk', 'satuan_barang_id', 'keterangan']);
    $this->satuanBarangs = [];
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
  public function generateCodeTransaction()
  {
    $lastTransaction = BarangMasuk::query()
      ->orderByDesc('kode_transaksi')
      ->value('kode_transaksi');
    $nextNumber = $lastTransaction ? ((int) substr($lastTransaction, 3)) + 1 : 1;
    return 'TM-' . Carbon::now()->format('Y') . '-' . str_pad($nextNumber, 7, '0', STR_PAD_LEFT);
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
        'is_satuan_terkecil' => $barangSatuan->is_satuan_terkecil
      ])
      ->all();
  }
  public function getSelectedSatuanKonversi(): ?int
  {
    $barangSatuan = BarangSatuan::query()
      ->where('kode_barang', $this->kode_barang)
      ->where('satuan_id', $this->satuan_barang_id)
      ->first();

    return $barangSatuan->konversi_ke_satuan_terkecil;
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
        $this->barangMasuk->barang()->update([
          'stok' => $jumlahDalamSatuanTerkecil,
        ]);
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
