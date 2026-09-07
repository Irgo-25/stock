<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::create('barang_satuans', function (Blueprint $table) {
      $table->id();
      $table->string('kode_barang', 10);
      $table->foreignId('satuan_id')->constrained('satuans')->restrictOnDelete();
      $table->unsignedInteger('konversi_ke_satuan_terkecil')->default(1);
      $table->boolean('is_satuan_terkecil')->default(false);
      $table->timestamps();

      $table->foreign('kode_barang')
        ->references('kode_barang')
        ->on('barangs')
        ->cascadeOnDelete();
      $table->unique(['kode_barang', 'satuan_id']);
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('barang_satuans');
  }
};
