@extends('user.header')
@section('content')

    <div class="payment-container">

        <h2 class="d-flex justify-content-center mb-4">Pembayaran</h2>

        <div class="payment-card">

            <h5>Ringkasan Pesanan</h5>

            <div class="summary-item">
                <span>Subtotal</span>
                <span>Rp 600.000</span>
            </div>

            <div class="summary-item">
                <span>Ongkir</span>
                <span>Rp 50.000</span>
            </div>

            <hr>

            <div class="summary-item total">
                <span>Total</span>
                <span>Rp 650.000</span>
            </div>

            <hr>

            <h6>Metode Pembayaran</h6>

            <div class="payment-methods">
                <label>
                    <input type="radio" name="payment" checked>
                    Transfer Bank
                </label>

                <label>
                    <input type="radio" name="payment">
                    E-Wallet (OVO / DANA)
                </label>

                <label>
                    <input type="radio" name="payment">
                    COD (Bayar di tempat)
                </label>
            </div>

            <button class="pay-btn" onclick="payNow()">
    Bayar Sekarang
</button>
        </div>

    </div>

    <script>
        function payNow() {
    alert("Pembayaran berhasil 🌸");
    window.location.href = "{{ route('user.home') }}";
}
    </script>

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
            background: #c9a227;
        }
    </style>

@endsection