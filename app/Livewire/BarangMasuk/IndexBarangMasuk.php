<?php

namespace App\Livewire\BarangMasuk;

use App\Models\BarangMasuk;
use App\Models\Satuan;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\Attributes\On;
use Livewire\WithPagination;

class IndexBarangMasuk extends Component
{
    use WithPagination;

    public $perPage = 5;
    public $search = '';
    public $sortColumn = 'tanggal_masuk';
    public $sortDirection = 'desc';
    public $deleteKodeTransaksi;
    public $deleteModal = false;

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function toggleSort($column)
    {
        if (! in_array($column, ['kode_transaksi', 'tanggal_masuk', 'kode_barang', 'jumlah_masuk', 'satuan_id'], true)) {
            return;
        }

        if ($this->sortColumn === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortColumn = $column;
            $this->sortDirection = 'asc';
        }

        $this->resetPage();
        unset($this->barangMasuks);
    }

    #[Computed]
    public function barangMasuks()
    {
        $query = BarangMasuk::with(['barang', 'satuan'])
            ->where(function ($query) {
                $query->where('kode_transaksi', 'like', "%{$this->search}%")
                    ->orWhere('kode_barang', 'like', "%{$this->search}%")
                    ->orWhere('keterangan', 'like', "%{$this->search}%")
                    ->orWhereHas('barang', function ($query) {
                        $query->where('nama_barang', 'like', "%{$this->search}%");
                    });
            });

        if ($this->sortColumn === 'satuan_id') {
            $query->orderBy(
                Satuan::select('nama_satuan')
                    ->whereColumn('satuans.id', 'barang_masuk.satuan_id'),
                $this->sortDirection,
            );
        } else {
            $query->orderBy($this->sortColumn, $this->sortDirection);
        }

        return $query->paginate($this->perPage);
    }

    #[On('barang-masuk-saved')]
    public function refreshTable()
    {
        unset($this->barangMasuks);
    }

    public function confirmDelete($kodeTransaksi)
    {
        $this->deleteKodeTransaksi = $kodeTransaksi;
        $this->deleteModal = true;
    }

    public function deleteConfirmed()
    {
        BarangMasuk::findOrFail($this->deleteKodeTransaksi)->delete();

        $this->deleteModal = false;
        $this->deleteKodeTransaksi = null;
        unset($this->barangMasuks);

        if ($this->getPage() > 1 && $this->barangMasuks->isEmpty()) {
            $this->previousPage();
            unset($this->barangMasuks);
        }
    }

    public function render()
    {
        return view('livewire.barang-masuk.index-barang-masuk');
    }
}
