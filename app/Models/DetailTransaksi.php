<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    use HasFactory;

    protected $table = 'detail_transaksi';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_transaksi',
        'id_produk',
        'jumlah',
        'harga_beli_saat_ini',
        'harga_jual_saat_ini',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'harga_beli_saat_ini' => 'decimal:2',
            'harga_jual_saat_ini' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    // Isolasi data toko melalui relasi transaksi
    public function scopeMilikToko(Builder $query, int $idToko): Builder
    {
        return $query->whereHas('transaksi', function (Builder $q) use ($idToko) {
            $q->where('id_toko', $idToko);
        });
    }

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id_transaksi');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}