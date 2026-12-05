<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MutasiStok extends Model
{
    use HasFactory;

    protected $table = 'mutasi_stok';
    protected $primaryKey = 'id_mutasi';

    protected $fillable = [
        'id_produk',
        'tanggal_mutasi',
        'jenis_mutasi',
        'jumlah_perubahan',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mutasi' => 'datetime',
            'jumlah_perubahan' => 'integer',
        ];
    }

    // Isolasi data toko melalui relasi produk (karena mutasi_stok tidak memiliki id_toko langsung)
    public function scopeMilikToko(Builder $query, int $idToko): Builder
    {
        return $query->whereHas('produk', function (Builder $q) use ($idToko) {
            $q->where('id_toko', $idToko);
        });
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }
}