<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        // TOTAL USER
        $totalUser = User::count();

        // TOTAL PRODUCT
        $totalProduct = Product::count();

        // TOTAL TRANSAKSI
        $totalTransaksi = Pesanan::count();

        // TOTAL PENDAPATAN
        $totalPendapatan = Pesanan::sum(
            'total_harga'
        );

        // USER TERBARU
        $users = User::latest()
            ->take(5)
            ->get();

        return view(
            'admin.dashboard',
            compact(
                'totalUser',
                'totalProduct',
                'totalTransaksi',
                'totalPendapatan',
                'users'
            )
        );
    }

    public function transaksi()
    {
        $pesanans = Pesanan::with('user')
            ->latest()
            ->get();

        return view(
            'admin.transaksi',
            compact('pesanans')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE STATUS
    |--------------------------------------------------------------------------
    */

    public function updateStatus(Request $request, $id)
    {
        $pesanan = Pesanan::findOrFail($id);

        $pesanan->status =
            $request->status;

        $pesanan->save();

        return back()->with(
            'success',
            'Status berhasil diubah'
        );
    }
}