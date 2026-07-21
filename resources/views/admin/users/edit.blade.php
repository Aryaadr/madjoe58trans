@extends('layouts.app')

@section('title', 'Edit User - Admin')

@section('content')
<style>
    .admin-section {
        background: #0a0a0f;
        min-height: 80vh;
        padding: 30px 0;
    }

    .admin-header {
        margin-bottom: 25px;
    }

    .admin-header h2 {
        color: #FFFFFF;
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
        color: #AAAAAA;
        font-size: 0.95rem;
        margin-top: 5px;
    }

    .form-card {
        background: #12121a;
        border: 1px solid rgba(220, 20, 60, 0.2);
        border-radius: 12px;
        padding: 30px;
    }

    .form-card .form-label {
        color: rgba(255, 255, 255, 0.8);
        font-weight: 600;
    }

    .form-card .form-control {
        background: #1a1a24;
        border: 1px solid rgba(220, 20, 60, 0.15);
        color: #fff;
        border-radius: 8px;
        padding: 10px 15px;
        transition: all 0.3s ease;
    }

    .form-card .form-control:focus {
        border-color: #DC143C;
        box-shadow: 0 0 0 3px rgba(220, 20, 60, 0.15);
        outline: none;
    }

    .form-card .form-control::placeholder {
        color: rgba(255, 255, 255, 0.3);
    }

    .form-card .form-select {
        background: #1a1a24;
        border: 1px solid rgba(220, 20, 60, 0.15);
        color: #fff;
        border-radius: 8px;
        padding: 10px 15px;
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

    .btn-submit {
        background: linear-gradient(135deg, #8B0000, #DC143C);
        color: #FFFFFF;
        border: none;
        padding: 10px 30px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-submit:hover {
        background: #6b0000;
        color: #FFFFFF;
        transform: translateY(-2px);
    }

    .btn-back {
        background: transparent;
        color: #DC143C;
        border: 1px solid #DC143C;
        padding: 10px 30px;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .btn-back:hover {
        background: rgba(220, 20, 60, 0.1);
        color: #DC143C;
    }

    .alert-success-custom {
        background: rgba(0, 255, 0, 0.1);
        border: 1px solid rgba(0, 255, 0, 0.2);
        color: #00FF00;
        border-radius: 8px;
        padding: 15px 20px;
        margin-bottom: 20px;
    }

    .alert-danger-custom {
        background: rgba(255, 0, 0, 0.1);
        border: 1px solid rgba(255, 0, 0, 0.2);
        color: #FF4444;
        border-radius: 8px;
        padding: 15px 20px;
        margin-bottom: 20px;
    }

    .badge-role {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        display: inline-block;
    }

    .badge-admin {
        background: rgba(220, 20, 60, 0.2);
        color: #DC143C;
        border: 1px solid rgba(220, 20, 60, 0.3);
    }

    .badge-user {
        background: rgba(23, 162, 184, 0.2);
        color: #17a2b8;
        border: 1px solid rgba(23, 162, 184, 0.3);
    }

    @media (max-width: 768px) {
        .admin-header h2 { font-size: 1.3rem; }
        .form-card { padding: 20px; }
        .btn-submit, .btn-back { width: 100%; text-align: center; }
        .d-flex.gap-2 { flex-direction: column; }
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
                        <i class="fas fa-user-edit"></i> Edit <span>User</span>
                    </h2>
                    <p>Edit data user: <strong style="color: #DC143C;">{{ $user->name }}</strong></p>
                </div>
                <a href="{{ route('admin.users.index') }}" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <!-- ============================================
             FORM
             ============================================ -->
        <div class="form-card">
            @if(session('success'))
                <div class="alert alert-success-custom alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger-custom alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-user" style="color: #DC143C;"></i> Nama Lengkap
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope" style="color: #DC143C;"></i> Email
                                <span class="text-danger">*</span>
                            </label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="phone" class="form-label">
                                <i class="fas fa-phone" style="color: #DC143C;"></i> No. Telepon
                            </label>
                            <input type="text" name="phone" id="phone" class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="role" class="form-label">
                                <i class="fas fa-user-tag" style="color: #DC143C;"></i> Role
                                <span class="text-danger">*</span>
                            </label>
                            <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="address" class="form-label">
                                <i class="fas fa-map-marker-alt" style="color: #DC143C;"></i> Alamat
                            </label>
                            <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror"
                                      rows="3" placeholder="Jl. ...">{{ old('address', $user->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Info User -->
                <div class="mt-3" style="background: #1a1a24; padding: 15px; border-radius: 8px; border: 1px solid rgba(220,20,60,0.1);">
                    <div class="row">
                        <div class="col-md-6">
                            <small style="color: #888888;">
                                <i class="fas fa-id-badge"></i> ID User: #{{ $user->id }}
                            </small>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <small style="color: #888888;">
                                <i class="fas fa-calendar-alt"></i> Bergabung: {{ $user->created_at->format('d F Y') }}
                            </small>
                        </div>
                    </div>
                    <div class="mt-2">
                        <small style="color: #888888;">
                            <i class="fas fa-circle" style="color: {{ $user->role == 'admin' ? '#DC143C' : '#17a2b8' }};"></i>
                            Role: 
                            <span class="badge-role {{ $user->role == 'admin' ? 'badge-admin' : 'badge-user' }}">
                                {{ ucfirst($user->role ?? 'User') }}
                            </span>
                        </small>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn-back">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection