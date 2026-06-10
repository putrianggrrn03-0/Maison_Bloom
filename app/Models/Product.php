<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'nama_produk',
        'kategori',
        'deskripsi',
        'harga',
        'gambar',
        'stok'
    ];

    public function itemKeranjang()
    {
        return $this->hasMany(ItemKeranjang::class);
    }
}
