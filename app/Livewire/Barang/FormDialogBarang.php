<?php

namespace App\Livewire\Barang;

use App\Models\Barang;
use App\Models\Satuan;
use Flux\Flux;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;

class FormDialogBarang extends Component
{
  public $barang;
  public $modal = false;
  public $mode = 'create';

  public $kode_barang;
  public $nama_barang;
  public $satuanTerkecilId;
  public $satuanTurunan = [];

  protected function rules(): array
  {
    return [
      'nama_barang' => 'required|string|max:255',
      'satuanTerkecilId' => 'required|exists:satuans,id',
      'satuanTurunan' => 'array',
      'satuanTurunan.*.satuan_id' => 'required|exists:satuans,id|distinct',
      'satuanTurunan.*.konversi' => 'required|integer|min:2',
    ];
  }
  protected function messages(): array
  {
    return [
      'nama_barang.required' => 'Nama Barang harus diisi.',
      'satuanTerkecilId.required' => 'Satuan terkecil harus dipilih.',
      'satuanTerkecilId.exists' => 'Satuan terkecil tidak valid.',
      'satuanTurunan.*.satuan_id.required' => 'Satuan turunan harus dipilih.',
      'satuanTurunan.*.satuan_id.exists' => 'Satuan turunan tidak valid.',
      'satuanTurunan.*.satuan_id.distinct' => 'Satuan turunan tidak boleh sama.',
      'satuanTurunan.*.konversi.required' => 'Konversi harus diisi.',
      'satuanTurunan.*.konversi.integer' => 'Konversi harus berupa angka.',
      'satuanTurunan.*.konversi.min' => 'Konversi minimal 2.',
    ];
  }
  public function updatedModal($value): void
  {
    if (! $value) {
      $this->resetForm();
    }
  }
  public function resetForm(): void
  {
    $this->reset(['barang', 'kode_barang', 'nama_barang', 'satuanTerkecilId', 'satuanTurunan']);
  }
  public function addSatuanTurunan()
  {
    $this->satuanTurunan[] = [
      'satuan_id' => null,
      'konversi' => null,
    ];
  }

  public function updatedSatuanTerkecilId($value)
  {
    foreach ($this->satuanTurunan as $index => $unit) {
      if ((string) ($unit['satuan_id'] ?? '') === (string) $value) {
        $this->satuanTurunan[$index]['satuan_id'] = null;
      }
    }
  }

  public function removeSatuanTurunan($index)
  {
    unset($this->satuanTurunan[$index]);
    $this->satuanTurunan = array_values($this->satuanTurunan);
  }

  #[On('create-barang')]
  public function createBarang()
  {
    $this->resetForm();
    $this->mode = 'create';
    $this->kode_barang = $this->generateCode();
    $this->modal = true;
  }
  #[On('edit-barang')]
  public function editBarang($kodeBarang): void
  {
    $barang = Barang::findOrFail($kodeBarang);
    $this->barang = $barang;
    $this->mode = 'edit';
    $this->kode_barang = $barang->kode_barang;
    $this->nama_barang = $barang->nama_barang;
    $this->satuanTerkecilId = $barang->satuan_id;
    $this->satuanTurunan = [];

    $unitConfigurations = $barang->barangSatuans()->get();
    $smallestUnit = $unitConfigurations->firstWhere('is_satuan_terkecil', true);

    if ($smallestUnit) {
      $this->satuanTerkecilId = $smallestUnit->satuan_id;
    }

    $this->satuanTurunan = $unitConfigurations
      ->where('is_satuan_terkecil', false)
      ->map(fn($configuration) => [
        'satuan_id' => $configuration->satuan_id,
        'konversi' => $configuration->konversi_ke_satuan_terkecil,
      ])
      ->values()
      ->toArray();
    $this->modal = true;
  }
  public function generateCode(): string
  {
    $lastCode = Barang::query()
      ->where('kode_barang', 'like', 'B%')
      ->orderByDesc('kode_barang')
      ->value('kode_barang');
    $nextNumber = $lastCode ? ((int) substr($lastCode, 1) + 1) : 1;
    return 'B' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
  }
  public function save(): void
  {
    if ($this->mode === 'create') {
      $this->kode_barang = $this->generateCode();
    }

    $this->validate();

    if (collect($this->satuanTurunan)->contains(
      fn($unit) => (int) $unit['satuan_id'] === (int) $this->satuanTerkecilId
    )) {
      $this->addError('satuanTurunan', 'Satuan turunan harus berbeda dari satuan terkecil.');

      return;
    }

    DB::transaction(function () {
      if ($this->mode === 'create') {
        $this->barang = Barang::create([
          'kode_barang' => $this->kode_barang,
          'nama_barang' => $this->nama_barang,
          'satuan_id' => $this->satuanTerkecilId,
          'created_user' => Auth::id(),
        ]);
      } else {
        $this->barang->update([
          'nama_barang' => $this->nama_barang,
          'satuan_id' => $this->satuanTerkecilId,
          'updated_user' => Auth::id(),
        ]);
      }

      $this->barang->barangSatuans()->delete();
      $this->barang->barangSatuans()->create([
        'satuan_id' => $this->satuanTerkecilId,
        'konversi_ke_satuan_terkecil' => 1,
        'is_satuan_terkecil' => true,
      ]);

      foreach ($this->satuanTurunan as $unit) {
        $this->barang->barangSatuans()->create([
          'satuan_id' => $unit['satuan_id'],
          'konversi_ke_satuan_terkecil' => $unit['konversi'],
          'is_satuan_terkecil' => false,
        ]);
      }
    });

    Flux::toast(
      $this->mode === 'create' ? 'Barang berhasil ditambahkan.' : 'Barang berhasil diubah.',
      variant: 'success',
    );

    $this->modal = false;
    $this->resetForm();
    $this->dispatch('barang-saved');
  }
  public function render()
  {
    return view('livewire.barang.form-dialog-barang', [
      'satuans' => Satuan::query()->orderBy('nama_satuan')->get(),
    ]);
  }
}
