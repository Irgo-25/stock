<?php

namespace App\Models;

use App\Models\BarangSatuan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Barang extends Model
{
  protected $table = 'barangs';

  protected $primaryKey = 'kode_barang';

  public $incrementing = false;

  protected $keyType = 'string';

  protected $fillable = [
    'kode_barang',
    'nama_barang',
    'satuan_id',
    'stok',
    'created_user',
    'updated_user',
  ];

  public function satuan(): BelongsTo
  {
    return $this->belongsTo(Satuan::class);
  }

  public function barangSatuans(): HasMany
  {
    return $this->hasMany(BarangSatuan::class, 'kode_barang', 'kode_barang');
  }

  public function stockMovements(): HasMany
  {
    return $this->hasMany(StockMovement::class, 'kode_barang', 'kode_barang');
  }
}
