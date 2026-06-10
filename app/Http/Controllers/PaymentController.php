<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PaymentController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN PAYMENT
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $keranjang = Keranjang::where(
                'user_id',
                Auth::id()
            )
            ->with('items.product')
            ->first();

        $beli_langsung = null;

        $jumlah_beli_langsung = 1;

        /*
        |--------------------------------------------------------------------------
        | CEK SESSION BELI LANGSUNG
        |--------------------------------------------------------------------------
        */

        if(session()->has('beli_langsung'))
        {
            $data = session('beli_langsung');

            $beli_langsung = Product::find(
                $data['product_id']
            );

            $jumlah_beli_langsung =
                $data['jumlah'];
        }

        return view(
            'user.payment',
            compact(
                'keranjang',
                'beli_langsung',
                'jumlah_beli_langsung'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | BELI LANGSUNG
    |--------------------------------------------------------------------------
    */

    public function beliLangsung(
        Request $request,
        $id
    )
    {
        $product = Product::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | VALIDASI STOK
        |--------------------------------------------------------------------------
        */

        if($product->stok <= 0)
        {
            return back()->with(
                'error',
                'Stok habis'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI JUMLAH
        |--------------------------------------------------------------------------
        */

        $jumlah = (int) $request->jumlah;

        if($jumlah < 1)
        {
            $jumlah = 1;
        }

        /*
        |--------------------------------------------------------------------------
        | CEK STOK CUKUP
        |--------------------------------------------------------------------------
        */

        if($jumlah > $product->stok)
        {
            return back()->with(
                'error',
                'Stok tidak mencukupi'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | SIMPAN SESSION
        |--------------------------------------------------------------------------
        */

        session([

            'beli_langsung' => [

                'product_id' => $product->id,

                'jumlah' => $jumlah

            ]

        ]);

        return redirect('/user/payment');
    }

    /*
    |--------------------------------------------------------------------------
    | CANCEL PAYMENT
    |--------------------------------------------------------------------------
    */

    public function cancel()
    {
        /*
        |--------------------------------------------------------------------------
        | HAPUS SESSION
        |--------------------------------------------------------------------------
        */

        session()->forget(
            'beli_langsung'
        );

        return redirect()
            ->route('user.product')
            ->with(
                'success',
                'Kembali ke halaman produk'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES PAYMENT
    |--------------------------------------------------------------------------
    */

    public function proses()
    {
        /*
        |--------------------------------------------------------------------------
        | BELI LANGSUNG
        |--------------------------------------------------------------------------
        */

        if(session()->has('beli_langsung'))
        {
            $data = session(
                'beli_langsung'
            );

            $product = Product::find(
                $data['product_id']
            );

            $jumlah = $data['jumlah'];

            /*
            |--------------------------------------------------------------------------
            | VALIDASI PRODUCT
            |--------------------------------------------------------------------------
            */

            if(!$product)
            {
                return back()->with(
                    'error',
                    'Produk tidak ditemukan'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | VALIDASI STOK
            |--------------------------------------------------------------------------
            */

            if($product->stok < $jumlah)
            {
                return back()->with(
                    'error',
                    'Stok tidak cukup'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | TOTAL
            |--------------------------------------------------------------------------
            */

            $total =
                ($product->harga * $jumlah)
                + 10000;

            /*
            |--------------------------------------------------------------------------
            | BUAT PESANAN
            |--------------------------------------------------------------------------
            */

            $pesanan = Pesanan::create([

                'user_id' => Auth::id(),

                'total_harga' => $total,

                'status' => 'diproses'

            ]);

            /*
            |--------------------------------------------------------------------------
            | DETAIL PESANAN
            |--------------------------------------------------------------------------
            */

            DetailPesanan::create([

                'pesanan_id' => $pesanan->id,

                'product_id' => $product->id,

                'jumlah' => $jumlah,

                'harga' => $product->harga

            ]);

            /*
            |--------------------------------------------------------------------------
            | KURANGI STOK
            |--------------------------------------------------------------------------
            */

            $product->stok -= $jumlah;

            $product->save();

            /*
            |--------------------------------------------------------------------------
            | HAPUS SESSION
            |--------------------------------------------------------------------------
            */

            session()->forget(
                'beli_langsung'
            );

            return redirect('/user/riwayat')
                ->with(
                    'success',
                    'Pembayaran berhasil'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | DARI KERANJANG
        |--------------------------------------------------------------------------
        */

        $keranjang = Keranjang::where(
                'user_id',
                Auth::id()
            )
            ->with('items.product')
            ->first();

        /*
        |--------------------------------------------------------------------------
        | VALIDASI KERANJANG
        |--------------------------------------------------------------------------
        */

        if(
            !$keranjang ||
            $keranjang->items->count() == 0
        )
        {
            return back()->with(
                'error',
                'Keranjang kosong'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | HITUNG TOTAL
        |--------------------------------------------------------------------------
        */

        $total = 0;

        foreach($keranjang->items as $item)
        {
            $total +=
                $item->jumlah *
                $item->product->harga;
        }

        /*
        |--------------------------------------------------------------------------
        | TAMBAH ONGKIR
        |--------------------------------------------------------------------------
        */

        $total += 10000;

        /*
        |--------------------------------------------------------------------------
        | BUAT PESANAN
        |--------------------------------------------------------------------------
        */

        $pesanan = Pesanan::create([

            'user_id' => Auth::id(),

            'total_harga' => $total,

            'status' => 'diproses'

        ]);

        /*
        |--------------------------------------------------------------------------
        | DETAIL PESANAN
        |--------------------------------------------------------------------------
        */

        foreach($keranjang->items as $item)
        {
            /*
            |--------------------------------------------------------------------------
            | VALIDASI STOK
            |--------------------------------------------------------------------------
            */

            if(
                $item->product->stok <
                $item->jumlah
            )
            {
                return back()->with(
                    'error',
                    'Stok produk tidak cukup'
                );
            }

            DetailPesanan::create([

                'pesanan_id' => $pesanan->id,

                'product_id' => $item->product_id,

                'jumlah' => $item->jumlah,

                'harga' => $item->product->harga

            ]);

            /*
            |--------------------------------------------------------------------------
            | KURANGI STOK
            |--------------------------------------------------------------------------
            */

            $item->product->stok -=
                $item->jumlah;

            $item->product->save();
        }

        /*
        |--------------------------------------------------------------------------
        | HAPUS ITEM KERANJANG
        |--------------------------------------------------------------------------
        */

        $keranjang->items()->delete();

        return redirect('/user/riwayat')
            ->with(
                'success',
                'Pembayaran berhasil'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | RIWAYAT
    |--------------------------------------------------------------------------
    */

    public function riwayat()
    {
        $pesanans = Pesanan::where(
                'user_id',
                Auth::id()
            )
            ->latest()
            ->get();

        return view(
            'user.riwayat',
            compact('pesanans')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | INVOICE PDF
    |--------------------------------------------------------------------------
    */

    public function invoice($id)
    {
        $pesanan = Pesanan::with(

                'detail.product',
                'user'

            )
            ->findOrFail($id);

        $pdf = Pdf::loadView(

            'user.invoice',

            compact('pesanan')

        );

        return $pdf->stream(
            'invoice.pdf'
        );
    }
}