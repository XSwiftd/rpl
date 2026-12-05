<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggan';
    protected $primaryKey = 'id_pelanggan';

    protected $fillable = [
        'id_toko',
        'nama_pelanggan',
        'nomor_telepon',
        'alamat',
    ];

    public function scopeMilikToko(Builder $query, int $idToko): Builder
    {
        return $query->where('id_toko', $idToko);
    }

    public function toko()
    {
        return $this->belongsTo(Toko::class, 'id_toko', 'id_toko');
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function utang()
    {
        return $this->hasMany(Utang::class, 'id_pelanggan', 'id_pelanggan');
    }
}