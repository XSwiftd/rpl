<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mutasi_stok', function (Blueprint $table) {
            $table->id('id_mutasi');
            $table->foreignId('id_produk')
                  ->constrained('produk', 'id_produk')
                  ->onDelete('restrict');
            $table->dateTime('tanggal_mutasi');
            $table->enum('jenis_mutasi', ['Masuk', 'Keluar', 'Penyesuaian']);
            $table->integer('jumlah_perubahan');
            $table->string('keterangan', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mutasi_stok');
    }
};