@extends('layouts.app')

@section('title', 'Edit Profil - Rental Mobil')

@section('content')
<style>
    .edit-profile-section {
        background: #FFFFFF;
        min-height: 80vh;
        padding: 60px 0;
    }

    .edit-profile-card {
        background: #FFFFFF;
        border-radius: 20px;
        border: 1px solid #E0E0E0;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .edit-profile-card .card-header {
        background: linear-gradient(135deg, #8B0000, #DC143C);
        padding: 20px 30px;
        border-bottom: none;
    }

    .edit-profile-card .card-header h4 {
        color: #FFFFFF;
        font-weight: 700;
        margin: 0;
    }

    .edit-profile-card .card-header i {
        margin-right: 10px;
    }

    .edit-profile-card .card-body {
        padding: 30px;
    }

    .edit-profile-card .form-label {
        color: #333333;
        font-weight: 600;
    }

    .edit-profile-card .form-label .text-danger {
        color: #DC143C !important;
    }

    .edit-profile-card .form-control {
        background: #FFFFFF;
        border: 2px solid #E0E0E0;
        color: #333333;
        border-radius: 10px;
        padding: 12px 15px;
        transition: all 0.3s ease;
    }

    .edit-profile-card .form-control:focus {
        border-color: #DC143C;
        box-shadow: 0 0 0 3px rgba(220, 20, 60, 0.08);
        outline: none;
    }

    .edit-profile-card .form-control::placeholder {
        color: #AAAAAA;
    }

    .edit-profile-card .form-control.is-invalid {
        border-color: #dc3545;
    }

    .edit-profile-card .invalid-feedback {
        color: #dc3545;
        font-size: 0.85rem;
    }

    .edit-profile-card textarea.form-control {
        min-height: 100px;
        resize: vertical;
    }

    .btn-save {
        background: linear-gradient(135deg, #8B0000, #DC143C);
        color: #FFFFFF;
        border: none;
        padding: 12px 35px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-save:hover {
        background: #6b0000;
        color: #FFFFFF;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(220, 20, 60, 0.25);
    }

    .btn-back {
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

    .btn-back:hover {
        background: rgba(220, 20, 60, 0.05);
        color: #DC143C;
    }

    .btn-delete {
        background: #8B0000;
        color: #FFFFFF;
        border: none;
        padding: 10px 30px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-delete:hover {
        background: #6b0000;
        color: #FFFFFF;
        transform: translateY(-2px);
    }

    .alert-success-custom {
        background: rgba(40, 167, 69, 0.08);
        border: 1px solid #28a745;
        color: #28a745;
        border-radius: 10px;
        padding: 15px 20px;
    }

    .alert-danger-custom {
        background: rgba(220, 53, 69, 0.08);
        border: 1px solid #dc3545;
        color: #dc3545;
        border-radius: 10px;
        padding: 15px 20px;
    }

    .section-divider {
        border-color: #E0E0E0;
        margin: 30px 0;
    }

    .modal-content-custom {
        background: #FFFFFF;
        border: 1px solid #E0E0E0;
        border-radius: 20px;
    }

    .modal-content-custom .modal-header {
        border-bottom: 1px solid #E0E0E0;
        padding: 20px 25px;
    }

    .modal-content-custom .modal-header h5 {
        color: #8B0000;
        font-weight: 700;
    }

    .modal-content-custom .modal-body {
        padding: 25px;
    }

    .modal-content-custom .modal-footer {
        border-top: 1px solid #E0E0E0;
        padding: 15px 25px;
    }

    .btn-modal-cancel {
        background: #E0E0E0;
        color: #333333;
        border: none;
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 600;
    }

    .btn-modal-cancel:hover {
        background: #CCCCCC;
        color: #333333;
    }

    .btn-modal-delete {
        background: #8B0000;
        color: #FFFFFF;
        border: none;
        padding: 10px 25px;
        border-radius: 50px;
        font-weight: 600;
    }

    .btn-modal-delete:hover {
        background: #6b0000;
        color: #FFFFFF;
    }

    @media (max-width: 768px) {
        .edit-profile-card .card-header {
            padding: 15px 20px;
        }
        .edit-profile-card .card-header h4 {
            font-size: 1.1rem;
        }
        .edit-profile-card .card-body {
            padding: 20px;
        }
        .btn-save, .btn-back {
            padding: 10px 25px;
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

<section class="edit-profile-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="edit-profile-card">
                    <!-- Header -->
                    <div class="card-header">
                        <h4><i class="fas fa-user-edit"></i> Edit Profil</h4>
                    </div>

                    <!-- Body -->
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success-custom alert-dismissible fade show">
                                <i class="fas fa-check-circle"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger-custom alert-dismissible fade show">
                                <strong><i class="fas fa-exclamation-triangle"></i> Ada kesalahan:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    <i class="fas fa-user" style="color: #DC143C;"></i> Nama Lengkap
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="name" id="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', Auth::user()->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope" style="color: #DC143C;"></i> Email
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="email" name="email" id="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', Auth::user()->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="phone" class="form-label">
                                    <i class="fas fa-phone" style="color: #DC143C;"></i> No. Telepon
                                </label>
                                <input type="text" name="phone" id="phone"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       value="{{ old('phone', Auth::user()->phone) }}" placeholder="08xxxxxxxxxx">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="address" class="form-label">
                                    <i class="fas fa-map-marker-alt" style="color: #DC143C;"></i> Alamat
                                </label>
                                <textarea name="address" id="address"
                                          class="form-control @error('address') is-invalid @enderror"
                                          rows="3" placeholder="Jl. ...">{{ old('address', Auth::user()->address) }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr class="section-divider">

                            <h5 style="color: #DC143C; font-weight: 700;">
                                <i class="fas fa-key"></i> Ganti Password
                            </h5>
                            <p style="color: #888888; font-size: 0.9rem;">Kosongkan jika tidak ingin mengganti password</p>

                            <div class="mb-3">
                                <label for="current_password" class="form-label">
                                    <i class="fas fa-lock" style="color: #DC143C;"></i> Password Saat Ini
                                </label>
                                <input type="password" name="current_password" id="current_password"
                                       class="form-control @error('current_password') is-invalid @enderror"
                                       placeholder="Masukkan password saat ini">
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock" style="color: #DC143C;"></i> Password Baru
                                </label>
                                <input type="password" name="password" id="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Minimal 8 karakter">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password_confirmation" class="form-label">
                                    <i class="fas fa-check-circle" style="color: #DC143C;"></i> Konfirmasi Password Baru
                                </label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                       class="form-control" placeholder="Ulangi password baru">
                            </div>

                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" class="btn-save">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                                <a href="{{ route('profile.index') }}" class="btn-back">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
                            </div>
                        </form>

                        <hr class="section-divider">

                        <!-- Delete Account -->
                        <div class="mt-3">
                            <h5 style="color: #8B0000; font-weight: 700;">
                                <i class="fas fa-trash-alt"></i> Hapus Akun
                            </h5>
                            <p style="color: #888888; font-size: 0.9rem;">
                                Setelah akun dihapus, semua data Anda akan hilang secara permanen.
                            </p>
                            <button type="button" class="btn-delete" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                <i class="fas fa-trash"></i> Hapus Akun
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content modal-content-custom">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle" style="color: #8B0000;"></i> Konfirmasi Hapus Akun
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')
                <div class="modal-body">
                    <p style="color: #333333;">Apakah Anda yakin ingin menghapus akun ini?</p>
                    <p style="color: #8B0000; font-weight: 600;">Tindakan ini tidak dapat dibatalkan!</p>
                    <div class="mb-3">
                        <label for="password" class="form-label" style="color: #333333; font-weight: 600;">
                            <i class="fas fa-lock" style="color: #DC143C;"></i> Masukkan Password
                        </label>
                        <input type="password" name="password" id="password"
                               class="form-control"
                               style="border: 2px solid #E0E0E0; border-radius: 10px; padding: 12px 15px;"
                               placeholder="Password" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn-modal-delete">
                        <i class="fas fa-trash"></i> Hapus Akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection