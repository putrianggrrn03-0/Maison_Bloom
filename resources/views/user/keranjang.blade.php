@extends('user.header')
@section('content')

    <h2 class="history-title d-flex justify-content-center  mx-5 mb-4">Keranjang</h2>
    <!-- CART -->
    <div class="cart-container">

        <div class="cart-items">


            <!-- ITEM -->
            <div class="cart-card" data-price="350000">
                <img src="violet.jpeg">
                <div class="product-info">
                    <h5>Violet</h5>
                    <p>Rp 350.000</p>
                </div>
                <div class="text-end">
                    <button class="qty-btn minus">-</button>
                    <span class="qty mx-2">1</span>
                    <button class="qty-btn plus">+</button>
                    <br>
                    <button class="remove-btn">Hapus</button>
                </div>
            </div>

            <!-- ITEM -->
            <div class="cart-card" data-price="250000">
                <img src="nude.jpeg">
                <div class="product-info">
                    <h5>Nude Flower</h5>
                    <p>Rp 250.000</p>
                </div>
                <div class="text-end">
                    <button class="qty-btn minus">-</button>
                    <span class="qty mx-2">1</span>
                    <button class="qty-btn plus">+</button>
                    <br>
                    <button class="remove-btn">Hapus</button>
                </div>
            </div>

        </div>

        <!-- SUMMARY -->
        <div class="summary">
            <h5>Ringkasan Belanja</h5>

            <p><span>Subtotal</span><span id="subtotal"></span></p>
            <p><span>Ongkir</span><span>Rp 50.000</span></p>
            <p class="total"><span>Total</span><span id="total"></span></p>

            <!-- ✨ TAMBAHAN KATA-KATA -->
            <p class="checkout-text">
                Pastikan pesanan Anda sudah sesuai sebelum melanjutkan ke proses pembayaran.
            </p>

            <a href="{{ route('payment') }}" class="checkout-btn btn" onclick="checkout()">
                Checkout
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

        .checkout-btn {
            width: 100%;
            margin-top: 10px;
            padding: 10px;
            border-radius: 20px;
            border: none;
            background: #c9a227;
            color: white;
        }
    </style>

@endsection('user.footer')