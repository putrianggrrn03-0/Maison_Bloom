<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
     public function index(Request $request)
    {
         $products = Product::query();

    /*
    |--------------------------------------------------------------------------
    | SEARCH
    |--------------------------------------------------------------------------
    */

    if($request->search)
    {
        $products->where(
            'nama_produk',
            'like',
            '%' . $request->search . '%'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER KATEGORI
    |--------------------------------------------------------------------------
    */

    if($request->kategori)
    {
        $products->where(
            'kategori',
            $request->kategori
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SORT HARGA
    |--------------------------------------------------------------------------
    */

    if($request->sort == 'lowest')
    {
        $products->orderBy(
            'harga',
            'asc'
        );
    }

    elseif($request->sort == 'highest')
    {
        $products->orderBy(
            'harga',
            'desc'
        );
    }

    $products = $products->get();

    return view(
        'user.product',
        compact('products')
    );
    }
}
