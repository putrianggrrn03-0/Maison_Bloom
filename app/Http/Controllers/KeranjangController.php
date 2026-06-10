<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\ItemKeranjang;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class KeranjangController extends Controller
{
    // TAMPIL KERANJANG
    public function index()
    {
        $keranjang = Keranjang::where('user_id', Auth::id())
            ->with('items.product')
            ->first();

        return view('user.keranjang', compact('keranjang'));
    }

    // TAMBAH KERANJANG
    public function tambah($id)
    {
        // CARI / BUAT KERANJANG
        $keranjang = Keranjang::firstOrCreate([

            'user_id' => Auth::id()

        ]);

        // CARI ITEM ATAU BUAT BARU
        $item = ItemKeranjang::firstOrNew([

            'keranjang_id' => $keranjang->id,
            'product_id' => $id

        ]);

        // JIKA SUDAH ADA
        if ($item->exists) {

            $item->jumlah += 1;

        }

        // JIKA BELUM ADA
        else {

            $item->jumlah = 1;

        }

        $item->save();

        return redirect('/user/keranjang')
            ->with(
                'success',
                'Produk masuk keranjang'
            );
    }


    // HAPUS ITEM
    public function hapus($id)
    {
        ItemKeranjang::findOrFail($id)->delete();

        return back();
    }

    // TAMBAH JUMLAH
    public function tambahJumlah($id)
    {
        $item = ItemKeranjang::findOrFail($id);

        $item->jumlah += 1;

        $item->save();

        return back();
    }

    // KURANG JUMLAH
    public function kurang($id)
    {
        $item = ItemKeranjang::findOrFail($id);

        if ($item->jumlah > 1) {
            $item->jumlah -= 1;

            $item->save();
        } else {
            $item->delete();
        }

        return back();
    }
}
