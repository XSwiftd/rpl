<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utang', function (Blueprint $table) {
            $table->id('id_utang');
            $table->foreignId('id_transaksi')
                  ->constrained('transaksi', 'id_transaksi')
                  ->onDelete('cascade');
            $table->foreignId('id_pelanggan')
                  ->constrained('pelanggan', 'id_pelanggan')
                  ->onDelete('restrict');
            $table->decimal('jumlah_utang', 15, 2);
            $table->enum('status_utang', ['Belum Lunas', 'Lunas'])->default('Belum Lunas');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utang');
    }
};