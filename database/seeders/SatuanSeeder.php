<?php

namespace Database\Seeders;

use App\Models\Satuan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SatuanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $satuan = Satuan::create([
            'nama_satuan' => 'Pieces',
            'kode_satuan' => 'PCS',
        ]);
        $satuan2 = Satuan::create([
            'nama_satuan' => 'Roll',
            'kode_satuan' => 'ROLL',
        ]);
        $satuan3 = Satuan::create([
            'nama_satuan' => 'Pack',
            'kode_satuan' => 'PACK',
        ]);
        $satuan4 = Satuan::create([
            'nama_satuan' => 'Set',
            'kode_satuan' => 'SET',
        ]);
        $satuan5 = Satuan::create([
            'nama_satuan' => 'Botol',
            'kode_satuan' => 'BOTOL',
        ]);
    }
}
