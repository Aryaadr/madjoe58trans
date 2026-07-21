@extends('layouts.app')

@section('title', 'Dashboard - Rental Mobil')

@section('content')
    <style>
        :root {
            --primary-color: #8B0000;
            --primary-light: #DC143C;
            --primary-gradient: linear-gradient(135deg, #8B0000, #DC143C);
        }

        .dashboard-section {
            background: #ffffff;
            min-height: 80vh;
            padding: 40px 0;
        }

        .dashboard-header {
            margin-bottom: 30px;
        }

        .dashboard-header h2 {
            color: #DC143C;
            font-weight: 700;
            font-size: 2rem;
        }

        .dashboard-header h2 span {
            color: #8B0000;
        }

        .dashboard-header p {
            color: #333333;
            margin-bottom: 0;
        }

        /* Stat Cards */
        .stat-card {
            background: #FFFFFF;
            border: 1px solid #E0E0E0;
            border-radius: 15px;
            padding: 25px 20px;
            transition: all 0.3s ease;
            height: 100%;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: rgba(220, 20, 60, 0.4);
            box-shadow: 0 10px 30px rgba(139, 0, 0, 0.1);
        }

        .stat-card .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: #DC143C;
            line-height: 1;
        }

        .stat-card .stat-label {
            color: #888888;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 8px;
        }

        .stat-card .stat-icon {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .stat-card.primary .stat-icon {
            color: #DC143C;
        }

        .stat-card.success .stat-icon {
            color: #28A745;
        }

        .stat-card.warning .stat-icon {
            color: #FFC107;
        }

        .stat-card.primary .stat-number {
            color: #DC143C;
        }

        .stat-card.success .stat-number {
            color: #28a745;
        }

        .stat-card.warning .stat-number {
            color: #ffc107;
        }

        /* Quick Actions */
        .quick-actions {
            margin-top: 30px;
        }

        .quick-actions .btn-action {
            background: #FFFFFF;
            border: 1px solid #E0E0E0;
            border-radius: 12px;
            padding: 25px 20px;
            text-align: center;
            text-decoration: none;
            color: #333333;

            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;

            min-height: 140px;

            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
            transition: all .3s ease;
        }

        .quick-actions .btn-action:hover {
            transform: translateY(-5px);
            border-color: rgba(220, 20, 60, 0.4);
            box-shadow: 0 10px 30px rgba(139, 0, 0, 0.1);
            color: #fff;
        }

        .quick-actions .btn-action .action-icon {
            display: block;
            font-size: 2rem;
            margin-bottom: 12px;
            color: #DC143C;
        }

        .quick-actions .btn-action .action-label {
            display: block;
            font-weight: 600;
            color: #333333;
        }

        .quick-actions .btn-action .action-desc {
            display: block;
            color: #888888;
            margin-top: 5px;
        }

        /* Recent Activity */
        .recent-activity {
            background: #FFFFFF;
            border: 1px solid #E0E0E0;
            border-radius: 15px;
            padding: 25px;
            margin-top: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        }

        .recent-activity .activity-title {
            color: #DC143C;
            font-weight: 600;
            margin-bottom: 20px;
            font-size: 1.1rem;
        }

        .recent-activity .activity-title i {
            margin-right: 10px;
        }

        .activity-item {
            display: flex;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid rgba(220, 20, 60, 0.05);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-item .activity-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(220, 20, 60, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #DC143C;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .activity-item .activity-content {
            flex: 1;
        }

        .activity-item .activity-text {
            color: #333333;
            font-size: 0.95rem;
        }

        .activity-item .activity-text strong {
            color: #DC143C;
        }

        .activity-item .activity-time {
            color: #333333;
            font-size: 0.8rem;
        }

        .empty-activity {
            text-align: center;
            padding: 30px 0;
            color: rgba(255, 255, 255, 0.3);
        }

        .empty-activity i {
            font-size: 3rem;
            color: #8B0000;
            margin-bottom: 15px;
            display: block;
        }

        @media (max-width: 768px) {
            .stat-card .stat-number {
                font-size: 2rem;
            }

            .dashboard-header h2 {
                font-size: 1.5rem;
            }

            .quick-actions .btn-action {
                padding: 15px;
            }

            .activity-item {
                flex-wrap: wrap;
            }

            .activity-item .activity-time {
                width: 100%;
                margin-top: 5px;
                padding-left: 55px;
            }
        }
    </style>

    <section class="dashboard-section">
        <div class="container">
            <!-- Header -->
            <div class="dashboard-header">
                <h2>Dashboard <span>User</span></h2>
                <p>Selamat datang, {{ Auth::user()->name }}! Kelola pemesanan mobil Anda di sini.</p>
            </div>

            <!-- Stats -->
            <div class="row g-4">
                <div class="col-md-4 col-6">
                    <div class="stat-card primary">
                        <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
                        <div class="stat-number">{{ $totalBookings ?? 0 }}</div>
                        <div class="stat-label">Total Booking</div>
                    </div>
                </div>
                <div class="col-md-4 col-6">
                    <div class="stat-card success">
                        <div class="stat-icon"><i class="fas fa-clock"></i></div>
                        <div class="stat-number">{{ $activeBookings ?? 0 }}</div>
                        <div class="stat-label">Booking Aktif</div>
                    </div>
                </div>
                <div class="col-md-4 col-6">
                    <div class="stat-card warning">
                        <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
                        <div class="stat-number">Rp {{ number_format($totalSpent ?? 0, 0, ',', '.') }}</div>
                        <div class="stat-label">Total Pengeluaran</div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="quick-actions">
                <div class="row g-3">
                    <div class="col-md-4 col-4">
                        <a href="{{ route('cars.index') }}" class="btn-action">
                            <span class="action-icon"><i class="fas fa-search"></i></span>
                            <span class="action-label">Cari Mobil</span>
                            <span class="action-desc">Temukan mobil impian</span>
                        </a>
                    </div>
                    <div class="col-md-4 col-4">
                        <a href="{{ route('bookings.history') }}" class="btn-action">
                            <span class="action-icon"><i class="fas fa-history"></i></span>
                            <span class="action-label">History Booking</span>
                            <span class="action-desc">Lihat History</span>
                        </a>
                    </div>
                    <div class="col-md-4 col-4">
                        <a href="{{ route('profile.index') }}" class="btn-action">
                            <span class="action-icon"><i class="fas fa-user"></i></span>
                            <span class="action-label">Profile</span>
                            <span class="action-desc">Kelola akun</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="recent-activity">
                <div class="activity-title">
                    <i class="fas fa-clock"></i> Aktivitas Terbaru
                </div>

                @if (isset($recentActivities) && $recentActivities->count() > 0)
                    @foreach ($recentActivities as $activity)
                        <div class="activity-item">
                            <div class="activity-icon">
                                @if ($activity->status == 'pending')
                                    <i class="fas fa-clock"></i>
                                @elseif($activity->status == 'confirmed')
                                    <i class="fas fa-check-circle"></i>
                                @elseif($activity->status == 'active')
                                    <i class="fas fa-car"></i>
                                @elseif($activity->status == 'completed')
                                    <i class="fas fa-check-double"></i>
                                @elseif($activity->status == 'cancelled')
                                    <i class="fas fa-times-circle"></i>
                                @else
                                    <i class="fas fa-calendar-plus"></i>
                                @endif
                            </div>
                            <div class="activity-content">
                                <div class="activity-text">
                                    <strong>{{ $activity->car->name }}</strong>
                                    <span style="color: rgba(255,255,255,0.5);">-</span>
                                    {{ $activity->status == 'pending'
                                        ? 'Menunggu konfirmasi'
                                        : ($activity->status == 'confirmed'
                                            ? 'Telah dikonfirmasi'
                                            : ($activity->status == 'active'
                                                ? 'Sedang digunakan'
                                                : ($activity->status == 'completed'
                                                    ? 'Selesai'
                                                    : 'Dibatalkan'))) }}
                                </div>
                                <div class="activity-time">
                                    <i class="far fa-calendar-alt"></i> {{ $activity->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="empty-activity">
                        <i class="fas fa-inbox"></i>
                        <p>Belum ada aktivitas</p>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
