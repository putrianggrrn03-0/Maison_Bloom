<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemKeranjang extends Model
{
    protected $table = 'item_keranjang';

    protected $fillable = [
        'keranjang_id',
        'product_id',
        'jumlah'
    ];

    // RELASI PRODUCT
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    // RELASI KERANJANG
    public function keranjang()
    {
        return $this->belongsTo(Keranjang::class);
    }
}
