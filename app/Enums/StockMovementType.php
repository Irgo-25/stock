<?php

namespace App\Enums;

enum StockMovementType: string
{
    case In = 'barang masuk';
    case Out = 'barang keluar';
    case SO = 'stock opname';

    public function label()
    {
      return match($this) {
        self::In => 'Barang Masuk',
        self::Out => 'Barang Keluar',
        self::SO => 'Stock Opname',
      };
    }
}
