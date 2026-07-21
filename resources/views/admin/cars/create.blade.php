@extends('layouts.app')

@section('title', 'Tambah Mobil - Admin')

@section('content')
    <style>
        /* ============================================
                       TAMBAH MOBIL - PUTIH + MERAH
                       ============================================ */
        .admin-section {
            background: #FFFFFF;
            min-height: 80vh;
            padding: 30px 0;
        }

        .admin-header {
            background: #FFFFFF;
            padding: 20px 25px;
            margin-bottom: 25px;
            border-radius: 15px;
            border: 1px solid #E0E0E0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        }

        .admin-header h2 {
            color: #333333;
            font-weight: 700;
            font-size: 1.8rem;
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
            font-size: 0.95rem;
            margin-top: 5px;
        }

        .btn-back {
            background: transparent;
            color: #DC143C;
            border: 2px solid #DC143C;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            font-size: 0.9rem;
        }

        .btn-back:hover {
            background: rgba(220, 20, 60, 0.05);
            color: #DC143C;
            transform: translateY(-2px);
        }

        .form-card {
            background: #FFFFFF;
            border: 1px solid #E0E0E0;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        }

        .form-card .form-label {
            color: #333333;
            font-weight: 600;
        }

        .form-card .form-label .text-danger {
            color: #DC143C !important;
        }

        .form-card .form-control {
            background: #FFFFFF;
            border: 2px solid #E0E0E0;
            color: #333333;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }

        .form-card .form-control:focus {
            border-color: #DC143C;
            box-shadow: 0 0 0 3px rgba(220, 20, 60, 0.08);
            color: #333333;
            outline: none;
        }

        .form-card .form-control::placeholder {
            color: #AAAAAA;
        }

        .form-card .form-control.is-invalid {
            border-color: #dc3545;
        }

        .form-card .invalid-feedback {
            color: #dc3545;
            font-size: 0.85rem;
        }

        .form-card .form-select {
            background: #FFFFFF;
            border: 2px solid #E0E0E0;
            color: #333333;
            border-radius: 10px;
            padding: 12px 15px;
            transition: all 0.3s ease;
        }

        .form-card .form-select:focus {
            border-color: #DC143C;
            box-shadow: 0 0 0 3px rgba(220, 20, 60, 0.08);
            outline: none;
        }

        .form-card .form-select option {
            background: #FFFFFF;
            color: #333333;
        }

        .form-card textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .btn-submit {
            background: linear-gradient(135deg, #8B0000, #DC143C);
            color: #FFFFFF;
            border: none;
            padding: 12px 35px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(220, 20, 60, 0.2);
        }

        .btn-submit:hover {
            background: #6b0000;
            color: #FFFFFF;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(220, 20, 60, 0.3);
        }

        .btn-back-form {
            background: transparent;
            color: #DC143C;
            border: 2px solid #DC143C;
            padding: 12px 35px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-back-form:hover {
            background: rgba(220, 20, 60, 0.05);
            color: #DC143C;
            transform: translateY(-3px);
        }

        .alert-danger-custom {
            background: #F8D7DA;
            border: 1px solid #DC3545;
            color: #721C24;
            border-radius: 10px;
            padding: 15px 20px;
        }

        .alert-danger-custom i {
            margin-right: 10px;
            color: #DC3545;
        }

        @media (max-width: 768px) {
            .admin-header h2 {
                font-size: 1.3rem;
            }

            .form-card {
                padding: 20px;
            }

            .btn-submit,
            .btn-back-form {
                width: 100%;
                text-align: center;
            }

            .d-flex.gap-2 {
                flex-direction: column;
            }

            .admin-header {
                padding: 15px 18px;
            }
        }

        @media (max-width: 576px) {
            .form-card {
                padding: 15px;
            }

            .form-card .form-control,
            .form-card .form-select {
                padding: 10px 12px;
                font-size: 0.85rem;
            }

            .admin-header h2 {
                font-size: 1.1rem;
            }

            .btn-submit,
            .btn-back-form {
                padding: 10px 20px;
                font-size: 0.85rem;
            }
        }
    </style>

    <section class="admin-section">
        <div class="container">
            <!-- HEADER -->
            <div class="admin-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <h2>
                            <i class="fas fa-plus-circle" style="color: #DC143C;"></i> Tambah <span
                                style="color: #DC143C;">Mobil</span>
                        </h2>
                        <p style="color: #888888;">Tambahkan mobil baru ke sistem rental</p>
                    </div>
                    <a href="{{ route('admin.cars.index') }}" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <!-- FORM -->
            <div class="form-card">
                @if ($errors->any())
                    <div class="alert alert-danger-custom alert-dismissible fade show">
                        <i class="fas fa-exclamation-circle"></i>
                        <strong>Ada kesalahan:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('admin.cars.store') }}" method="POST"enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <!-- Gambar Mobil -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="image" class="form-label">
                                    <i class="fas fa-image" style="color: #DC143C;"></i>
                                    Gambar Mobil
                                </label>

                                <input type="file" name="image" id="image" accept="image/*"
                                    class="form-control @error('image') is-invalid @enderror">

                                @error('image')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                        <!-- Nama Mobil -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    <i class="fas fa-car" style="color: #DC143C;"></i> Nama Mobil
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="name" id="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Contoh: Toyota Avanza" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Brand -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="brand" class="form-label">
                                    <i class="fas fa-tag" style="color: #DC143C;"></i> Brand / Merek
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="brand" id="brand"
                                    class="form-control @error('brand') is-invalid @enderror" placeholder="Contoh: Toyota"
                                    value="{{ old('brand') }}" required>
                                @error('brand')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Tahun -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="year" class="form-label">
                                    <i class="fas fa-calendar" style="color: #DC143C;"></i> Tahun
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="year" id="year"
                                    class="form-control @error('year') is-invalid @enderror" placeholder="2024"
                                    value="{{ old('year', date('Y')) }}" required>
                                @error('year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Plat Nomor -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="plate_number" class="form-label">
                                    <i class="fas fa-id-card" style="color: #DC143C;"></i> Plat Nomor
                                </label>
                                <input type="text" name="plate_number" id="plate_number"
                                    class="form-control @error('plate_number') is-invalid @enderror"
                                    placeholder="B 1234 ABC" value="{{ old('plate_number') }}">
                                @error('plate_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Jumlah Kursi -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="seats" class="form-label">
                                    <i class="fas fa-chair" style="color: #DC143C;"></i> Jumlah Kursi
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="seats" id="seats"
                                    class="form-control @error('seats') is-invalid @enderror" placeholder="5"
                                    value="{{ old('seats', 5) }}" required>
                                @error('seats')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Transmisi -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="transmission" class="form-label">
                                    <i class="fas fa-cog" style="color: #DC143C;"></i> Transmisi
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="transmission" id="transmission"
                                    class="form-select @error('transmission') is-invalid @enderror" required>
                                    <option value="">Pilih Transmisi</option>
                                    <option value="Manual" {{ old('transmission') == 'Manual' ? 'selected' : '' }}>Manual
                                    </option>
                                    <option value="Automatic" {{ old('transmission') == 'Automatic' ? 'selected' : '' }}>
                                        Automatic</option>
                                </select>
                                @error('transmission')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Harga / Hari -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="price_per_day" class="form-label">
                                    <i class="fas fa-money-bill-wave" style="color: #DC143C;"></i> Harga / Hari
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="price_per_day" id="price_per_day"
                                    class="form-control @error('price_per_day') is-invalid @enderror" placeholder="350000"
                                    value="{{ old('price_per_day') }}" required>
                                @error('price_per_day')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">
                                    <i class="fas fa-circle" style="color: #DC143C;"></i> Status
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="status" id="status"
                                    class="form-select @error('status') is-invalid @enderror" required>
                                    <option value="Tersedia" {{ old('status') == 'Tersedia' ? 'selected' : '' }}>Tersedia
                                    </option>
                                    <option value="Disewa" {{ old('status') == 'Disewa' ? 'selected' : '' }}>Disewa
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="description" class="form-label">
                                    <i class="fas fa-align-left" style="color: #DC143C;"></i> Deskripsi
                                </label>
                                <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                                    rows="3" placeholder="Deskripsi mobil...">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- TOMBOL -->
                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Simpan Mobil
                        </button>
                        <a href="{{ route('admin.cars.index') }}" class="btn-back-form">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
