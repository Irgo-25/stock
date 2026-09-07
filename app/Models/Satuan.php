<?php

namespace App\Models;

use App\Models\BarangSatuan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Satuan extends Model
{
  protected $table = 'satuans';
  protected $fillable = [
    'nama_satuan',
    'kode_satuan',
  ];

  public function barangSatuans(): HasMany
  {
    return $this->hasMany(BarangSatuan::class);
  }
}
