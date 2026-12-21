<?php

namespace App\Models;

use App\Models\Barang;
use App\Models\Satuan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class BarangMasuk extends Model
{
    protected $table = 'barang_masuk';

    protected $primaryKey = 'kode_transaksi';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kode_transaksi',
        'tanggal_masuk',
        'kode_barang',
        'jumlah_masuk',
        'satuan_barang_id',
        'keterangan',
        'created_user',
        'updated_user',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
        ];
    }

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'kode_barang', 'kode_barang');
    }

    public function satuan(): BelongsTo
    {
        return $this->belongsTo(Satuan::class, 'satuan_barang_id');
    }
    public function stockMovements(): MorphMany
    {
      return $this->morphMany(StockMovement::class, 'reference');
    }
}