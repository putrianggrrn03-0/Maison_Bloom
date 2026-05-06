@extends('user.header')

@section('content')

<!-- FILTER -->
<div class="filter-box mb-4">
    <div class="row g-2">
        <div class="col-md-4">
            <input type="text" class="form-control" placeholder="Cari bouquet...">
        </div>

        <div class="col-md-3">
            <select class="form-select">
                <option>Semua Kategori</option>
                <option>Mawar</option>
                <option>Tulip</option>
                <option>Mix Bouquet</option>
            </select>
        </div>

        <div class="col-md-3">
            <select class="form-select">
                <option>Urutkan</option>
                <option>Harga Terendah</option>
                <option>Harga Tertinggi</option>
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-custom w-100">Filter</button>
        </div>
    </div>
</div>

<!-- PRODUCT LIST -->
<div class="row g-4 ms-5 mx-5">

    <!-- CARD 1 -->
    <div class="col-md-4">
        <div class="product-card">

            <div class="product-img">
                <img src="{{ asset('images/latar/flower2.png') }}">
            </div>

            <div class="p-3">
                <h6 class="product-title">Bouquet Mawar</h6>

                <p class="product-desc">
                    Bouquet mawar segar untuk momen spesial
                </p>

                <div class="stock">Stok: 10</div>

                <div class="price mb-2">Rp 350.000</div>

                <!-- QTY -->
                <div class="qty-box">
                    <button onclick="kurang(this)" class="qty-btn">-</button>
                    <input type="text" value="1" class="qty-input">
                    <button onclick="tambah(this)" class="qty-btn">+</button>
                </div>

                <!-- BUTTON -->
                <div class="btn-group-custom">
                    <button class="btn btn-outline-gold w-50">Keranjang</button>
                    <button class="btn btn-gold w-50">Beli</button>
                </div>

            </div>
        </div>
    </div>

    <!-- CARD 2 -->
    <div class="col-md-4">
        <div class="product-card">

            <div class="product-img">
                <img src="{{ asset('images/latar/flower2.png') }}">
            </div>

            <div class="p-3">
                <h6 class="product-title">Bouquet Tulip</h6>

                <p class="product-desc">
                    Desain elegan dengan bunga tulip pilihan
                </p>

                <div class="stock">Stok: 8</div>

                <div class="price mb-2">Rp 400.000</div>

                <div class="qty-box">
                    <button onclick="kurang(this)" class="qty-btn">-</button>
                    <input type="text" value="1" class="qty-input">
                    <button onclick="tambah(this)" class="qty-btn">+</button>
                </div>

                <div class="btn-group-custom">
                    <button class="btn btn-outline-gold w-50">Keranjang</button>
                    <button class="btn btn-gold w-50">Beli</button>
                </div>

            </div>
        </div>
    </div>

    <!-- CARD 3 -->
    <div class="col-md-4">
        <div class="product-card">

            <div class="product-img">
                <img src="{{ asset('images/latar/flower2.png') }}">
            </div>

            <div class="p-3">
                <h6 class="product-title">Bouquet Mix</h6>

                <p class="product-desc">
                    Kombinasi bunga cantik dengan warna menarik
                </p>

                <div class="stock">Stok: 5</div>

                <div class="price mb-2">Rp 450.000</div>

                <div class="qty-box">
                    <button onclick="kurang(this)" class="qty-btn">-</button>
                    <input type="text" value="1" class="qty-input">
                    <button onclick="tambah(this)" class="qty-btn">+</button>
                </div>

                <div class="btn-group-custom">
                    <button class="btn btn-outline-gold w-50">Keranjang</button>
                    <button class="btn btn-gold w-50">Beli</button>
                </div>

            </div>
        </div>
    </div>

</div>

<div style="height:90px;"></div>

<!-- CSS -->
<style>

.filter-box {
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

/* CARD */
.product-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.product-card:hover {
    transform: translateY(-8px);
}

/* IMAGE */
.product-img {
    height: 220px;
    overflow: hidden;
}

.product-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: 0.4s;
}

.product-card:hover img {
    transform: scale(1.1);
}

/* TEXT */
.product-title {
    font-weight: 600;
}

.product-desc {
    font-size: 14px;
    color: #777;
}

.stock {
    font-size: 13px;
    color: #999;
}

.price {
    color: #c9a227;
    font-weight: bold;
}

/* QTY */
.qty-box {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 10px 0;
}

.qty-btn {
    width: 30px;
    height: 30px;
    border: none;
    background: #eee;
    border-radius: 50%;
}

.qty-input {
    width: 40px;
    text-align: center;
    border: none;
}

/* BUTTON */
.btn-gold {
    background: linear-gradient(135deg, #d4af37, #c9a227);
    color: white;
    border-radius: 20px;
}

.btn-outline-gold {
    border: 1px solid #c9a227;
    color: #c9a227;
    border-radius: 20px;
}

.btn-group-custom {
    display: flex;
    gap: 10px;
}

</style>

<!-- JS -->
<script>
function tambah(btn){
    let input = btn.parentElement.querySelector('.qty-input');
    input.value = parseInt(input.value) + 1;
}

function kurang(btn){
    let input = btn.parentElement.querySelector('.qty-input');
    if(input.value > 1){
        input.value = parseInt(input.value) - 1;
    }
}
</script>

@endsection ('user.footer')