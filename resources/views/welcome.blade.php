@extends('layouts.app')

@section('title', 'Rental Mobil - Sewa Mobil Mudah & Nyaman')

@section('content')
    <style>
        /* ============================================
                       HERO SECTION - PUTIH
                       ============================================ */
        .hero-section {
            min-height: 100vh;
            background: #F8F9FA;
            color: #333333;
            position: relati
            overflow: hidden;
            display: flex;
            align-items: center;
            padding-top: 80px;
            margin-top: -80px;
        }

        .hero-section .subtitle {
            font-size: 1.2rem;
            font-weight: 300;
            color: #DC143C;
            letter-spacing: 5px;
            text-transform: uppercase;
        }

        .hero-section h1 {
            font-size: 5.5rem;
            font-weight: 800;
            margin-bottom: 10px;
            line-height: 1.1;
            color: #333333;
        }

        .hero-section h1 span {
            color: #DC143C;
            position: relative;
        }

        .hero-section h1 span::after {
            content: '';
            position: absolute;
            bottom: 5px;
            left: 0;
            width: 100%;
            height: 8px;
            background: #DC143C;
            opacity: 0.2;
            border-radius: 4px;
        }

        .hero-section p {
            font-size: 1.3rem;
            color: #666666;
            max-width: 550px;
            margin-bottom: 40px;
            line-height: 1.8;
        }

        .btn-hero {
            background: linear-gradient(135deg, #8B0000, #DC143C);
            color: #FFFFFF;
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
            color: #FFFFFF;
            background: #6b0000;
        }

        .hero-logo{
            max-width: 800px;
            width: 100%;
            height: auto;
            animation: floatCarMain 6s ease-in-out infinite;
        }

        @keyframes floatCarMain {

            0%,
            100% {
                transform: translateY(0px) rotate(-2deg);
            }

            50% {
                transform: translateY(-20px) rotate(2deg);
            }
        }

        @keyframes shadowPulse {

            0%,
            100% {
                transform: scale(1);
                opacity: 0.5;
            }

            50% {
                transform: scale(0.8);
                opacity: 0.3;
            }
        }

        /* ============================================
                       SECTION TITLE
                       ============================================ */
        .section-title {
            color: #333333;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .section-title span {
            color: #DC143C;
        }

        .section-subtitle {
            color: #888888;
            font-size: 0.9rem;
            margin-bottom: 25px;
        }

        /* ============================================
                       WHY CHOOSE US
                       ============================================ */
        .why-section {
            background: #F8F9FA;
            padding: 100px 0;
        }

        .why-card {
            background: #FFFFFF;
            padding: 40px 30px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 5px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.4s ease;
            height: 100%;
            border: 1px solid #E0E0E0;
        }

        .why-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 50px rgba(220, 20, 60, 0.1);
            border-color: #DC143C;
        }

        .why-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #8B0000, #DC143C);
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
            color: #333333;
        }

        .why-card p {
            color: #666666;
            margin-bottom: 0;
            line-height: 1.7;
        }

        /* ============================================
                       MOBIL POPULER - CARD KECIL
                       ============================================ */
        .car-populer-section {
            padding: 60px 0;
            background: #FFFFFF;
        }

        .car-card-small {
            background: #FFFFFF;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid #E0E0E0;
        }

        .car-card-small:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 35px rgba(220, 20, 60, 0.08);
            border-color: #DC143C;
        }

        .car-card-small .car-image {
            height: 220px;
            background: #F8F9FA;
            position: relative;
            overflow: hidden;
        }

        .car-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .car-card-small .car-image .badge-status {
            position: absolute;
            top: 10px;
            right: 10px;
            background: #28a745;
            color: #FFFFFF;
            padding: 3px 12px;
            border-radius: 12px;
            font-size: 0.6rem;
            font-weight: 600;
        }

        .car-card-small .card-body {
            padding: 14px 16px;
        }

        .car-card-small .car-name {
            color: #333333;
            font-size: 1.05rem;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .car-card-small .car-detail {
            color: #888888;
            font-size: 0.78rem;
            margin-bottom: 3px;
        }

        .car-card-small .car-detail i {
            color: #DC143C;
            width: 18px;
            font-size: 0.75rem;
        }

        .car-card-small .price {
            font-size: 1rem;
            font-weight: 700;
            color: #DC143C;
            margin: 8px 0;
        }

        .car-card-small .price small {
            font-weight: 400;
            color: #888888;
            font-size: 0.7rem;
        }

        .btn-detail-small {
            background: linear-gradient(135deg, #8B0000, #DC143C);
            color: #FFFFFF;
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
            background: #6b0000;
            color: #FFFFFF;
            transform: scale(1.05);
        }

        .btn-book-small {
            background: linear-gradient(135deg, #8B0000, #DC143C);
            color: #FFFFFF;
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
            background: #6b0000;
            color: #FFFFFF;
            transform: scale(1.05);
        }

        .btn-lihat-semua {
            background: linear-gradient(135deg, #8B0000, #DC143C);
            color: #FFFFFF;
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
            background: #6b0000;
            color: #FFFFFF;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(220, 20, 60, 0.3);
        }

        /* ============================================
                       RENTAL INFORMATION SECTION
                       ============================================ */
        .info-card {
            background: #FFFFFF;
            border-radius: 20px;
            padding: 50px 45px;
            border: 1px solid #E0E0E0;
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
            background: linear-gradient(90deg, #8B0000, #DC143C);
        }

        .hero-logo-about{
            max-width: 100px;
            width: 100%;
            height: auto;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        .info-card .info-icon i {
            font-size: 4.5rem;
            color: #DC143C;
            opacity: 0.8;
        }

        .info-card h2 {
            color: #333333;
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 10px;
            text-align: center;
        }

        .info-card h2 span {
            color: #DC143C;
        }

        .info-card .company-name {
            color: #DC143C;
            font-weight: 600;
            font-size: 1.2rem;
            margin-bottom: 20px;
            text-align: center;
            display: block;
        }

        .info-card .description {
            color: #555555;
            font-size: 1.05rem;
            line-height: 2;
            text-align: justify;
            margin-bottom: 30px;
        }

        .info-card .description strong {
            color: #DC143C;
        }

        @media (max-width: 768px) {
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

            .hero-logo{
                max-width: 500px;
                width: 100%;
                height: auto;
                animation: floatCarMain 6s ease-in-out infinite;
                display: block;
                margin-left: auto;
                margin-right: auto;
            }

            .section-title {
                font-size: 1.6rem;
            }

            .car-card-small .car-image {
                height: 110px;
                font-size: 2.5rem;
            }

            .car-card-small .card-body {
                padding: 10px 12px;
            }

            .car-card-small .car-name {
                font-size: 0.9rem;
            }

            .car-card-small .price {
                font-size: 0.85rem;
            }

            .btn-detail-small,
            .btn-book-small {
                padding: 4px 12px;
                font-size: 0.6rem;
            }

            .info-card {
                padding: 30px 20px;
            }

            .info-card h2 {
                font-size: 1.8rem;
            }

            .info-card .description {
                font-size: 0.95rem;
            }
        }

        @media (max-width: 576px) {
            .hero-section h1 {
                font-size: 2.2rem;
            }

            .hero-logo{
                max-width: 300px;
                width: 100%;
                height: auto;
                animation: floatCarMain 6s ease-in-out infinite;
                display: block;
                margin-left: auto;
                margin-right: auto;
            }

            .btn-hero {
                padding: 14px 30px;
                font-size: 1rem;
            }

            .car-card-small .car-image {
                height: 90px;
                font-size: 2rem;
            }

            .car-card-small .car-name {
                font-size: 0.8rem;
            }

            .car-card-small .car-detail {
                font-size: 0.7rem;
            }

            .btn-lihat-semua {
                padding: 8px 20px;
                font-size: 0.8rem;
            }

            .info-card {
                padding: 25px 15px;
            }

            .info-card h2 {
                font-size: 1.5rem;
            }

            .info-card .description {
                font-size: 0.9rem;
            }
        }
    </style>

    <!-- ============================================
                     HERO SECTION
                     ============================================ -->
    <section id="hero" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="subtitle">✦ SEWA MOBIL</div>
                    <h1>Mudah & <span>Nyaman</span></h1>
                    <p>
                        Dapatkan mobil impian Anda dengan harga terbaik.
                        Proses cepat, mudah, dan terpercaya!
                    </p>
                    <a href="#popular" class="btn-hero">
                        <i class="fas fa-search"></i> Lihat Mobil
                    </a>
                </div>
                <div class="col-lg-6 text-center">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo Rental Mobil" class="hero-logo">
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================
                     RENTAL INFORMATION SECTION
                     ============================================ -->
    <section id="information" style="background: #FFFFFF; padding: 80px 0;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="info-card">
                        <div class="info-icon">
                            <img src="{{ asset('images/logo-nav.png') }}" alt="Logo Rental Mobil About" class="hero-logo-about">
                        </div>

                        <h2>Rental <span>Information</span></h2>
                        <span class="company-name">CV. Madjoe 58 Trans</span>

                        <p class="description">
                            <strong>CV. Madjoe 58 Trans</strong> Adalah Layanan Sewa Mobil Terpercaya Berbasis Di Jaten Jawa Tengah, Memberikan Solusi Transportasi Yang Andal Untuk Kebutuhan Pribadi, Keluarga, Pariwisata, Dan Perjalanan Bisnis. Dengan Berbagai Macam Kendaraan Yang Terawat Dan Pelayanan Pelanggan Yang Profesional, Kami Berkomitmen memutar Setiap Perjalanan Aman, Nyaman Dan Menyenangkan. Dedikasi Kami Terhadap Kualitas, Ketepatan Waktu, Dan Kepuasan Pelanggan Menjadikan Kami Mitra Ideal Untuk Kebutuhan Transportasi Anda, Memberikan Pengalaman Perjalanan Yang Mulus Ke Manapun Tujuan Anda Berada.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============================================
                     WHY CHOOSE US SECTION
                     ============================================ -->
    <section id="why" class="why-section">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title" style="font-size: 2.5rem; margin-bottom: 15px;">Mengapa Memilih <span>Kami</span>?
                </h2>
                <p class="section-subtitle" style="font-size: 1.1rem; margin-bottom: 50px;">Kami memberikan layanan terbaik
                    untuk kenyamanan perjalanan Anda</p>
            </div>
            <div class="row g-4 mt-2">
                @php
                    $reasons = [
                        [
                            'icon' => 'fa-car',
                            'title' => 'Armada Terbaru',
                            'desc' => 'Mobil-mobil terbaru dengan perawatan terbaik dan kondisi prima',
                        ],
                        [
                            'icon' => 'fa-user-tie',
                            'title' => 'Supir Profesional',
                            'desc' => 'Supir berpengalaman, ramah, dan siap mengantar Anda ke mana saja',
                        ],
                        [
                            'icon' => 'fa-tags',
                            'title' => 'Harga Kompetitif',
                            'desc' => 'Harga sewa terbaik dengan kualitas layanan yang tidak diragukan',
                        ],
                        [
                            'icon' => 'fa-clock',
                            'title' => 'Proses Cepat',
                            'desc' => 'Proses pemesanan dan pengambilan mobil yang cepat dan mudah',
                        ],
                        [
                            'icon' => 'fa-shield-alt',
                            'title' => 'Asuransi Lengkap',
                            'desc' => 'Perlindungan asuransi untuk keamanan dan kenyamanan Anda',
                        ],
                        [
                            'icon' => 'fa-headset',
                            'title' => 'Layanan 24/7',
                            'desc' => 'Customer service siap membantu Anda kapan saja',
                        ],
                    ];
                @endphp
                @foreach ($reasons as $reason)
                    <div class="col-md-4">
                        <div class="why-card">
                            <div class="why-icon">
                                <i class="fas {{ $reason['icon'] }}"></i>
                            </div>
                            <h5>{{ $reason['title'] }}</h5>
                            <p>{{ $reason['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ============================================
                     MOBIL POPULER SECTION - ID = popular
                     ============================================ -->
    <section id="popular" class="car-populer-section">
        <div class="container">
            <div class="text-center">
                <h2 class="section-title">Mobil <span>Populer</span></h2>
                <p class="section-subtitle">Pilih mobil favorit Anda dan pesan sekarang!</p>
            </div>
            <div class="row g-3">
                @if (isset($popularCars) && $popularCars->count() > 0)
                    @foreach ($popularCars as $car)
                        <div class="col-md-4">
                            <div class="car-card-small">
                                <div class="car-image">

                                    @if ($car->image)
                                        <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->name }}"
                                            class="car-photo">
                                    @else
                                        <i class="fas fa-car"></i>
                                    @endif

                                    <span class="badge-status">
                                        <i class="fas fa-check-circle"></i> {{ $car->status }}
                                    </span>

                                </div>
                                <div class="card-body">
                                    <h5 class="car-name">{{ $car->name }}</h5>
                                    <div class="car-detail">
                                        <i class="fas fa-tag"></i> {{ $car->brand }}
                                    </div>
                                    <div class="car-detail">
                                        <i class="fas fa-calendar"></i> {{ $car->year }}
                                    </div>
                                    <div class="car-detail">
                                        <i class="fas fa-chair"></i> {{ $car->seats }} Kursi
                                    </div>
                                    <div class="car-detail">
                                        <i class="fas fa-cog"></i> {{ $car->transmission }}
                                    </div>
                                    <div class="price">
                                        Rp {{ number_format($car->price_per_day, 0, ',', '.') }}
                                        <small>/ hari</small>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <a href="{{ route('cars.show', $car) }}" class="btn-detail-small">
                                            <i class="fas fa-info-circle"></i> Detail
                                        </a>
                                        @if ($car->status == 'Tersedia')
                                            <a href="{{ route('bookings.create', ['car_id' => $car->id]) }}"
                                                class="btn-book-small">
                                                <i class="fas fa-calendar-plus"></i> Sewa
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <div class="text-center py-4">
                            <i class="fas fa-car-side" style="font-size: 3rem; color: #DC143C; opacity: 0.4;"></i>
                            <h5 style="color: #333333; font-weight: 600; font-size: 1.1rem; margin-top: 10px;">Belum ada
                                mobil tersedia</h5>
                            <p style="color: #888888; font-size: 0.9rem;">Silakan tambahkan mobil melalui admin</p>
                            <a href="{{ route('admin.cars.create') }}" class="btn-hero"
                                style="padding: 10px 25px; font-size: 0.8rem; display: inline-block; margin-top: 10px;">
                                <i class="fas fa-plus"></i> Tambah Mobil
                            </a>
                        </div>
                    </div>
                @endif
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('cars.index') }}" class="btn-lihat-semua">
                    Lihat Semua Mobil <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>
@endsection
