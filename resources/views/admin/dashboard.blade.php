@extends('layouts.app')

@section('title', 'Dashboard Admin - Rental Mobil')

@section('content')
<style>
    .admin-section {
        background: #FFFFFF;
        min-height: 80vh;
        padding: 30px 0;
    }

    /* ============================================
       HEADER
       ============================================ */
    .admin-header {
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #F0F0F0;
    }

    .admin-header h2 {
        color: #333333;
        font-weight: 700;
        font-size: 2rem;
        margin: 0;
    }

    .admin-header h2 i {
        color: #DC143C;
        margin-right: 12px;
    }

    .admin-header h2 span {
        color: #DC143C;
    }

    .admin-header p {
        color: #888888;
        font-size: 1rem;
        margin-top: 5px;
    }

    /* ============================================
       STAT CARDS
       ============================================ */
    .stat-card {
        background: #FFFFFF;
        border: 1px solid #E0E0E0;
        border-radius: 12px;
        padding: 20px 25px;
        transition: all 0.3s ease;
        height: 100%;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        border-color: #DC143C;
        box-shadow: 0 10px 30px rgba(220, 20, 60, 0.08);
    }

    .stat-card .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: #FFFFFF;
        margin-bottom: 12px;
    }

    .stat-card .stat-icon.bg-red {
        background: linear-gradient(135deg, #8B0000, #DC143C);
    }

    .stat-card .stat-icon.bg-blue {
        background: linear-gradient(135deg, #0d47a1, #1976d2);
    }

    .stat-card .stat-icon.bg-orange {
        background: linear-gradient(135deg, #e65100, #f57c00);
    }

    .stat-card .stat-number {
        font-size: 2.2rem;
        font-weight: 800;
        color: #DC143C;
        line-height: 1.2;
    }

    .stat-card .stat-label {
        color: #888888;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-top: 5px;
    }

    /* ============================================
       MENU CARDS
       ============================================ */
    .menu-card {
        background: #FFFFFF;
        border: 1px solid #E0E0E0;
        border-radius: 12px;
        padding: 30px 20px;
        text-align: center;
        transition: all 0.3s ease;
        height: 100%;
        cursor: pointer;
        text-decoration: none;
        display: block;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
    }

    .menu-card:hover {
        transform: translateY(-8px);
        border-color: #DC143C;
        box-shadow: 0 15px 40px rgba(220, 20, 60, 0.08);
    }

    .menu-card .menu-icon {
        font-size: 3rem;
        margin-bottom: 15px;
        display: block;
    }

    .menu-card .menu-icon i {
        font-size: 3rem;
    }

    .menu-card .menu-title {
        color: #333333;
        font-weight: 600;
        font-size: 1.1rem;
    }

    .menu-card .menu-desc {
        color: #888888;
        font-size: 0.85rem;
        margin-top: 5px;
    }

    /* ============================================
       RESPONSIVE
       ============================================ */
    @media (max-width: 768px) {
        .admin-header h2 {
            font-size: 1.5rem;
        }
        .stat-card .stat-number {
            font-size: 1.6rem;
        }
        .menu-card {
            padding: 20px 15px;
        }
        .menu-card .menu-icon {
            font-size: 2.2rem;
        }
        .menu-card .menu-icon i {
            font-size: 2.2rem;
        }
    }
</style>

<section class="admin-section">
    <div class="container">
        <!-- ============================================
             HEADER
             ============================================ -->
        <div class="admin-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h2>
                        <i class="fas fa-tachometer-alt"></i> Dashboard <span>Admin</span>
                    </h2>
                    <p>Selamat datang, <strong style="color: #DC143C;">{{ Auth::user()->name }}</strong>! Kelola data rental mobil Anda di sini.</p>
                </div>
            </div>
        </div>

        <!-- ============================================
             STATISTICS
             ============================================ -->
        <div class="row g-4">
            <div class="col-md-4 col-6">
                <div class="stat-card">
                    <div class="stat-icon bg-red">
                        <i class="fas fa-car"></i>
                    </div>
                    <div class="stat-number">{{ \App\Models\Car::count() }}</div>
                    <div class="stat-label">Total Mobil</div>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <div class="stat-card">
                    <div class="stat-icon bg-blue">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-number">{{ \App\Models\Booking::count() }}</div>
                    <div class="stat-label">Total Booking</div>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <div class="stat-card">
                    <div class="stat-icon bg-orange">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number">{{ \App\Models\User::count() }}</div>
                    <div class="stat-label">Total User</div>
                </div>
            </div>
        </div>

        <!-- ============================================
             MENU ADMIN
             ============================================ -->
        <div class="row g-4 mt-4">
            <div class="col-md-4">
                <a href="{{ route('admin.cars.index') }}" class="menu-card">
                    <span class="menu-icon" style="color: #DC143C;">
                        <i class="fas fa-car"></i>
                    </span>
                    <div class="menu-title">Kelola Mobil</div>
                    <div class="menu-desc">Lihat & kelola semua data mobil</div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('admin.bookings.index') }}" class="menu-card">
                    <span class="menu-icon" style="color: #17a2b8;">
                        <i class="fas fa-calendar-check"></i>
                    </span>
                    <div class="menu-title">Kelola Booking</div>
                    <div class="menu-desc">Lihat semua pemesanan</div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('admin.users.index') }}" class="menu-card">
                    <span class="menu-icon" style="color: #ffc107;">
                        <i class="fas fa-users"></i>
                    </span>
                    <div class="menu-title">Kelola User</div>
                    <div class="menu-desc">Lihat semua pengguna</div>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection