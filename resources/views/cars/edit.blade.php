@extends('layouts.app')

@section('title', 'Edit Mobil - Admin')

@section('content')
<style>
    :root {
        --primary-color: #8B0000;
        --primary-light: #DC143C;
        --primary-gradient: linear-gradient(135deg, #8B0000, #DC143C);
    }

    .admin-section {
        background: #0a0a0f;
        min-height: 80vh;
        padding: 30px 0;
    }

    .admin-header {
        padding: 20px 0;
        margin-bottom: 30px;
        border-bottom: 1px solid rgba(220, 20, 60, 0.2);
    }

    .admin-header h2 {
        color: #DC143C;
        font-weight: 700;
    }

    .admin-header h2 span {
        color: #8B0000;
    }

    .admin-header p {
        color: rgba(255, 255, 255, 0.5);
    }

    .form-card {
        background: #12121a;
        border: 1px solid rgba(220, 20, 60, 0.15);
        border-radius: 15px;
        padding: 30px;
    }

    .form-card .form-label {
        color: rgba(255, 255, 255, 0.8);
        font-weight: 600;
    }

    .form-card .form-label .text-danger {
        color: #DC143C !important;
    }

    .form-card .form-control {
        background: #1a1a24;
        border: 1px solid rgba(220, 20, 60, 0.15);
        color: #fff;
        border-radius: 10px;
        padding: 12px 15px;
        transition: all 0.3s ease;
    }

    .form-card .form-control:focus {
        background: #1a1a24;
        border-color: #DC143C;
        box-shadow: 0 0 0 3px rgba(220, 20, 60, 0.15);
        color: #fff;
        outline: none;
    }

    .form-card .form-control::placeholder {
        color: rgba(255, 255, 255, 0.3);
    }

    .form-card .form-control.is-invalid {
        border-color: #dc3545;
    }

    .form-card .invalid-feedback {
        color: #ff6b6b;
        font-size: 0.85rem;
    }

    .form-card .form-select {
        background: #1a1a24;
        border: 1px solid rgba(220, 20, 60, 0.15);
        color: #fff;
        border-radius: 10px;
        padding: 12px 15px;
    }

    .form-card .form-select:focus {
        border-color: #DC143C;
        box-shadow: 0 0 0 3px rgba(220, 20, 60, 0.15);
        outline: none;
    }

    .form-card .form-select option {
        background: #1a1a24;
        color: #fff;
    }

    .form-card textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    .btn-submit {
        background: var(--primary-gradient);
        color: #fff;
        border: none;
        padding: 12px 35px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-submit:hover {
        background: #6b0000;
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(139, 0, 0, 0.3);
        color: #fff;
    }

    .btn-back {
        background: transparent;
        color: #DC143C;
        border: 1px solid #DC143C;
        padding: 12px 35px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-back:hover {
        background: rgba(220, 20, 60, 0.1);
        color: #DC143C;
    }

    .alert-danger-custom {
        background: rgba(139, 0, 0, 0.2);
        border: 1px solid rgba(220, 20, 60, 0.3);
        color: #ff6b6b;
        border-radius: 10px;
        padding: 15px 20px;
    }

    .alert-success-custom {
        background: rgba(0, 139, 0, 0.2);
        border: 1px solid rgba(0, 220, 60, 0.3);
        color: #44ff44;
        border-radius: 10px;
        padding: 15px 20px;
    }

    .info-box {
        background: #1a1a24;
        border: 1px solid rgba(220, 20, 60, 0.1);
        border-radius: 10px;
        padding: 15px 20px;
        margin-bottom: 20px;
    }

    .info-box .label {
        color: rgba(255, 255, 255, 0.4);
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .info-box .value {
        color: #DC143C;
        font-size: 1.2rem;
        font-weight: 700;
        margin-top: 5px;
    }

    @media (max-width: 768px) {
        .admin-header h2 {
            font-size: 1.5rem;
        }
        .form-card {
            padding: 20px;
        }
        .btn-submit, .btn-back {
            width: 100%;
            text-align: center;
        }
        .d-flex.gap-2 {
            flex-direction: column;
        }
    }
</style>

<section class="admin-section">
    <div class="container">
        <!-- Header -->
        <div class="admin-header">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h2>Edit <span>Mobil</span></h2>
                    <p>Edit data mobil: {{ $car->name }}</p>
                </div>
                <a href="{{ route('admin.cars.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="form-card">
            @if(session('success'))
                <div class="alert alert-success-custom alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger-custom alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle"></i>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Info Mobil -->
            <div class="info-box">
                <div class="label"><i class="fas fa-car" style="color: #DC143C;"></i> ID Mobil</div>
                <div class="value">#{{ $car->id }} - {{ $car->name }}</div>
            </div>

            <form action="{{ route('admin.cars.update', $car) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-car" style="color: #DC143C;"></i> Nama Mobil
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Contoh: Toyota Avanza" value="{{ old('name', $car->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="brand" class="form-label">
                                <i class="fas fa-tag" style="color: #DC143C;"></i> Brand / Merek
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="brand" id="brand" class="form-control @error('brand') is-invalid @enderror"
                                   placeholder="Contoh: Toyota" value="{{ old('brand', $car->brand) }}" required>
                            @error('brand')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="year" class="form-label">
                                <i class="fas fa-calendar" style="color: #DC143C;"></i> Tahun
                                <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="year" id="year" class="form-control @error('year') is-invalid @enderror"
                                   placeholder="2024" value="{{ old('year', $car->year) }}" required>
                            @error('year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="plate_number" class="form-label">
                                <i class="fas fa-id-card" style="color: #DC143C;"></i> Plat Nomor
                            </label>
                            <input type="text" name="plate_number" id="plate_number" class="form-control @error('plate_number') is-invalid @enderror"
                                   placeholder="B 1234 ABC" value="{{ old('plate_number', $car->plate_number) }}">
                            @error('plate_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="seats" class="form-label">
                                <i class="fas fa-chair" style="color: #DC143C;"></i> Jumlah Kursi
                                <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="seats" id="seats" class="form-control @error('seats') is-invalid @enderror"
                                   placeholder="5" value="{{ old('seats', $car->seats) }}" required>
                            @error('seats')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="transmission" class="form-label">
                                <i class="fas fa-cog" style="color: #DC143C;"></i> Transmisi
                                <span class="text-danger">*</span>
                            </label>
                            <select name="transmission" id="transmission" class="form-select @error('transmission') is-invalid @enderror" required>
                                <option value="">Pilih Transmisi</option>
                                <option value="Manual" {{ old('transmission', $car->transmission) == 'Manual' ? 'selected' : '' }}>Manual</option>
                                <option value="Automatic" {{ old('transmission', $car->transmission) == 'Automatic' ? 'selected' : '' }}>Automatic</option>
                            </select>
                            @error('transmission')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="price_per_day" class="form-label">
                                <i class="fas fa-money-bill-wave" style="color: #DC143C;"></i> Harga / Hari
                                <span class="text-danger">*</span>
                            </label>
                            <input type="number" name="price_per_day" id="price_per_day" class="form-control @error('price_per_day') is-invalid @enderror"
                                   placeholder="350000" value="{{ old('price_per_day', $car->price_per_day) }}" required>
                            @error('price_per_day')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="status" class="form-label">
                                <i class="fas fa-circle" style="color: #DC143C;"></i> Status
                                <span class="text-danger">*</span>
                            </label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="Tersedia" {{ old('status', $car->status) == 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="Disewa" {{ old('status', $car->status) == 'Disewa' ? 'selected' : '' }}>Disewa</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="description" class="form-label">
                                <i class="fas fa-align-left" style="color: #DC143C;"></i> Deskripsi
                            </label>
                            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Deskripsi mobil...">{{ old('description', $car->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Update Mobil
                    </button>
                    <a href="{{ route('admin.cars.index') }}" class="btn-back">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection