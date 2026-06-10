<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPesanan extends Model
{
    protected $table = 'detail_pesanan';

    protected $fillable = [
        'pesanan_id',
        'product_id',
        'jumlah',
        'harga'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class);
    }
}
