<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id('id_produk');
            $table->foreignId('id_toko')
                  ->constrained('toko', 'id_toko')
                  ->onDelete('cascade');
            $table->foreignId('id_kategori')
                  ->constrained('kategori', 'id_kategori')
                  ->onDelete('restrict');
            $table->string('nama_produk', 150);
            $table->decimal('harga_beli', 15, 2)->default(0);
            $table->decimal('harga_jual', 15, 2)->default(0);
            $table->integer('stok_saat_ini')->default(0);
            $table->integer('stok_minimum')->default(0);
            $table->string('satuan', 30);
            $table->integer('lead_time')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};