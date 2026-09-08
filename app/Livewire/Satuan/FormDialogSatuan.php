<?php

namespace App\Livewire\Satuan;

use App\Models\Satuan;
use Flux\Flux;
use Livewire\Attributes\On;
use Livewire\Component;

class FormDialogSatuan extends Component
{
  public $satuan;
  public $modal = false;
  public $mode = 'create';

  public $nama_satuan;

  public $kode_satuan;

  protected function rules(): array
  {
    return [
      'nama_satuan' => 'required|string|max:255',
      'kode_satuan' => 'required|string|max:255|unique:satuans,kode_satuan,' . ($this->satuan?->id ?? 'NULL') . ',id',
    ];
  }
  protected function messages(): array
  {
    return [
      'nama_satuan.required' => 'Nama Satuan harus diisi.',
      'kode_satuan.required' => 'Kode Satuan harus diisi.',
      'kode_satuan.unique' => 'Kode Satuan sudah digunakan.',
    ];
  }

  public function updatedModal($value)
  {
    if (!$value) {
      $this->resetForm();
    }
  }
  public function resetForm()
  {
    $this->reset(['nama_satuan', 'kode_satuan']);
    $this->resetValidation();
  }
  #[On('create-satuan')]
  public function createSatuan()
  {
    $this->satuan = null;
    $this->mode = 'create';
    $this->modal = true;
  }

  #[On('edit-satuan')]
  public function editSatuan($id)
  {
    $satuan = Satuan::findOrFail($id);
    $this->satuan = $satuan;
    $this->mode = 'edit';
    $this->nama_satuan = $satuan->nama_satuan;
    $this->kode_satuan = $satuan->kode_satuan;
    $this->modal = true;
  }


  public function save()
  {
    $this->validate();
    if ($this->mode === 'create') {
      // Code for creating a new satuan
      $satuan = new Satuan;
      $satuan->nama_satuan = $this->nama_satuan;
      $satuan->kode_satuan = $this->kode_satuan;
      $satuan->save();
      Flux::toast('Satuan berhasil ditambahkan.', variant: 'success');
    } else {
      $this->satuan->update([
        'nama_satuan' => $this->nama_satuan,
        'kode_satuan' => $this->kode_satuan,
      ]);
      Flux::toast('Satuan berhasil diubah.', variant: 'success');
    }
    $this->modal = false;
    $this->resetForm();
    $this->dispatch('satuan-saved');
  }

  public function render()
  {
    return view('livewire.satuan.form-dialog-satuan');
  }
}
