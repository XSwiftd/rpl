<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Toko extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'toko';
    protected $primaryKey = 'id_toko';

    protected $fillable = [
        'nama_pemilik',
        'nama_toko',
        'username',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function kategori()
    {
        return $this->hasMany(Kategori::class, 'id_toko', 'id_toko');
    }

    public function produk()
    {
        return $this->hasMany(Produk::class, 'id_toko', 'id_toko');
    }

    public function pelanggan()
    {
        return $this->hasMany(Pelanggan::class, 'id_toko', 'id_toko');
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_toko', 'id_toko');
    }
}