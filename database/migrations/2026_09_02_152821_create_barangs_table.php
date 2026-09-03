<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('barangs', function (Blueprint $table) {
      $table->string('kode_barang', 10)->primary();
      $table->string('nama_barang');
      $table->foreignId('satuan_id')->constrained('satuans');
      $table->integer('stok')->default(0);
      $table->foreignId('created_user')->constrained('users');
      $table->foreignId('updated_user')->nullable()->constrained('users');
      $table->timestamps();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('barangs');
  }
};
