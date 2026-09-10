<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\StockOpnameDetail;

class StockOpname extends Model
{
  protected $table = 'stock_opnames';

  protected $fillable = [
    'nama_opname',
    'tanggal_opname',
    'keterangan',
    'status',
    'created_by',
    'approved_by',
    'approved_at',
  ];

  protected function casts(): array
  {
    return [
      'tanggal_opname' => 'date',
      'approved_at' => 'datetime',
    ];
  }

  public function createdBy(): BelongsTo
  {
    return $this->belongsTo(User::class, 'created_by');
  }

  public function approvedBy(): BelongsTo
  {
    return $this->belongsTo(User::class, 'approved_by');
  }

  public function details(): HasMany
  {
    return $this->hasMany(StockOpnameDetail::class, 'stock_opname_id');
  }
}
