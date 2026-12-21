<?php

namespace App\Models;

use App\Enums\StockMovementType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class StockMovement extends Model
{
    protected $casts = [
      'type' => StockMovementType::class,
      'quantity'=> 'integer',
      'quantity_base'=> 'integer',
      'stock_before'=> 'integer',
      'stock_after'=> 'integer',
      'occurred_at'=> 'datetime',
    ];

    protected $guarded = ['id'];

    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class, 'kode_barang', 'kode_barang');
    }

    public function satuan(): BelongsTo
    {
        return $this->belongsTo(Satuan::class, 'satuan_barang_id');
    }
    public function reference(): MorphTo
    {
      return $this->morphTo();
    }
    public function createdBy(): BelongsTo
    {
      return $this->belongsTo(User::class, 'created_by');
    }
}
