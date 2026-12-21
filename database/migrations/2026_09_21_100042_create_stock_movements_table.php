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
    Schema::create('stock_movements', function (Blueprint $table) {
      $table->id();
      $table->string('kode_barang');
      $table->foreign('kode_barang')->references('kode_barang')->on('barangs')->restrictOnDelete();
      $table->foreignId('satuan_barang_id')->constrained('barang_satuans')->cascadeOnDelete();
      $table->string('type', 20);
      $table->integer('quantity');
      $table->integer('quantity_base');
      $table->integer('stock_before');
      $table->integer('stock_after');
      $table->nullableMorphs('reference');
      $table->timestamp('occurred_at');
      $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
      $table->timestamps();

      $table->index(['kode_barang', 'occurred_at']);
      $table->index(['kode_barang', 'type']);
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('stock_movements');
  }
};
