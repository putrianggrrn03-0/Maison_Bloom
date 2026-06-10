<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // TAMPIL PRODUK
    public function index()
    {
        $products = Product::latest()->get();

        return view('admin.product', compact('products'));
    }

    // TAMBAH PRODUK
    public function store(Request $request)
    {
        $gambar = null;

        if($request->hasFile('gambar'))
        {
            $gambar = $request->file('gambar')
                        ->store('products', 'public');
        }

        Product::create([
            'nama_produk' => $request->nama_produk,
            'kategori' => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'harga' => $request->harga,
            'stok' => $request->stok,
            'gambar' => $gambar
        ]);

        return back();
    }

    // UPDATE PRODUK
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        if($request->hasFile('gambar'))
        {
            if($product->gambar)
            {
                Storage::disk('public')
                    ->delete($product->gambar);
            }

            $gambar = $request->file('gambar')
                        ->store('products', 'public');

            $product->gambar = $gambar;
        }

        $product->nama_produk = $request->nama_produk;
        $product->kategori = $request->kategori;
        $product->deskripsi = $request->deskripsi;
        $product->harga = $request->harga;
        $product->stok = $request->stok;

        $product->save();

        return back();
    }

    // HAPUS PRODUK
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if($product->gambar)
        {
            Storage::disk('public')
                ->delete($product->gambar);
        }

        $product->delete();

        return back();
    }
}