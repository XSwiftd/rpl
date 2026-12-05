<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Utang extends Model
{
    use HasFactory;

    protected $table = 'utang';
    protected $primaryKey = 'id_utang';

    protected $fillable = [
        'id_transaksi',
        'id_pelanggan',
        'jumlah_utang',
        'status_utang',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_utang' => 'decimal:2',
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

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }
}