@extends('layouts.app')

@section('title', 'Daftar Mobil - Rental Mobil')

@section('content')
    <style>
        /* ============================================
                                           DAFTAR MOBIL - PUTIH + MERAH
                                           ============================================ */
        .cars-section {
            background: #FFFFFF;
            min-height: 80vh;
            padding: 40px 0;
        }

        .cars-section .section-title {
            color: #333333;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .cars-section .section-title span {
            color: #DC143C;
        }

        .cars-section .section-subtitle {
            color: #888888;
            font-size: 0.9rem;
            margin-bottom: 25px;
        }

        /* Search */
        .search-form .form-control {
            background: #FFFFFF;
            border: 2px solid #E0E0E0;
            color: #333333;
            border-radius: 8px;
            padding: 8px 15px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .search-form .form-control:focus {
            border-color: #DC143C;
            box-shadow: 0 0 0 3px rgba(220, 20, 60, 0.08);
            outline: none;
        }

        .search-form .btn-search {
            background: linear-gradient(135deg, #8B0000, #DC143C);
            color: #FFFFFF;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .search-form .btn-search:hover {
            background: #6b0000;
            transform: translateY(-2px);
        }

        /* Car Cards - DIPERKECIL */
        .car-card {
            background: #FFFFFF;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            height: 100%;
            border: 1px solid #E0E0E0;
        }

        .car-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(220, 20, 60, 0.08);
            border-color: #DC143C;
        }

        .car-card .car-image {
            height: 220px;
            background: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .car-photo {
            width: 100%;
            height: 220px;
            object-fit: contain;
            padding: 10px;
            background: #fff;
        }

        .car-card .car-image .badge-status {
            position: absolute;
            top: 8px;
            right: 8px;
            background: #28a745;
            color: #FFFFFF;
            padding: 2px 10px;
            border-radius: 12px;
            font-size: 0.55rem;
            font-weight: 600;
        }

        .car-card .car-image .badge-status.rented {
            background: #dc3545;
        }

        .car-card .card-body {
            padding: 12px 14px;
        }

        .car-card .car-name {
            color: #333333;
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .car-card .car-brand {
            color: #888888;
            font-size: 0.75rem;
            margin-bottom: 8px;
        }

        .car-card .car-detail {
            color: #888888;
            margin-bottom: 3px;
            font-size: 0.75rem;
        }

        .car-card .car-detail i {
            color: #DC143C;
            width: 16px;
            font-size: 0.7rem;
        }

        .car-card .price {
            font-size: 1rem;
            font-weight: 700;
            color: #DC143C;
            margin: 8px 0;
        }

        .car-card .price small {
            font-weight: 400;
            color: #888888;
            font-size: 0.65rem;
        }

        .btn-detail {
            background: linear-gradient(135deg, #8B0000, #DC143C);
            color: #FFFFFF;
            border: none;
            padding: 4px 14px;
            border-radius: 15px;
            font-weight: 600;
            font-size: 0.65rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-detail:hover {
            background: #6b0000;
            color: #FFFFFF;
            transform: scale(1.05);
        }

        .btn-book {
            background: linear-gradient(135deg, #8B0000, #DC143C);
            color: #FFFFFF;
            border: none;
            padding: 4px 14px;
            border-radius: 15px;
            font-weight: 600;
            font-size: 0.65rem;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-book:hover {
            background: #6b0000;
            color: #FFFFFF;
            transform: scale(1.05);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
        }

        .empty-state i {
            font-size: 3rem;
            color: #DC143C;
            opacity: 0.5;
            margin-bottom: 10px;
            display: block;
        }

        .empty-state h4 {
            color: #333333;
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 5px;
        }

        .empty-state p {
            color: #888888;
            font-size: 0.9rem;
        }

        /* Pagination */
        .pagination-custom .page-link {
            background: #FFFFFF;
            border: 1px solid #E0E0E0;
            color: #666666;
            border-radius: 6px;
            margin: 0 3px;
            padding: 6px 12px;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .pagination-custom .page-link:hover {
            background: rgba(220, 20, 60, 0.05);
            color: #DC143C;
            border-color: #DC143C;
        }

        .pagination-custom .page-item.active .page-link {
            background: linear-gradient(135deg, #8B0000, #DC143C);
            border-color: #DC143C;
            color: #FFFFFF;
        }

        @media (max-width: 768px) {
            .cars-section {
                padding: 30px 0;
            }

            .cars-section .section-title {
                font-size: 1.5rem;
            }

            .car-card .car-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                display: block;
            }

            .car-card .card-body {
                padding: 10px 12px;
            }

            .car-card .car-name {
                font-size: 0.85rem;
            }

            .car-card .price {
                font-size: 0.85rem;
            }

            .btn-detail,
            .btn-book {
                padding: 3px 10px;
                font-size: 0.55rem;
            }

            .search-form .btn-search {
                padding: 6px 15px;
                font-size: 0.75rem;
            }
        }

        @media (max-width: 576px) {
            .car-card .car-image {
                height: 90px;
                font-size: 1.8rem;
            }

            .car-card .car-name {
                font-size: 0.75rem;
            }

            .car-card .car-detail {
                font-size: 0.65rem;
            }

            .car-card .price {
                font-size: 0.75rem;
            }
        }
    </style>

    <section class="cars-section">
        <div class="container">
            <!-- Header -->
            <div class="text-center">
                <h2 class="section-title">Daftar <span>Mobil</span></h2>
                <p class="section-subtitle">Pilih mobil favorit Anda dan pesan sekarang!</p>
            </div>

            <!-- Search -->
            <div class="row mb-3">
                <div class="col-md-6 mx-auto">
                    <form action="{{ route('cars.index') }}" method="GET" class="search-form d-flex">
                        <input type="text" name="search" class="form-control me-2" placeholder="Cari mobil..."
                            value="{{ request('search') }}">
                        <button type="submit" class="btn-search">
                            <i class="fas fa-search"></i> Cari
                        </button>
                    </form>
                </div>
            </div>

            <!-- Cars Grid -->
            <div class="row g-2">
                @forelse($cars as $car)
                    <div class="col-lg-4 col-md-6">
                        <div class="car-card">
                            <div class="car-image">

                                @if ($car->image)
                                    <img src="{{ asset('storage/' . $car->image) }}" alt="{{ $car->name }}"
                                        class="car-photo">
                                @else
                                    <i class="fas fa-car"></i>
                                @endif

                                <span class="badge-status {{ $car->status == 'Disewa' ? 'rented' : '' }}">
                                    <i
                                        class="fas {{ $car->status == 'Tersedia' ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
                                    {{ $car->status }}
                                </span>

                            </div>
                            <div class="card-body">
                                <h5 class="car-name">{{ $car->name }}</h5>
                                <div class="car-brand"><i class="fas fa-tag" style="color: #DC143C; width: 16px;"></i>
                                    {{ $car->brand }}</div>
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
                                    <a href="{{ route('cars.show', $car) }}" class="btn-detail">
                                        <i class="fas fa-info-circle"></i> Detail
                                    </a>
                                    @if ($car->status == 'Tersedia')
                                        <a href="{{ route('bookings.create', ['car_id' => $car->id]) }}" class="btn-book">
                                            <i class="fas fa-calendar-plus"></i> Sewa
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <i class="fas fa-car-side"></i>
                            <h4>Belum ada mobil tersedia</h4>
                            <p>Silakan cek kembali nanti</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="pagination-custom mt-3">
                {{ $cars->links() }}
            </div>
        </div>
    </section>
@endsection
