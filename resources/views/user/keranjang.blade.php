@extends('user.header')
@section('content')

    <h2 class="history-title d-flex justify-content-center  mx-5 mb-4">Keranjang</h2>
    <!-- CART -->
    <div class="cart-container">

        <div class="cart-items">


            <!-- ITEM -->
            @php
                $subtotal = 0;
            @endphp

            @if($keranjang && $keranjang->items->count() > 0)

                @foreach($keranjang->items as $item)

                    @php
                        $subtotal += $item->jumlah * $item->product->harga;
                    @endphp

                    <div class="cart-card">

                        @if($item->product->gambar)
                            <img src="{{ asset('storage/' . $item->product->gambar) }}">
                        @else
                            <img src="{{ asset('images/latar/flower2.png') }}">
                        @endif

                        <div class="product-info">

                            <h5>
                                {{ $item->product->nama_produk }}
                            </h5>

                            <p>
                                Rp {{ number_format($item->product->harga, 0, ',', '.') }}
                            </p>

                            <div class="qty-box">

                                <form action="{{ route('user.keranjang.kurang', $item->id) }}" method="POST">

                                    @csrf

                                    <button class="qty-btn">
                                        -
                                    </button>

                                </form>

                                <span class="qty-number">
                                    {{ $item->jumlah }}
                                </span>

                                <form action="{{ route('user.keranjang.tambahJumlah', $item->id) }}" method="POST">

                                    @csrf

                                    <button class="qty-btn">
                                        +
                                    </button>

                                </form>

                            </div>

                        </div>

                        <div class="text-end">

                            <form action="/keranjang/hapus/{{ $item->id }}" method="POST">

                                @csrf

                                <button class="remove-btn">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </div>

                @endforeach
            @else

                <div class="cart-card">
                    <div class="product-info">
                        <h5>Keranjang masih kosong 🌸</h5>
                        <p>Silahkan pilih produk terlebih dahulu.</p>
                    </div>
                </div>

            @endif

        </div>

        <!-- SUMMARY -->
        <div class="summary">
            <h5>Ringkasan Belanja</h5>

            <p><span>Subtotal</span><span> Rp {{ number_format($subtotal, 0, ',', '.') }}</span></p>
            <p><span>Ongkir</span><span>Rp 10.000</span></p>
            <p class="total"><span>Total</span><span> Rp {{ number_format($subtotal + 10000, 0, ',', '.') }}</span></p>

            <!-- ✨ TAMBAHAN KATA-KATA -->
            <p class="checkout-text">
                Pastikan pesanan Anda sudah sesuai sebelum melanjutkan ke proses pembayaran.
            </p>

            <a href="{{ route('user.payment') }}" class="checkout-btn btn" onclick="checkout()">
                Checkout
            </a>

            <a href="{{ route('user.product') }}" class="continue-btn btn">

                ← Lanjut Belanja

            </a>
        </div>

    </div>

    <!-- ✅ SCRIPT DIPINDAH KE SINI -->
    <script>
        function updateTotal() {
            let subtotal = 0;

            document.querySelectorAll('.cart-card').forEach(card => {
                let price = parseInt(card.dataset.price);
                let qty = parseInt(card.querySelector('.qty').innerText);
                subtotal += price * qty;
            });

            document.getElementById('subtotal').innerText =
                "Rp " + subtotal.toLocaleString("id-ID");

            document.getElementById('total').innerText =
                "Rp " + (subtotal + 50000).toLocaleString("id-ID");
        }

        document.querySelectorAll(".plus").forEach(btn => {
            btn.onclick = () => {
                let qty = btn.parentElement.querySelector(".qty");
                qty.innerText = parseInt(qty.innerText) + 1;
                updateTotal();
            };
        });

        document.querySelectorAll(".minus").forEach(btn => {
            btn.onclick = () => {
                let qty = btn.parentElement.querySelector(".qty");
                if (qty.innerText > 1) {
                    qty.innerText--;
                    updateTotal();
                }
            };
        });

        document.querySelectorAll(".remove-btn").forEach(btn => {
            btn.onclick = () => {
                btn.closest(".cart-card").remove();
                updateTotal();
            };
        });

        updateTotal();
    </script>

    <style>
        .cart-container {
            max-width: 1100px;
            margin: 50px auto;
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }

        .cart-items {
            flex: 2;
        }

        .cart-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        }

        .cart-card img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 12px;
            border: 3px solid var(--primary);
        }

        .product-info h5 {
            margin: 0;
        }

        .product-info p {
            margin: 5px 0;
            color: #777;
        }

        .qty-btn {
            background: #AEB7A2;
            border: none;
            color: white;
            padding: 5px 10px;
            border-radius: 6px;
        }

        .qty-box {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 10px;
        }

        .qty-number {
            font-weight: bold;
            min-width: 20px;
            text-align: center;
        }

        .remove-btn {
            background: #7B2E2F;
            border: none;
            color: white;
            padding: 5px 10px;
            border-radius: 6px;
            margin-top: 10px;
        }

        .summary {
            flex: 1;
            background: white;
            padding: 25px;
            border-radius: 15px;
            height: fit-content;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        }

        .summary h5 {
            margin-bottom: 15px;
        }

        .summary p {
            display: flex;
            justify-content: space-between;
        }

        .total {
            font-weight: bold;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }

        /* ✨ STYLE KATA-KATA BARU */
        .checkout-text {
            font-size: 13px;
            color: #777;
            margin-top: 10px;
            margin-bottom: 10px;
        }

        .continue-btn {
            width: 100%;
            margin-top: 10px;
            padding: 10px;
            border-radius: 20px;
            border: 1px solid #c9a227;
            background: white;
            color: #c9a227;
            font-weight: 600;
            transition: 0.3s;
        }

        .continue-btn:hover {
            background: #c9a227;
            color: white;
        }

        .checkout-btn {
            width: 100%;
            padding: 12px;
            border-radius: 30px;
            background: linear-gradient(135deg, #7B2E2F, #A84448);
            color: white;
            font-weight: 600;
            border: none;
            letter-spacing: 0.5px;
            box-shadow: 0 5px 15px rgba(123, 46, 47, 0.25);
            transition: all 0.3s ease;
            margin-top: 15px;
        }

        .checkout-btn:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #5e1f20, #91373a);
            color: white;
        }
    </style>

@endsection('user.footer')