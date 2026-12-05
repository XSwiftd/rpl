<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id('id_transaksi');
            $table->foreignId('id_toko')
                  ->constrained('toko', 'id_toko')
                  ->onDelete('cascade');
            $table->foreignId('id_pelanggan')
                  ->nullable()
                  ->constrained('pelanggan', 'id_pelanggan')
                  ->onDelete('restrict');
            $table->dateTime('tanggal_transaksi');
            $table->decimal('total_bayar', 15, 2);
            $table->enum('metode_pembayaran', ['Tunai', 'Utang']);
            $table->decimal('uang_dibayar', 15, 2)->nullable();
            $table->decimal('kembalian', 15, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};