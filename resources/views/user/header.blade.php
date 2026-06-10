<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maison Bloom</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="style.css">
    <style>
        /* =========================================
   GLOBAL STYLE
========================================= */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F8F3E1;
            color: #702e2e;
            scroll-behavior: smooth;
        }

        h1,
        h2,
        h3,
        h4 {
            font-family: 'Playfair Display', serif;
        }


        /* =========================================
   NAVBAR
========================================= */

        .navbar {
            padding: 25px 90px;
            background: transparent;
            transition: 0.3s ease-in-out;
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        .navbar-nav {
            gap: 45px;
        }

        .navbar-nav .nav-link {
            font-size: 17px;
            font-weight: 400;
            letter-spacing: 1.5px;
            color: #2b2b2b !important;
            transition: 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: #c6a85c !important;
        }


        /* =========================================
   HERO SECTION
========================================= */

        .hero-section {
            height: 100vh;
            background-image: url('/images/latar/flower2.png');
            /* pastikan file benar */
            background-size: cover;
            background-position: right center;
            background-repeat: no-repeat;
            position: relative;
            display: flex;
            align-items: center;
            padding-left: 10%;
            height: calc(100vh - 100px);
            margin-top: 100px;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;

        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 480px;


            margin-left: auto;
            /* dorong ke kanan */
            margin-right: 10%;
            /* kasih jarak dari kanan */
            text-align: right;
        }

        .hero-content h1 {
            font-size: 90px;
            font-weight: 400;
            line-height: 1.05;
        }

        .hero-content p {
            margin-top: 30px;
            font-size: 16px;
            line-height: 1.8;
            color: #555;
        }


        /* =========================================
   BUTTON STYLE
========================================= */

        .btn-gold {
            background-color: #c6a85c;
            color: #ffffff;
            border-radius: 40px;
            padding: 12px 35px;
            border: none;
            transition: 0.3s ease;
        }

        .btn-gold:hover {
            background-color: #b99745;
            transform: translateY(-2px);
        }


        /* =========================================
   COLLECTION SECTION
========================================= */

        .collection-section {
            padding: 120px 0;
            background-color: #ffffff;
        }

        .collection-card {
            text-align: center;
            transition: 0.4s ease;
        }

        .collection-img {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
        }

        .collection-img img {
            width: 100%;
            height: 350px;
            object-fit: cover;
            transition: 0.5s ease;
        }

        .collection-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: 0.4s ease;
        }

        .collection-card:hover .collection-overlay {
            opacity: 1;
        }

        .collection-card:hover img {
            transform: scale(1.08);
        }

        .collection-info {
            margin-top: 20px;
        }

        .collection-info h6 {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            margin-bottom: 8px;
        }

        .collection-info p {
            color: #777;
            font-size: 15px;
        }

        .collection-link {
            background-position: 50%;
            text-align: center;
            margin-top: 40px;
        }


        /* =========================================
   ABOUT SECTION
========================================= */


        .about-section {
            padding: 120px 0;
            background-color: #f9f6f3;
        }

        .section-title {
            font-size: 45px;
            font-weight: 400;
        }

        .section-subtitle {
            color: #777;
            margin-top: 15px;
        }

        .about-heading {
            font-size: 26px;
            margin-bottom: 20px;
        }

        .about-section p {
            line-height: 1.8;
            color: #555;
        }

        .info-box {
            background: #ffffff;

            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.05);
        }


        /* =========================================
   FOOTER
========================================= */

        footer {
            background-color: #8E977D;
            padding: 30px 0;
            font-size: 14px;
            text-align: center;
            color: #edeaea;
        }


        /* =========================================
   RESPONSIVE
========================================= */

        @media (max-width: 992px) {

            .navbar {
                padding: 20px 30px;
            }

            .hero-section {
                padding-left: 6%;
                background-position: center;
            }

            .hero-content h1 {
                font-size: 60px;
            }

        }

        @media (max-width: 576px) {

            .hero-content h1 {
                font-size: 45px;
            }

            .hero-content p {
                font-size: 14px;
            }

        }

        /* =====================================
   REGISTER PAGE BACKGROUND
===================================== */

        .register-page {
            background: linear-gradient(rgba(0, 0, 0, 0.45), rgba(0, 0, 0, 0.45)),
                url('image/bguser.png');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* =====================================
   GLASS CARD
===================================== */

        .glass-card {
            width: 380px;
            padding: 45px 35px;
            border-radius: 25px;

            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);

            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);

            color: white;
        }

        /* Header */

        .auth-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .auth-header h2 {
            font-weight: 600;
            margin-bottom: 8px;
        }

        .auth-header p {
            font-size: 14px;
            opacity: 0.85;
        }

        /* =====================================
   FLOATING LABEL INPUT
===================================== */

        .form-group {
            position: relative;
            margin-bottom: 25px;
        }

        .form-group input {
            width: 100%;
            padding: 12px 10px;
            background: transparent;
            border: none;
            border-bottom: 1px solid rgba(255, 255, 255, 0.6);
            color: white;
            outline: none;
        }

        .form-group label {
            position: absolute;
            top: 12px;
            left: 0;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.8);
            transition: 0.3s;
        }

        /* Floating Effect */
        .form-group input:focus+label,
        .form-group input:valid+label {
            top: -10px;
            font-size: 12px;
            color: #ffd700;
        }

        /* =====================================
   BUTTON
===================================== */

        .btn-auth {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 30px;
            background: linear-gradient(135deg, #d4af37, #f5d76e);
            color: #000;
            font-weight: 600;
            transition: 0.3s ease;
        }

        .btn-auth:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 175, 55, 0.4);
        }

        /* Footer */

        .auth-footer {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
        }

        .auth-footer a {
            color: #ffd700;
            text-decoration: none;
            font-weight: 500;
        }
    </style>

</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container-fluid">

            <!-- Logo kiri -->
            <a class="navbar-brand" href="#">Maison Bloom</a>

            <!-- Toggle (mobile) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu tengah -->
            <div class="collapse navbar-collapse justify-content-center" id="navMenu">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/user/home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/user/product') }}">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/user/riwayat') }}">Aktivitas</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/user/keranjang') }}">Keranjang</a>
                    </li>
                </ul>
            </div>

            <!-- PROFILE -->
            <ul class="navbar-nav">

                @auth

                    <!-- JIKA SUDAH LOGIN -->
                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">

                            👤 {{ Auth::user()->name }}

                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">

                            <li>

                                <a class="dropdown-item" href="{{ url('/user/profil') }}">

                                    Profil

                                </a>

                            </li>

                            <li>

                                <form action="{{ route('logout') }}" method="POST">

                                    @csrf

                                    <button type="submit" class="dropdown-item text-danger">

                                        Logout

                                    </button>

                                </form>

                            </li>

                        </ul>

                    </li>

                @else

                    <!-- JIKA BELUM LOGIN -->
                    <li class="nav-item d-flex gap-2">

                        <a href="{{ route('login') }}" class="btn btn-outline-dark btn-sm rounded-pill px-3">

                            Login

                        </a>

                        <a href="{{ route('register') }}" class="btn btn-dark btn-sm rounded-pill px-3">

                            Register

                        </a>

                    </li>

                @endauth

            </ul>

        </div>
    </nav>

    <!-- CONTENT -->
    <div class="main-container p-0" style="margin-top:80px;">
        @yield('content')
    </div>

    @include('user.footer')
    <!-- SCRIPT -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>