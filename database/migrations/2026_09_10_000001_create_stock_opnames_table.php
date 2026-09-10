<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::create('stock_opnames', function (Blueprint $table) {
      $table->id();
      $table->string('nama_opname');
      $table->date('tanggal_opname');
      $table->text('keterangan')->nullable();
      $table->string('status')->default('draft');
      $table->foreignId('created_by')->constrained('users');
      $table->foreignId('approved_by')->nullable()->constrained('users');
      $table->timestamp('approved_at')->nullable();
      $table->timestamps();
    });

    Schema::create('stock_opname_details', function (Blueprint $table) {
      $table->id();
      $table->foreignId('stock_opname_id')->constrained('stock_opnames')->cascadeOnDelete();
      $table->string('kode_barang', 10);
      $table->integer('stok_sistem');
      $table->integer('stok_fisik')->nullable();
      $table->integer('selisih')->nullable();
      $table->text('keterangan')->nullable();
      $table->timestamps();

      $table->foreign('kode_barang')
        ->references('kode_barang')
        ->on('barangs')
        ->cascadeOnDelete();

      $table->unique(['stock_opname_id', 'kode_barang']);
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('stock_opname_details');
    Schema::dropIfExists('stock_opnames');
  }
};
