@include('header')

<!-- HERO -->
<section id="home" class="hero-section">

    <div class="hero-overlay"></div>

    <div class="hero-content">
        <h1>
            More <br>
            than <br>
            flowers
        </h1>

        <p>
            We create floral experiences crafted with elegance,
            passion and the finest seasonal blooms.
        </p>

        <a href="#produk" class="btn btn-gold mt-4">Explore Collection</a>
    </div>

</section>

<!-- PRODUCTS -->
<section id="produk" class="collection-section">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">Our Collection</h2>
            <p class="section-subtitle">
                Handcrafted bouquets curated with elegance and detail.
            </p>
        </div>

        <div class="row g-4">

            <!-- ITEM 1 -->
            <div class="col-md-6 col-lg-3">
                <div class="collection-card">
                    <div class="collection-img">
                        <img src="{{ asset('images/produk/mawar.jpg') }}" alt="bouquet">
                        <div class="collection-overlay">
                            <a href="{{ route('login') }}" class="btn btn-light">View Details</a>
                        </div>
                    </div>
                    <div class="collection-info">
                        <h6>Rose Collection</h6>
                        <p>Elegant roses for romantic and special moments.</p>
                    </div>
                </div>
            </div>

            <!-- ITEM 2 -->
            <div class="col-md-6 col-lg-3">
                <div class="collection-card">
                    <div class="collection-img">
                        <img src="{{ asset('images/produk/money.jpg') }}" alt="bouquet">
                        <div class="collection-overlay">
                            <a href="{{ route('login') }}" class="btn btn-light">View Details</a>
                        </div>
                    </div>
                    <div class="collection-info">
                        <h6>Money Bouquet</h6>
                        <p>Luxury cash bouquets crafted for unforgettable gifts.</p>
                    </div>
                </div>
            </div>

            <!-- ITEM 3 -->
            <div class="col-md-6 col-lg-3">
                <div class="collection-card">
                    <div class="collection-img">
                        <img src="{{ asset('images/produk/fresh.jpg') }}" alt="bouquet">
                        <div class="collection-overlay">
                            <a href="{{ route('login') }}" class="btn btn-light">View Details</a>
                        </div>
                    </div>
                    <div class="collection-info">
                        <h6>Fresh Blooms</h6>
                        <p>Fresh blooms with natural beauty and soft elegance.</p>
                    </div>
                </div>
            </div>

            <!-- ITEM 4 -->
            <div class="col-md-6 col-lg-3">
                <div class="collection-card">
                    <div class="collection-img">
                        <img src="{{ asset('images/produk/mix.jpg') }}" alt="bouquet">
                        <div class="collection-overlay">
                            <a href="{{ route('login') }}" class="btn btn-light">View Details</a>
                        </div>
                    </div>
                    <div class="collection-info">
                        <h6>Mix Flower</h6>
                        <p>Beautiful mixed flowers for every joyful occasion.</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="btn-collection d-flex justify-content-center mt-5">
            <a href="{{ route('login') }}" class="btn btn-gold">More Collection</a>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section id="about" class="about-section">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="section-title">About Our Studio</h2>
            <p class="section-subtitle">
                Premium floral arrangements crafted with passion and elegance.
            </p>
        </div>

        <div class="row gy-5">

            <!-- Tentang Kami -->
            <div class="col-lg-6">
                <h4 class="about-heading">Who We Are</h4>
                <p>
                    FF Bouquet Medan is a professional floral studio specializing in
                    custom flower bouquets designed according to your personal request.
                    Every arrangement is carefully handcrafted to reflect beauty,
                    emotion, and unforgettable moments.
                </p>

                <p>
                    We believe flowers are not just gifts — they are expressions of love,
                    appreciation, celebration, and sincerity.
                </p>
            </div>

            <!-- Informasi Detail -->
            <div class="col-lg-6">
                <div class="info-box">

                    <p><strong>Services:</strong><br>
                        Custom flower bouquets (by request)</p>

                    <p><strong>Location:</strong><br>
                        📍 Jl. Pembangunan No.7, Padang Bulan, Kec. Medan Baru, Kota Medan, Sumatera Utara 20131</p>

                    <p><strong>Contact:</strong><br>
                        💌 Admin 1: 0812 6944 5811<br>
                        💌 Admin 2: 0813 2201 181</p>

                    <p><strong>Opening Hours:</strong><br>
                        🕐 09.00 – 18.00 WIB</p>

                    <p><strong>Instagram:</strong><br>
                        @ffbouquetmedan</p>

                </div>
            </div>

        </div>
    </div>
</section>

@include('footer')