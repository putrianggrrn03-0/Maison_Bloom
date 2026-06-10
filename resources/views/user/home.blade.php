@extends('user.header')
@section('content')
@if(session('success'))

    <script>
        alert("{{ session('success') }}");
    </script>

@endif

<!-- HERO TEXT -->
<section class="text-center mt-5">
    <div class="container">
        <h1 class="fw-semibold" style="font-size:42px;">
            Floral Arrangements with Timeless Elegance
        </h1>

        <p class="text-muted mt-3" style="max-width:520px; margin:auto; line-height:1.7;">
            Setiap rangkaian disusun dengan ketelitian dan rasa, 
            menghadirkan keindahan yang sederhana namun berkesan untuk setiap momen.
        </p>
    </div>
</section>

<!-- CAROUSEL FULL WIDTH -->
<section class="mt-5">
    <div class="container-fluid px-4">

        <div class="carousel-wrapper mx-auto">
            <div id="carouselExample" class="carousel slide">

                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="{{ asset('images/baner/corousel1.jpeg') }}" class="d-block w-100">
                    </div>
                    <div class="carousel-item">
                        <img src="{{ asset('images/baner/corousel2.jpeg') }}" class="d-block w-100">
                    </div>
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>

                <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>

            </div>
        </div>

    </div>
</section>

<!-- SPACING (biar gak nempel) -->
<div style="height:90px;"></div>

<!-- PRODUCT -->
<section id="produk" class="collection-section">
    <div class="container">

        <!-- TITLE -->
        <div class="text-center mb-5">
            <h2 class="fw-semibold">Our Collection</h2>
            <p class="text-muted" style="max-width:480px; margin:auto;">
                Pilihan rangkaian bunga yang dirancang untuk menghadirkan kesan yang tepat, 
                tanpa berlebihan.
            </p>
        </div>

        <div class="row g-4">

            <!-- CARD -->
            <div class="col-md-3">
                <div class="card shadow-sm h-100 border-0">
                    <img src="{{ asset('images/produk/mawar.jpg') }}">

                    <div class="card-body text-center">
                        <h6 class="fw-semibold">Bouquet Mawar</h6>
                        <p class="text-muted small">
                            Representasi klasik dari perasaan yang tulus.
                        </p>
                        <a href="{{ route('user.product') }}" class="btn btn-dark w-100 btn-sm">Detail</a>
                    </div>
                </div>
            </div>

            <!-- CARD -->
            <div class="col-md-3">
                <div class="card shadow-sm h-100 border-0">
                    <img src="{{ asset('images/produk/money.jpg') }}">

                    <div class="card-body text-center">
                        <h6 class="fw-semibold">Bouquet Money</h6>
                        <p class="text-muted small">
                            Hadiah unik dan mewah yang memadukan bunga cantik dengan nilai istimewa dalam satu buket.
                        </p>
                        <a href="{{ route('user.product') }}" class="btn btn-dark w-100 btn-sm">Detail</a>
                    </div>
                </div>
            </div>

            <!-- CARD -->
            <div class="col-md-3">
                <div class="card shadow-sm h-100 border-0">
                    <img src="{{ asset('images/produk/fresh.jpg') }}">

                    <div class="card-body text-center">
                        <h6 class="fw-semibold">Bouquet Fresh</h6>
                        <p class="text-muted small">
                            Rangkaian bunga segar dengan nuansa natural yang menghadirkan kesan manis dan menenangkan.
                        </p>
                        <a href="{{ route('user.product') }}" class="btn btn-dark w-100 btn-sm">Detail</a>
                    </div>
                </div>
            </div>

            <!-- CARD -->
            <div class="col-md-3">
                <div class="card shadow-sm h-100 border-0">
                    <img src="{{ asset('images/produk/mix.jpg') }}">

                    <div class="card-body text-center">
                        <h6 class="fw-semibold">Bouquet Mix</h6>
                        <p class="text-muted small">
                            Kombinasi berbagai bunga pilihan dengan warna harmonis untuk setiap momen spesial.
                        </p>
                        <a href="{{ route('user.product') }}" class="btn btn-dark w-100 btn-sm">Detail</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<style>

/* ===== CAROUSEL FULL LEBAR ===== */
.carousel-wrapper {
    max-width: 1400px;   /* diperlebar */
    width: 100%;
}

.carousel-inner img {
    height: 520px;
    object-fit: cover;
}

.carousel-inner {
    border-radius: 18px;
    overflow: hidden;
}

/* ===== CARD ===== */
.card {
    background-color: #a2ae6a;
    border-radius: 14px;
    overflow: hidden;
    transition: 0.3s;
}

.card img {
    height: 200px;
    object-fit: cover;
}

.card:hover {
    transform: translateY(-6px);
}

/* spacing halus antar section */
section {
    margin-bottom: 20px;
}

.collection-section {
    padding: 120px 0;
    background-color: #ffffff;
}

</style>

@endsection('user.footer')