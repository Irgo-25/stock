<?php

namespace App\Models;

use App\Models\Barang;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BarangSatuan extends Model
{
  protected $table = 'barang_satuans';

  protected $fillable = [
    'kode_barang',
    'satuan_id',
    'konversi_ke_satuan_terkecil',
    'is_satuan_terkecil',
  ];

  protected function casts(): array
  {
    return [
      'konversi_ke_satuan_terkecil' => 'integer',
      'is_satuan_terkecil' => 'boolean',
    ];
  }

  public function barang(): BelongsTo
  {
    return $this->belongsTo(Barang::class, 'kode_barang', 'kode_barang');
  }

  public function satuan(): BelongsTo
  {
    return $this->belongsTo(Satuan::class);
  }
}
