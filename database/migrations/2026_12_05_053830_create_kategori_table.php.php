<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori', function (Blueprint $table) {
            $table->id('id_kategori');
            $table->foreignId('id_toko')
                  ->constrained('toko', 'id_toko')
                  ->onDelete('cascade');
            $table->string('nama_kategori', 100);
            $table->timestamps();

            // Menjamin nama kategori unik per toko (STR-002)
            $table->unique(['id_toko', 'nama_kategori']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori');
    }
};