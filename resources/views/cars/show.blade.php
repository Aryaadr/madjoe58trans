@extends('layouts.app')

@section('title', $car->name . ' - Rental Mobil')

@section('content')
<style>
    /* ============================================
       DETAIL MOBIL - PUTIH + MERAH
       ============================================ */
    .detail-section {
        background: #FFFFFF;
        min-height: 80vh;
        padding: 60px 0;
    }

    .detail-card {
        background: #FFFFFF;
        border-radius: 20px;
        border: 1px solid #E0E0E0;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        position: relative;
    }

    .detail-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 5px;
        background: linear-gradient(90deg, #8B0000, #DC143C);
    }

    .detail-card .card-header {
        background: #F8F9FA;
        padding: 20px 30px;
        border-bottom: 1px solid #E0E0E0;
        margin-top: 5px;
    }

    .detail-card .card-header h1 {
        color: #333333;
        font-weight: 700;
        font-size: 2rem;
        margin: 0;
    }

    .detail-card .card-header h1 i {
        color: #DC143C;
        margin-right: 10px;
    }

    .detail-card .card-header .brand {
        color: #888888;
        font-size: 1rem;
        margin-top: 5px;
    }

    .detail-card .card-header .brand i {
        color: #DC143C;
        margin-right: 5px;
    }

    .detail-card .card-body {
        padding: 30px;
    }

    .car-image-display {
        background: #F8F9FA;
        border-radius: 15px;
        padding: 40px;
        text-align: center;
        border: 1px solid #E0E0E0;
        margin-bottom: 20px;
    }

    .car-image-display i {
        font-size: 8rem;
        color: #DC143C;
        opacity: 0.7;
    }

    .info-item {
        background: #F8F9FA;
        border: 1px solid #E0E0E0;
        border-radius: 10px;
        padding: 12px 15px;
        text-align: center;
        height: 100%;
        transition: all 0.3s ease;
    }

    .info-item:hover {
        border-color: #DC143C;
        box-shadow: 0 5px 15px rgba(220, 20, 60, 0.05);
    }

    .info-item .label {
        color: #888888;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .info-item .value {
        color: #333333;
        font-size: 1rem;
        font-weight: 600;
        margin-top: 5px;
    }

    .info-item .value.highlight {
        color: #DC143C;
    }

    .price-box {
        background: linear-gradient(135deg, rgba(139, 0, 0, 0.05), rgba(220, 20, 60, 0.05));
        border: 2px solid #DC143C;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        margin: 20px 0;
    }

    .price-box .price-label {
        color: #888888;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .price-box .price-amount {
        color: #DC143C;
        font-size: 2.5rem;
        font-weight: 800;
        margin-top: 5px;
    }

    .price-box .price-amount small {
        font-size: 1rem;
        font-weight: 400;
        color: #888888;
    }

    .btn-sewa {
        background: linear-gradient(135deg, #8B0000, #DC143C);
        color: #FFFFFF;
        border: none;
        padding: 12px 40px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(220, 20, 60, 0.2);
        text-decoration: none;
        display: inline-block;
    }

    .btn-sewa:hover {
        background: #6b0000;
        color: #FFFFFF;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(220, 20, 60, 0.3);
    }

    .btn-sewa:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }

    .btn-kembali {
        background: transparent;
        color: #DC143C;
        border: 2px solid #DC143C;
        padding: 12px 40px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 1rem;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-kembali:hover {
        background: rgba(220, 20, 60, 0.05);
        color: #DC143C;
        transform: translateY(-3px);
    }

    .badge-status {
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }

    .badge-tersedia {
        background: #D4EDDA;
        color: #155724;
        border: 1px solid #28A745;
    }

    .badge-disewa {
        background: #F8D7DA;
        color: #721C24;
        border: 1px solid #DC3545;
    }

    /* Status box */
    .status-box {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 15px;
        border-radius: 10px;
        background: #F8F9FA;
        border: 1px solid #E0E0E0;
    }

    .status-box .label {
        color: #888888;
        font-size: 0.8rem;
        text-transform: uppercase;
    }

    .status-box .value {
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .detail-card .card-header h1 {
            font-size: 1.5rem;
        }
        .detail-card .card-body {
            padding: 20px;
        }
        .car-image-display i {
            font-size: 6rem;
        }
        .price-box .price-amount {
            font-size: 2rem;
        }
        .btn-sewa, .btn-kembali {
            padding: 10px 25px;
            font-size: 0.9rem;
            width: 100%;
            text-align: center;
        }
        .d-flex.gap-2 {
            flex-direction: column;
            gap: 10px !important;
        }
        .info-item {
            padding: 10px 12px;
        }
        .info-item .value {
            font-size: 0.9rem;
        }
    }

    @media (max-width: 576px) {
        .detail-card .card-header h1 {
            font-size: 1.2rem;
        }
        .car-image-display i {
            font-size: 4.5rem;
        }
        .price-box .price-amount {
            font-size: 1.6rem;
        }
        .info-item .value {
            font-size: 0.8rem;
        }
    }
</style>

<section class="detail-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="detail-card">
                    <!-- HEADER -->
                    <div class="card-header">
                        <h1>
                            <i class="fas fa-car"></i> {{ $car->name }}
                        </h1>
                        <div class="brand">
                            <i class="fas fa-tag"></i> {{ $car->brand }}
                        </div>
                    </div>

                    <!-- BODY -->
                    <div class="card-body">
                        <div class="row">
                            <!-- Image -->
                            <div class="col-md-6">
                                <div class="car-image-display">
                                    <i class="fas fa-car"></i>
                                </div>

                                <!-- Status -->
                                <div class="status-box">
                                    <span class="label">Status</span>
                                    <span class="badge-status {{ $car->status == 'Tersedia' ? 'badge-tersedia' : 'badge-disewa' }}">
                                        <i class="fas {{ $car->status == 'Tersedia' ? 'fa-check-circle' : 'fa-times-circle' }}"></i>
                                        {{ $car->status }}
                                    </span>
                                </div>
                            </div>

                            <!-- Info -->
                            <div class="col-md-6">
                                <div class="row g-3">
                                    <div class="col-6">
                                        <div class="info-item">
                                            <div class="label"><i class="fas fa-calendar" style="color: #DC143C;"></i> Tahun</div>
                                            <div class="value">{{ $car->year }}</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="info-item">
                                            <div class="label"><i class="fas fa-chair" style="color: #DC143C;"></i> Kursi</div>
                                            <div class="value">{{ $car->seats }} Kursi</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="info-item">
                                            <div class="label"><i class="fas fa-cog" style="color: #DC143C;"></i> Transmisi</div>
                                            <div class="value">{{ $car->transmission }}</div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="info-item">
                                            <div class="label"><i class="fas fa-id-card" style="color: #DC143C;"></i> Plat</div>
                                            <div class="value">{{ $car->plate_number ?? '-' }}</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Description -->
                                @if($car->description)
                                    <div style="margin-top: 20px; padding: 15px; background: #F8F9FA; border-radius: 10px; border: 1px solid #E0E0E0;">
                                        <p style="color: #666666; font-size: 0.95rem; margin: 0; line-height: 1.7;">
                                            {{ $car->description }}
                                        </p>
                                    </div>
                                @endif

                                <!-- Price -->
                                <div class="price-box">
                                    <div class="price-label">
                                        <i class="fas fa-money-bill-wave" style="color: #DC143C;"></i> Harga / Hari
                                    </div>
                                    <div class="price-amount">
                                        Rp {{ number_format($car->price_per_day, 0, ',', '.') }}
                                        <small>/ hari</small>
                                    </div>
                                </div>

                                <!-- Buttons -->
                                <div class="d-flex gap-2 mt-3">
                                    @if($car->status == 'Tersedia')
                                        <a href="{{ route('bookings.create', ['car_id' => $car->id]) }}" class="btn-sewa">
                                            <i class="fas fa-calendar-plus"></i> Sewa Sekarang
                                        </a>
                                    @else
                                        <button class="btn-sewa" disabled style="background: #888888; box-shadow: none;">
                                            <i class="fas fa-times-circle"></i> Mobil Tidak Tersedia
                                        </button>
                                    @endif
                                    <a href="{{ route('cars.index') }}" class="btn-kembali">
                                        <i class="fas fa-arrow-left"></i> Kembali
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection