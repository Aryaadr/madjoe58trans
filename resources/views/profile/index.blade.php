@extends('layouts.app')

@section('title', 'Profil Saya - Rental Mobil')

@section('content')
    <style>
        /* ============================================
                                   PROFIL - PUTIH + MERAH
                                   ============================================ */
        .profile-section {
            background: #FFFFFF;
            min-height: 80vh;
            padding: 60px 0;
        }

        .profile-card {
            background: #FFFFFF;
            border-radius: 20px;
            border: 1px solid #E0E0E0;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .profile-card .profile-header {
            background: linear-gradient(135deg, #8B0000, #DC143C);
            padding: 40px;
            text-align: center;
        }

        .profile-card .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            color: #DC143C;
            margin: 0 auto 15px;
            border: 4px solid rgba(255, 255, 255, 0.3);
            font-weight: 700;
        }

        .profile-card .profile-header h3 {
            color: #FFFFFF;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .profile-card .profile-header p {
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 10px;
        }

        .profile-card .profile-header .badge-role {
            background: rgba(255, 255, 255, 0.2);
            color: #FFFFFF;
            padding: 5px 20px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
        }

        .profile-card .profile-body {
            padding: 30px;
        }

        .profile-card .info-item {
            background: #F8F9FA;
            padding: 12px 18px;
            border-radius: 10px;
            margin-bottom: 12px;
            border: 1px solid #E0E0E0;
        }

        .profile-card .info-item label {
            color: #888888;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
            display: block;
        }

        .profile-card .info-item p {
            color: #333333;
            margin-bottom: 0;
            font-size: 1rem;
            font-weight: 500;
        }

        .profile-card .info-item .text-muted {
            color: #888888;
            font-weight: 400;
        }

        .btn-edit-profile {
            background: linear-gradient(135deg, #8B0000, #DC143C);
            color: #FFFFFF;
            border: none;
            padding: 10px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-edit-profile:hover {
            background: #6b0000;
            color: #FFFFFF;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(220, 20, 60, 0.25);
        }

        .btn-history {
            background: transparent;
            color: #DC143C;
            border: 2px solid #DC143C;
            padding: 10px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-history:hover {
            background: rgba(220, 20, 60, 0.05);
            color: #DC143C;
            transform: translateY(-3px);
        }

        .profile-divider {
            border-color: #E0E0E0;
            margin: 25px 0;
        }

        @media (max-width: 768px) {
            .profile-card .profile-header {
                padding: 25px 20px;
            }

            .profile-card .profile-avatar {
                width: 80px;
                height: 80px;
                font-size: 2.5rem;
            }

            .profile-card .profile-body {
                padding: 20px;
            }

            .profile-card .info-item {
                padding: 10px 14px;
            }

            .btn-edit-profile,
            .btn-history {
                padding: 8px 20px;
                font-size: 0.9rem;
                width: 100%;
                text-align: center;
            }

            .d-flex.gap-2 {
                flex-direction: column;
                gap: 10px !important;
            }
        }
    </style>

    <section class="profile-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="profile-card">
                        <!-- Header -->
                        <div class="profile-header">
                            <div class="profile-avatar">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <h3>{{ Auth::user()->name }}</h3>
                            <p>{{ Auth::user()->email }}</p>
                            <span class="badge-role">{{ ucfirst(Auth::user()->role ?? 'User') }}</span>
                        </div>

                        <!-- Body -->
                        <div class="profile-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <label><i class="fas fa-user" style="color: #DC143C;"></i> Nama Lengkap</label>
                                        <p>{{ Auth::user()->name }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <label><i class="fas fa-envelope" style="color: #DC143C;"></i> Email</label>
                                        <p>{{ Auth::user()->email }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <label><i class="fas fa-phone" style="color: #DC143C;"></i> No. Telepon</label>
                                        <p>{!! Auth::user()->phone ?: '<span class="text-muted">Belum diisi</span>' !!}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-item">
                                        <label><i class="fas fa-user-tag" style="color: #DC143C;"></i> Role</label>
                                        <p>{{ ucfirst(Auth::user()->role ?? 'User') }}</p>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="info-item">
                                        <label><i class="fas fa-map-marker-alt" style="color: #DC143C;"></i> Alamat</label>
                                        <p>{!! Auth::user()->address ?: '<span class="text-muted">Belum diisi</span>' !!}</p>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="info-item">
                                        <label><i class="fas fa-calendar-alt" style="color: #DC143C;"></i> Bergabung
                                            Sejak</label>
                                        <p>{{ Auth::user()->created_at->format('d F Y') }}</p>
                                    </div>
                                </div>
                            </div>

                            <hr class="profile-divider">

                            <div class="d-flex gap-2 justify-content-center">
                                <a href="{{ route('profile.edit') }}" class="btn-edit-profile">
                                    <i class="fas fa-edit"></i> Edit Profile
                                </a>
                                @if(Auth::user()->role == 'user')
                                <a href="{{ route('bookings.history') }}" class="btn-history">
                                    <i class="fas fa-history"></i> History Booking
                                </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
