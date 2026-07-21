@extends('layouts.app')

@section('title', 'Rental Mobil - Sewa Mobil Mudah & Nyaman')

@section('content')
<!-- Hero Section -->
<section id="hero" class="hero-section">
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold">Sewa Mobil</h1>
                <h1 class="display-4 fw-bold text-warning">Mudah & Nyaman</h1>
                <p class="lead mt-3">Dapatkan mobil impian Anda dengan harga terbaik. Proses cepat, mudah, dan terpercaya!</p>
                <div class="mt-4">
                    <a href="{{ route('cars.index') }}" class="btn btn-accent btn-lg me-2">
                        <i class="bi bi-search"></i> Lihat Mobil
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-light btn-lg">
                            <i class="bi bi-person-plus"></i> Daftar Sekarang
                        </a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-block">
                <div class="text-center">
                    <i class="bi bi-car-front-fill" style="font-size: 15rem; color: rgba(255,255,255,0.2);"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center mb-5">Mengapa Memilih Kami?</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-hover h-100 text-center p-4">
                    <div class="card-body">
                        <i class="bi bi-car-front fs-1 text-primary"></i>
                        <h5 class="card-title mt-3">Mobil Berkualitas</h5>
                        <p class="card-text">Armada terawat dan berkualitas tinggi dengan berbagai pilihan sesuai kebutuhan Anda.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-hover h-100 text-center p-4">
                    <div class="card-body">
                        <i class="bi bi-clock fs-1 text-success"></i>
                        <h5 class="card-title mt-3">Proses Cepat</h5>
                        <p class="card-text">Booking online instan tanpa ribet. Konfirmasi cepat dan langsung bisa digunakan.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-hover h-100 text-center p-4">
                    <div class="card-body">
                        <i class="bi bi-shield-check fs-1 text-warning"></i>
                        <h5 class="card-title mt-3">Terpercaya</h5>
                        <p class="card-text">Sudah dipercaya ribuan pelanggan dengan layanan profesional dan aman.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-5 bg-light">
    <div class="container text-center">
        <h2>Siap untuk Perjalanan Anda?</h2>
        <p class="lead">Sewa mobil sekarang dan nikmati perjalanan yang nyaman</p>
        <a href="{{ route('cars.index') }}" class="btn btn-primary-custom btn-lg">
            <i class="bi bi-arrow-right"></i> Mulai Sewa
        </a>
    </div>
</section>
@endsection