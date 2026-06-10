@extends('user.header')

@section('content')

    <!-- FILTER -->
<form action="{{ route('user.product') }}"
      method="GET">

    <div class="filter-box mb-4">

        <div class="row g-2">

            <!-- SEARCH -->
            <div class="col-md-4">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari bouquet..."
                       value="{{ request('search') }}">

            </div>

            <!-- KATEGORI -->
            <div class="col-md-3">

                <select name="kategori"
                        class="form-select">

                    <option value="">
                        Semua Kategori
                    </option>

                    <option value="Mawar"
                        {{ request('kategori') == 'Mawar' ? 'selected' : '' }}>
                        Mawar
                    </option>

                    <option value="money"
                        {{ request('kategori') == 'money' ? 'selected' : '' }}>
                        Money
                    </option>

                    <option value="fresh"
                        {{ request('kategori') == 'fresh' ? 'selected' : '' }}>
                        Fresh
                    </option>

                    <option value="Mix"
                        {{ request('kategori') == 'Mix' ? 'selected' : '' }}>
                        Mix
                    </option>

                </select>

            </div>

            <!-- SORT -->
            <div class="col-md-3">

                <select name="sort"
                        class="form-select">

                    <option value="">
                        Urutkan
                    </option>

                    <option value="lowest"
                        {{ request('sort') == 'lowest' ? 'selected' : '' }}>
                        Harga Terendah
                    </option>

                    <option value="highest"
                        {{ request('sort') == 'highest' ? 'selected' : '' }}>
                        Harga Tertinggi
                    </option>

                </select>

            </div>

            <!-- BUTTON -->
            <div class="col-md-2">

                <button type="submit"
                        class="btn btn-custom w-100">

                    Filter

                </button>

            </div>

        </div>

    </div>

</form>

    <!-- PRODUCT LIST -->
    <div class="row g-4 ms-5 mx-5">

        <!-- CARD  -->

        @foreach ($products as $product)

            <div class="col-md-4">
                <div class="product-card">

                    <div class="product-img">

                        @if($product->gambar)
                            <img src="{{ asset('storage/' . $product->gambar) }}">
                        @else
                            <img src="{{ asset('images/latar/flower2.png') }}">
                        @endif

                    </div>

                    <div class="p-3">

                        <h6 class="product-title">
                            {{ $product->nama_produk }}
                        </h6>

                        <p class="product-desc">
                            {{ $product->deskripsi }}
                        </p>

                        <div class="stock">
                            Stok: {{ $product->stok }}
                        </div>

                        <div class="price mb-2">
                            Rp {{ number_format($product->harga, 0, ',', '.') }}
                        </div>

                        <!-- QTY -->
                        <div class="qty-box">
                            <button onclick="kurang(this)" class="qty-btn">-</button>

                            <input type="text" value="1" class="qty-input">

                            <button onclick="tambah(this)" class="qty-btn">+</button>
                        </div>

                        <!-- BUTTON -->
                        <div class="btn-group-custom">

                            <form action="{{ route('user.keranjang.tambah', $product->id) }}" method="POST" class="w-50">

                                @csrf

                                <button type="submit" class="btn btn-outline-gold w-100" {{ $product->stok == 0 ? 'disabled' : '' }}>

                                    {{ $product->stok == 0 ? 'Stok Habis' : 'Keranjang' }}

                                </button>

                            </form>

                            <form action="{{ route('user.beli', $product->id) }}" method="POST" class="w-50">

                                @csrf

                                <input type="hidden"
                                  name="jumlah"
                                  class="jumlah-input"
                                 value="1">

                                <button type="submit" class="btn btn-gold w-100" {{ $product->stok == 0 ? 'disabled' : '' }}>

                                    {{ $product->stok == 0 ? 'Stok Habis' : 'Beli' }}

                                </button>

                            </form>

                        </div>

                    </div>
                </div>
            </div>

        @endforeach


    </div>

    <div style="height:90px;"></div>

    <!-- CSS -->
    <style>
        /* FILTER BOX */
.filter-box {

    max-width: 1100px;
    margin: 0 auto;

    background: linear-gradient(
        135deg,
        #f7ecd0,
        #f3dfab,
        #ecd08f
    );

    padding: 22px;

    border-radius: 28px;

    box-shadow:
        0 15px 35px rgba(201, 162, 39, 0.18),
        inset 0 1px 2px rgba(255,255,255,0.4);

    position: relative;
    overflow: hidden;
}

/* BUBBLE EFFECT */
.filter-box::before {

    content: "";

    position: absolute;

    width: 180px;
    height: 180px;

    background: rgba(255,255,255,0.16);

    border-radius: 50%;

    top: -70px;
    right: -50px;
}

.filter-box::after {

    content: "";

    position: absolute;

    width: 120px;
    height: 120px;

    background: rgba(255,255,255,0.10);

    border-radius: 50%;

    bottom: -40px;
    left: -30px;
}

/* INPUT & SELECT */
.filter-box .form-control,
.filter-box .form-select {

    position: relative;
    z-index: 2;

    height: 48px;

    border: none;

    border-radius: 16px;

    background: rgba(255,255,255,0.35);

    backdrop-filter: blur(10px);

    color: #5b4b25;

    font-size: 14px;

    padding: 0 16px;

    box-shadow:
        inset 0 1px 2px rgba(255,255,255,0.4),
        0 5px 12px rgba(0,0,0,0.05);

    transition: all 0.3s ease;
}

/* PLACEHOLDER */
.filter-box .form-control::placeholder {
    color: #8a7341;
}

/* FOCUS */
.filter-box .form-control:focus,
.filter-box .form-select:focus {

    background: rgba(255,255,255,0.55);

    box-shadow:
        0 0 0 4px rgba(255,255,255,0.22),
        0 8px 18px rgba(201,162,39,0.16);

    transform: translateY(-2px);

    color: #4d3f1f;
}

/* BUTTON */
.filter-box .btn-custom {

    position: relative;
    z-index: 2;

    height: 48px;

    border: none;

    border-radius: 16px;

    background: linear-gradient(
        135deg,
        #c9a227,
        #b8921f,
        #a67c00
    );

    color: white;

    font-weight: 600;

    letter-spacing: 0.3px;

    box-shadow:
        0 8px 18px rgba(166,124,0,0.22);

    transition: all 0.3s ease;
}

/* BUTTON HOVER */
.filter-box .btn-custom:hover {

    transform: translateY(-2px);

    box-shadow:
        0 12px 24px rgba(166,124,0,0.30);

    background: linear-gradient(
        135deg,
        #d4af37,
        #c9a227,
        #b8921f
    );
}

/* RESPONSIVE */
@media(max-width:768px)
{
    .filter-box {
        padding: 18px;
        border-radius: 22px;
    }

    .filter-box .btn-custom {
        margin-top: 6px;
    }
}

        /* CARD */
        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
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
        function tambah(btn)
{
    let container =
        btn.closest('.product-card');

    let qtyInput =
        container.querySelector('.qty-input');

    let jumlahInput =
        container.querySelector('.jumlah-input');

    qtyInput.value =
        parseInt(qtyInput.value) + 1;

    jumlahInput.value =
        qtyInput.value;
}

function kurang(btn)
{
    let container =
        btn.closest('.product-card');

    let qtyInput =
        container.querySelector('.qty-input');

    let jumlahInput =
        container.querySelector('.jumlah-input');

    if(qtyInput.value > 1)
    {
        qtyInput.value =
            parseInt(qtyInput.value) - 1;

        jumlahInput.value =
            qtyInput.value;
    }
}

    </script>

@endsection ('user.footer')