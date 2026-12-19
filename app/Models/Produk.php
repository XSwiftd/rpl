<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'id_toko',
        'id_kategori',
        'nama_produk',
        'harga_beli',
        'harga_jual',
        'stok_saat_ini',
        'stok_minimum',
        'satuan',
        'lead_time',
    ];

    protected function casts(): array
    {
        return [
            'harga_beli' => 'decimal:2',
            'harga_jual' => 'decimal:2',
            'stok_saat_ini' => 'integer',
            'stok_minimum' => 'integer',
            'lead_time' => 'integer',
        ];
    }

    public function scopeMilikToko(Builder $query, int $idToko): Builder
    {
        return $query->where('id_toko', $idToko);
    }

    public function scopeStokMenipis(Builder $query): Builder
    {
        return $query->whereColumn('stok_saat_ini', '<=', 'stok_minimum');
    }

    public function isStokMenipis(): bool
    {
        return $this->stok_saat_ini <= $this->stok_minimum;
    }

    public function isOutOfStock(): bool
    {
        return $this->stok_saat_ini <= 0;
    }

    public function stockDeficit(): int
    {
        return max(0, (int) $this->stok_minimum - (int) $this->stok_saat_ini);
    }

    public function toko()
    {
        return $this->belongsTo(Toko::class, 'id_toko', 'id_toko');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function mutasiStok()
    {
        return $this->hasMany(MutasiStok::class, 'id_produk', 'id_produk');
    }

    public function detailTransaksi()
    {
        return $this->hasMany(DetailTransaksi::class, 'id_produk', 'id_produk');
    }
}