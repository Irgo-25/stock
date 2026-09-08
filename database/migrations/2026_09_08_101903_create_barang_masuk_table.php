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
        Schema::create('barang_masuk', function (Blueprint $table) {
            $table->string('kode_transaksi', 20)->primary();
            $table->date('tanggal_masuk');
            $table->string('kode_barang', 20);
            $table->foreign('kode_barang')->references('kode_barang')->on('barangs')->restrictOnDelete();
            $table->integer('jumlah_masuk');
            $table->foreignId('satuan_barang_id')->on('barang_satuans')->cascadeOnDelete();
            $table->string('keterangan', 255)->nullable();
            $table->foreignId('created_user')->constrained('users');
            $table->foreignId('updated_user')->nullable()->constrained('users');
            $table->timestamps();

            $table->index('kode_barang');
            $table->index('tanggal_masuk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang_masuk');
    }
};
