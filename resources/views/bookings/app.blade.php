<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Rental Mobil') }} - Booking</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">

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

        .dropdown-menu .dropdown-divider {
            border-color: var(--border-color) !important;
        }

        /* ============================================
           FOOTER - PUTIH
           ============================================ */
        .footer {
            background: #FFFFFF;
            color: #333333;
            padding: 40px 0 20px;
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

        .footer a {
            color: #666666;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer a:hover {
            color: #DC143C;
        }

        .footer hr {
            border-color: #E0E0E0;
        }

        /* ============================================
           RESPONSIVE
           ============================================ */
        @media (max-width: 768px) {
            body {
                padding-top: 70px;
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
                    <i class="fas fa-car"></i> Rental <span>Mobil</span>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('cars.index') }}">Daftar Mobil</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}#why">Mengapa Kami</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('bookings.history') }}">Riwayat Booking</a>
                        </li>

                        @auth
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('profile.index') }}">
                                            <i class="fas fa-user"></i> Profile
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('bookings.history') }}">
                                            <i class="fas fa-history"></i> Riwayat Booking
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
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
                    <div class="col-lg-4 mb-3 mb-lg-0">
                        <h5><i class="fas fa-car"></i> Rental Mobil</h5>
                        <p>Sewa Mobil Mudah & Nyaman</p>
                    </div>
                    <div class="col-lg-4 mb-3 mb-lg-0">
                        <h6>Kontak Kami</h6>
                        <p class="mb-1">
                            <i class="fas fa-phone me-2" style="color: #DC143C;"></i> +62 21 1234 5678
                        </p>
                        <p class="mb-1">
                            <i class="fas fa-envelope me-2" style="color: #DC143C;"></i> info@rentalmobil.com
                        </p>
                    </div>
                    <div class="col-lg-4">
                        <h6>Jam Operasional</h6>
                        <p class="mb-1">Senin - Jumat: 08:00 - 20:00</p>
                        <p class="mb-1">Sabtu: 09:00 - 18:00</p>
                        <p>Minggu: Tutup</p>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-0">Copyright &copy; {{ date('Y') }}. All Rights Reserved.</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <p class="mb-0">Made with <i class="fas fa-heart" style="color: #DC143C;"></i> by Rental Mobil</p>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navbar = document.getElementById('mainNav');

            window.addEventListener('scroll', function() {
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>