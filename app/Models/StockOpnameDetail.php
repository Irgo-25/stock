<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockOpnameDetail extends Model
{
  protected $table = 'stock_opname_details';

  protected $fillable = [
    'stock_opname_id',
    'kode_barang',
    'stok_sistem',
    'stok_fisik',
    'selisih',
    'keterangan',
  ];

  protected function casts(): array
  {
    return [
      'stok_sistem' => 'integer',
      'stok_fisik' => 'integer',
      'selisih' => 'integer',
    ];
  }

  public function stockOpname(): BelongsTo
  {
    return $this->belongsTo(StockOpname::class, 'stock_opname_id');
  }

  public function barang(): BelongsTo
  {
    return $this->belongsTo(Barang::class, 'kode_barang', 'kode_barang');
  }
}
