@extends('user.header')

@section('content')

    @php

        $subtotal = 0;

        /*
        |--------------------------------------------------------------------------
        | BELI LANGSUNG
        |--------------------------------------------------------------------------
        */

        if (isset($beli_langsung)) {
            $subtotal = $beli_langsung->harga;
        }

        /*
        |--------------------------------------------------------------------------
        | DARI KERANJANG
        |--------------------------------------------------------------------------
        */ elseif ($keranjang) {
            foreach ($keranjang->items as $item) {
                $subtotal +=
                    $item->jumlah *
                    $item->product->harga;
            }
        }

    @endphp

    <div class="payment-container">

        <h2 class="d-flex justify-content-center mb-4">
            Pembayaran
        </h2>

        <div class="payment-card">

            <h5>Ringkasan Pesanan</h5>

            {{-- BELI LANGSUNG --}}
            @if(isset($beli_langsung))

                <div class="mb-3">

                    <strong>
                        {{ $beli_langsung->nama_produk }}
                    </strong>

                    <br>

                    Harga:
                    Rp {{ number_format($beli_langsung->harga, 0, ',', '.') }}

                </div>

            @endif

            {{-- DARI KERANJANG --}}
            @if(!isset($beli_langsung) && $keranjang)

                @foreach($keranjang->items as $item)

                    <div class="mb-3">

                        <strong>
                            {{ $item->product->nama_produk }}
                        </strong>

                        <br>

                        Jumlah:
                        {{ $item->jumlah }}

                        <br>

                        Harga:
                        Rp {{ number_format($item->product->harga, 0, ',', '.') }}

                    </div>

                @endforeach

            @endif

            <div class="summary-item">

                <span>
                    Subtotal
                </span>

                <span>
                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                </span>

            </div>

            <div class="summary-item">

                <span>
                    Ongkir
                </span>

                <span>
                    Rp 10.000
                </span>

            </div>

            <hr>

            <div class="summary-item total">

                <span>
                    Total
                </span>

                <span>
                    Rp {{ number_format($subtotal + 10000, 0, ',', '.') }}
                </span>

            </div>

            <hr>

            <h6>Metode Pembayaran</h6>

            <div class="payment-methods">

                <label>

                    <input type="radio" name="payment" checked>

                    COD (Bayar di tempat)

                </label>

            </div>

            <form action="{{ route('user.payment.proses') }}" method="POST">

                @csrf

                <button type="submit" class="pay-btn">

                    Bayar Sekarang

                </button>

                <a href="{{ route('user.payment.cancel') }}" class="cancel-btn btn">

                    Cancel

                </a>

            </form>

        </div>

    </div>

    <style>
        .payment-container {
            max-width: 700px;
            margin: 60px auto;
        }

        .payment-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin: 8px 0;
        }

        .total {
            font-weight: bold;
            font-size: 18px;
        }

        .payment-methods {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin: 15px 0;
        }

        .payment-methods label {
            background: #f8f9fc;
            padding: 10px;
            border-radius: 10px;
            cursor: pointer;
        }

        .pay-btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 25px;
            background: #c9a227;
            color: white;
            font-weight: bold;
            transition: 0.3s;
        }

        .pay-btn:hover {
            background: #b8921f;
        }

        .cancel-btn {
            width: 100%;
            margin-top: 10px;
            padding: 12px;
            border-radius: 25px;
            border: 1px solid #c9a227;
            background: white;
            color: #c9a227;
            font-weight: bold;
            transition: 0.3s;
            text-align: center;
        }

        .cancel-btn:hover {
            background: #c9a227;
            color: white;
        }
    </style>

@endsection