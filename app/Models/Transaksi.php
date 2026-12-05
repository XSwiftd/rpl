<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'id_toko',
        'id_pelanggan',
        'tanggal_transaksi',
        'total_bayar',
        'metode_pembayaran',
        'uang_dibayar',
        'kembalian',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_transaksi' => 'datetime',
            'total_bayar' => 'decimal:2',
            'uang_dibayar' => 'decimal:2',
            'kembalian' => 'decimal:2',
        ];
    }

    public function scopeMilikToko(Builder $query, int $idToko): Builder
    {
        return $query->where('id_toko', $idToko);
    }

    public function toko()
    {
        return $this->belongsTo(Toko::class, 'id_toko', 'id_toko');
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_transaksi', 'id_transaksi');
    }

    public function utang()
    {
        return $this->hasOne(Utang::class, 'id_transaksi', 'id_transaksi');
    }
}