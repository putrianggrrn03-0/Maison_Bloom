@extends('user.header')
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
        <button class="checkout-btn" onclick="checkout()">Checkout</button>
    </div>

</div>
@endsection ('user.footer')