<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_transaksi', function (Blueprint $table) {
            $table->id('id_detail');
            $table->foreignId('id_transaksi')
                  ->constrained('transaksi', 'id_transaksi')
                  ->onDelete('cascade');
            $table->foreignId('id_produk')
                  ->constrained('produk', 'id_produk')
                  ->onDelete('restrict');
            $table->integer('jumlah');
            $table->decimal('harga_beli_saat_ini', 15, 2)->default(0);
            $table->decimal('harga_jual_saat_ini', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi');
    }
};