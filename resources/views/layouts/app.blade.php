<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Rental Mobil') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ============================================
           ROOT VARIABLES - PUTIH + MERAH
           ============================================ */
        :root {
            --primary-color: #DC143C;
            --primary-dark: #8B0000;
            --primary-gradient: linear-gradient(135deg, #8B0000, #DC143C);
            --bg-white: #FFFFFF;
            --bg-light: #F8F9FA;
            --text-dark: #333333;
            --text-light: #666666;
            --text-muted: #888888;
            --border-color: #E0E0E0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Figtree', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-dark);
            background: var(--bg-white);
            padding-top: 80px;
        }

        /* ============================================
           NAVBAR - PUTIH
           ============================================ */
        .navbar-custom {
            background: var(--bg-white) !important;
            padding: 15px 0 !important;
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            z-index: 1000 !important;
            transition: all 0.3s ease !important;
            border-bottom: 3px solid var(--primary-color) !important;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08) !important;
        }

        .navbar-custom.scrolled {
            background: var(--bg-white) !important;
            padding: 10px 0 !important;
            box-shadow: 0 4px 25px rgba(0, 0, 0, 0.12) !important;
            border-bottom: 3px solid var(--primary-color) !important;
        }

        .navbar-custom .navbar-brand {
            color: var(--text-dark) !important;
            font-weight: 700 !important;
            font-size: 1.6rem !important;
            transition: all 0.3s ease !important;
        }

        .navbar-custom .navbar-brand i {
            color: var(--primary-color) !important;
            margin-right: 10px !important;
        }

        .navbar-custom .navbar-brand span {
            color: var(--primary-color) !important;
        }

        .navbar-custom .nav-link {
            color: var(--text-dark) !important;
            font-weight: 500 !important;
            transition: all 0.3s ease !important;
            margin: 0 15px !important;
            font-size: 1rem !important;
            position: relative !important;
        }

        .navbar-custom .nav-link::after {
            content: '' !important;
            position: absolute !important;
            bottom: -5px !important;
            left: 0 !important;
            width: 0 !important;
            height: 2px !important;
            background: var(--primary-color) !important;
            transition: width 0.3s ease !important;
        }

        .navbar-custom .nav-link:hover::after,
        .navbar-custom .nav-link.active::after {
            width: 100% !important;
        }

        .navbar-custom .nav-link:hover {
            color: var(--primary-color) !important;
        }

        .navbar-custom .nav-link.active {
            color: var(--primary-color) !important;
        }

        .btn-nav {
            background: var(--primary-gradient) !important;
            color: white !important;
            border: none !important;
            padding: 8px 25px !important;
            border-radius: 50px !important;
            font-weight: 600 !important;
            transition: all 0.3s ease !important;
        }

        .btn-nav:hover {
            background: var(--primary-dark) !important;
            transform: scale(1.05) !important;
            color: white !important;
        }

        /* Dropdown Menu */
        .dropdown-menu {
            background: var(--bg-white) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 12px !important;
            padding: 10px !important;
            margin-top: 10px !important;
            min-width: 200px !important;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1) !important;
        }

        .dropdown-menu .dropdown-item {
            color: var(--text-dark) !important;
            border-radius: 8px !important;
            padding: 10px 20px !important;
            transition: all 0.3s ease !important;
            font-weight: 500 !important;
        }

        .dropdown-menu .dropdown-item:hover {
            background: var(--primary-gradient) !important;
            color: white !important;
        }

        .dropdown-menu .dropdown-item i {
            width: 20px !important;
            margin-right: 10px !important;
            color: var(--primary-color) !important;
        }

        .dropdown-menu .dropdown-item:hover i {
            color: white !important;
        }

        .dropdown-menu .dropdown-divider {
            border-color: var(--border-color) !important;
        }

        /* ============================================
           HERO SECTION
           ============================================ */
        .hero-section {
            min-height: 100vh;
            background: var(--bg-light);
            color: var(--text-dark);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            padding-top: 80px;
            margin-top: -80px;
        }

        .hero-section .subtitle {
            font-size: 1.2rem;
            font-weight: 300;
            color: var(--primary-color);
            letter-spacing: 5px;
            text-transform: uppercase;
        }

        .hero-section h1 {
            font-size: 5.5rem;
            font-weight: 800;
            margin-bottom: 10px;
            line-height: 1.1;
            color: var(--text-dark);
        }

        .hero-section h1 span {
            color: var(--primary-color);
            position: relative;
        }

        .hero-section h1 span::after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 0;
            width: 100%;
            height: 8px;
            background: var(--primary-color);
            opacity: 0.2;
            border-radius: 4px;
        }

        .hero-section p {
            font-size: 1.3rem;
            color: var(--text-light);
            max-width: 550px;
            margin-bottom: 40px;
            line-height: 1.8;
        }

        .btn-hero {
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 18px 50px;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.2rem;
            transition: all 0.3s ease;
            box-shadow: 0 8px 30px rgba(220, 20, 60, 0.3);
            text-decoration: none;
            display: inline-block;
        }

        .btn-hero:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 15px 40px rgba(220, 20, 60, 0.4);
            color: white;
            background: var(--primary-dark);
        }

        .hero-car-image .main-car {
            font-size: 18rem;
            color: var(--primary-color);
            filter: drop-shadow(0 20px 60px rgba(220, 20, 60, 0.15));
            animation: floatCarMain 6s ease-in-out infinite;
        }
        .navbar-logo {
            max-width: auto;
            height: 50px;
            object-fit: contain;
            margin-right: 10px;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
        }
        

        /* ============================================
           SECTION TITLE
           ============================================ */
        .section-title {
            color: var(--text-dark);
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .section-title span {
            color: var(--primary-color);
        }

        .section-subtitle {
            color: var(--text-muted);
            font-size: 1.1rem;
            margin-bottom: 50px;
        }

        /* ============================================
           WHY CHOOSE US
           ============================================ */
        .why-section {
            background: var(--bg-light);
            padding: 100px 0;
        }

        .why-card {
            background: var(--bg-white);
            padding: 40px 30px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.4s ease;
            height: 100%;
            border: 1px solid var(--border-color);
        }

        .why-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 50px rgba(220, 20, 60, 0.1);
            border-color: var(--primary-color);
        }

        .why-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--primary-gradient);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.2rem;
            margin: 0 auto 25px;
            transition: all 0.3s ease;
        }

        .why-card:hover .why-icon {
            transform: rotateY(180deg);
        }

        .why-card h5 {
            font-weight: 700;
            margin-bottom: 15px;
            font-size: 1.3rem;
            color: var(--text-dark);
        }

        .why-card p {
            color: var(--text-light);
            margin-bottom: 0;
            line-height: 1.7;
        }

        /* ============================================
           CAR CARDS
           ============================================ */
        .car-section {
            padding: 100px 0;
            background: var(--bg-white);
        }

        .car-card {
            background: var(--bg-white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.06);
            transition: all 0.4s ease;
            height: 100%;
            border: 1px solid var(--border-color);
        }

        .car-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 50px rgba(220, 20, 60, 0.1);
            border-color: var(--primary-color);
        }

        .car-card .car-image {
            height: 200px;
            background: var(--bg-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4.5rem;
            color: var(--primary-color);
            position: relative;
        }

        .car-card .car-image .badge-status {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #28a745;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .car-card .card-body {
            padding: 20px 25px;
        }

        .car-card .car-name {
            color: var(--text-dark);
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .car-card .car-detail {
            color: var(--text-light);
            margin-bottom: 6px;
            font-size: 0.9rem;
        }

        .car-card .car-detail i {
            color: var(--primary-color);
            width: 22px;
        }

        .car-card .price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary-color);
            margin: 12px 0;
        }

        .car-card .price small {
            font-weight: 400;
            color: var(--text-muted);
            font-size: 0.85rem;
        }

        .btn-detail {
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 8px 25px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-detail:hover {
            background: var(--primary-dark);
            color: white;
            transform: scale(1.05);
        }

        .btn-book {
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 8px 25px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-book:hover {
            background: var(--primary-dark);
            color: white;
            transform: scale(1.05);
        }

        /* ============================================
           CAR POPULER - CARD KECIL
           ============================================ */
        .car-populer-section {
            padding: 60px 0;
            background: var(--bg-white);
        }

        .car-card-small {
            background: var(--bg-white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid var(--border-color);
        }

        .car-card-small:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 35px rgba(220, 20, 60, 0.08);
            border-color: var(--primary-color);
        }

        .car-card-small .car-image {
            height: 140px;
            background: var(--bg-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.2rem;
            color: var(--primary-color);
            position: relative;
        }

        .car-card-small .car-image .badge-status {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #28a745;
            color: white;
            padding: 3px 12px;
            border-radius: 12px;
            font-size: 0.6rem;
            font-weight: 600;
        }

        .car-card-small .card-body {
            padding: 14px 16px;
        }

        .car-card-small .car-name {
            color: var(--text-dark);
            font-size: 1.05rem;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .car-card-small .car-detail {
            color: var(--text-muted);
            font-size: 0.78rem;
            margin-bottom: 3px;
        }

        .car-card-small .car-detail i {
            color: var(--primary-color);
            width: 18px;
            font-size: 0.75rem;
        }

        .car-card-small .price {
            font-size: 1rem;
            font-weight: 700;
            color: var(--primary-color);
            margin: 8px 0;
        }

        .car-card-small .price small {
            font-weight: 400;
            color: var(--text-muted);
            font-size: 0.7rem;
        }

        .btn-detail-small {
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 5px 16px;
            border-radius: 15px;
            font-weight: 600;
            font-size: 0.7rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-detail-small:hover {
            background: var(--primary-dark);
            color: white;
            transform: scale(1.05);
        }

        .btn-book-small {
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 5px 16px;
            border-radius: 15px;
            font-weight: 600;
            font-size: 0.7rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-book-small:hover {
            background: var(--primary-dark);
            color: white;
            transform: scale(1.05);
        }

        .btn-lihat-semua {
            background: var(--primary-gradient);
            color: white;
            border: none;
            padding: 10px 30px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(220, 20, 60, 0.2);
        }

        .btn-lihat-semua:hover {
            background: var(--primary-dark);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(220, 20, 60, 0.3);
        }

        /* ============================================
           RENTAL INFORMATION CARD
           ============================================ */
        .info-card {
            background: var(--bg-white);
            border-radius: 20px;
            padding: 50px 45px;
            border: 1px solid var(--border-color);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }

        .info-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--primary-gradient);
        }

        .info-card .info-icon {
            text-align: center;
            margin-bottom: 25px;
        }

        .info-card .info-icon i {
            font-size: 4.5rem;
            color: var(--primary-color);
            opacity: 0.8;
        }

        .info-card h2 {
            color: var(--text-dark);
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 10px;
            text-align: center;
        }

        .info-card h2 span {
            color: var(--primary-color);
        }

        .info-card .company-name {
            color: var(--primary-color);
            font-weight: 600;
            font-size: 1.2rem;
            margin-bottom: 20px;
            text-align: center;
            display: block;
        }

        .info-card .description {
            color: var(--text-light);
            font-size: 1.05rem;
            line-height: 2;
            text-align: justify;
            margin-bottom: 30px;
        }

        .info-card .description strong {
            color: var(--primary-color);
        }

        /* ============================================
           FOOTER - PUTIH
           ============================================ */
        .footer {
            background: #FFFFFF;
            color: #333333;
            padding: 60px 0 30px;
            border-top: 3px solid #DC143C;
            box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.05);
        }

        .footer h5 {
            color: #333333;
            font-weight: 700;
        }

        .footer h5 i {
            color: #DC143C;
        }

        .footer h6 {
            color: #333333;
            font-weight: 600;
        }

        .footer p {
            color: #666666;
        }

        .footer .text-white-50 {
            color: #666666 !important;
        }

        .footer a {
            color: #666666;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer a:hover {
            color: #DC143C;
        }

        .footer .social-icons a {
            display: inline-block;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #F8F9FA;
            text-align: center;
            line-height: 45px;
            margin: 0 5px;
            transition: all 0.3s ease;
            color: #333333;
            border: 1px solid #E0E0E0;
        }

        .footer .social-icons a:hover {
            background: var(--primary-gradient);
            transform: translateY(-5px);
            border-color: #DC143C;
            color: #FFFFFF;
        }

        .footer hr {
            border-color: #E0E0E0;
        }

        .footer .border-light {
            border-color: #E0E0E0 !important;
        }

        .footer .text-danger {
            color: #DC143C !important;
        }

        /* ============================================
           BACK TO TOP BUTTON
           ============================================ */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--primary-gradient);
            color: white;
            border: none;
            font-size: 1.2rem;
            box-shadow: 0 4px 20px rgba(220, 20, 60, 0.3);
            transition: all 0.3s ease;
            opacity: 0;
            visibility: hidden;
            z-index: 999;
            cursor: pointer;
        }

        .back-to-top.show {
            opacity: 1;
            visibility: visible;
        }

        .back-to-top:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(220, 20, 60, 0.4);
            color: white;
        }

        /* ============================================
           RESPONSIVE
           ============================================ */
        @media (max-width: 992px) {
            .hero-section h1 {
                font-size: 3.5rem;
            }

            .hero-car-image .main-car {
                font-size: 12rem;
            }
        }

        @media (max-width: 768px) {
            body {
                padding-top: 70px;
            }

            .hero-section {
                text-align: center;
                padding-top: 100px;
            }

            .hero-section h1 {
                font-size: 2.8rem;
            }

            .hero-section p {
                margin: 0 auto;
            }

            .hero-car-image .main-car {
                font-size: 8rem;
                margin-top: 30px;
            }

            .section-title {
                font-size: 2rem;
            }

            .navbar-custom .nav-link {
                margin: 5px 0;
            }

            .navbar-custom .navbar-brand {
                font-size: 1.4rem;
            }

            .dropdown-menu {
                background: rgba(255, 255, 255, 0.95) !important;
            }
        }

        @media (max-width: 576px) {
            .hero-section h1 {
                font-size: 2.2rem;
            }

            .hero-car-image .main-car {
                font-size: 6rem;
            }

            .btn-hero {
                padding: 14px 30px;
                font-size: 1rem;
            }
        }
    </style>

    @stack('styles')
</head>

<body>
    <div class="min-vh-100 d-flex flex-column">
        <!-- ============================================
             NAVBAR
             ============================================ -->
        <nav class="navbar navbar-expand-lg navbar-custom" id="mainNav">
            <div class="container">
                <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo-nav.png') }}" alt="logo" class="navbar-logo"> CV.MADJOE<span>58</span> TRANS</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        <li class="nav-item"> <a class="nav-link" href="{{ route('home') }}">Beranda</a></li>

                        <li class="nav-item"> <a class="nav-link" href="{{ route('home') }}#information">Tentang</a></li>

                        <li class="nav-item"> <a class="nav-link" href="{{ route('home') }}#why">Mengapa Kami</a></li>

                        <li class="nav-item"> <a class="nav-link" href="{{ route('home') }}#popular">Daftar Mobil</a></li>

                        @auth
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('profile.index') }}">
                                            <i class="fas fa-user"></i> Profile
                                        </a>
                                    </li>
                                    <li>
                                        @if(Auth::user()->role == 'admin')
                                            <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                                <i class="fas fa-tachometer-alt"></i> Dashboard Admin
                                            </a>
                                        @else
                                            <a class="dropdown-item" href="{{ route('dashboard') }}">
                                                <i class="fas fa-home"></i> Dashboard User
                                            </a>
                                        @endif
                                    </li>
                                    @if(Auth::user()->role == 'user')
                                    <li>
                                        <a class="dropdown-item" href="{{ route('bookings.history') }}">
                                            <i class="fas fa-history"></i> History Booking
                                        </a>
                                    </li>
                                     @endif
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="fas fa-sign-out-alt"></i> Logout
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('login') }}">Login</a>
                            </li>
                            <li class="nav-item">
                                <a class="btn btn-nav" href="{{ route('register') }}">Daftar</a>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>

        <!-- ============================================
             PAGE CONTENT
             ============================================ -->
        <main class="flex-grow-1">
            @yield('content')
        </main>

        <!-- ============================================
             FOOTER
             ============================================ -->
        <footer class="footer" id="contact">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 mb-4 mb-lg-0">
                        <h5><i class="fas fa-car"></i> CV.MADJOE58TRANS</h5>
                        <p>Sewa Mobil Mudah & Nyaman</p>
                        <div class="social-icons">
                            <a href="#"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.instagram.com/madjoe58transwisata?igsh=MW1zbWhkOTh3emtrdw=="><i class="fab fa-instagram"></i></a>
                            <a href="#"><i class="fab fa-twitter"></i></a>
                            <a href="#"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-4 mb-4 mb-lg-0">
                        <h6>Kontak Kami</h6>
                        <p class="mb-1">
                            <i class="fas fa-phone me-2" style="color: #DC143C;"></i> +62 822-253-483-43
                        </p>
                        <p class="mb-1">
                            <i class="fas fa-envelope me-2" style="color: #DC143C;"></i> -
                        </p>
                        <p class="mb-1">
                            <i class="fas fa-map-marker-alt me-2" style="color: #DC143C;"></i> Perumahan Loh Agung No 7 Dagen, Jaten, Jawa Tengah, Indonesia 57731
                        </p>
                    </div>
                    <div class="col-lg-4">
                        <h6>Jam Operasional</h6>
                        <p class="mb-1">Kami Terbuka 24 jam untuk pelanggan setia kami</p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-0">Copyright &copy; {{ date('Y') }}. All Rights Reserved.</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="mb-0">Made with <i class="fas fa-heart" style="color: #DC143C;"></i> CV.MAJOE58TRANS</p>
                    </div>
                </div>
            </div>
        </footer>

        <!-- ============================================
             BACK TO TOP BUTTON
             ============================================ -->
        <button class="back-to-top" id="backToTop">
            <i class="fas fa-chevron-up"></i>
        </button>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    document.addEventListener('DOMContentLoaded', function() {

        const navbar = document.getElementById('mainNav');
        const backToTop = document.getElementById('backToTop');

        // Navbar scroll effect + back to top
        window.addEventListener('scroll', function() {

            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }

            if (window.scrollY > 500) {
                backToTop.classList.add('show');
            } else {
                backToTop.classList.remove('show');
            }

            // Active navbar section
            let current = '';

            document.querySelectorAll('section[id]').forEach(section => {
                const sectionTop = section.offsetTop - 120;
                const sectionHeight = section.offsetHeight;

                if (
                    window.scrollY >= sectionTop &&
                    window.scrollY < sectionTop + sectionHeight
                ) {
                    current = section.getAttribute('id');
                }
            });

            document.querySelectorAll('.navbar-nav .nav-link').forEach(link => {
                link.classList.remove('active');

                const href = link.getAttribute('href');

                if (href === '#' + current) {
                    link.classList.add('active');
                }
            });
        });

        // Back to top button
        backToTop.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

    });
    </script>

    @stack('scripts')
</body>

</html>
