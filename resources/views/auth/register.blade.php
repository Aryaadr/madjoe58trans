<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register - Rental Mobil</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        /* ============================================
           REGISTER - PUTIH + MERAH
           ============================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #FFFFFF;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333333;
        }

        .register-container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }

        .register-card {
            background: #FFFFFF;
            border-radius: 20px;
            padding: 45px 40px;
            border: 1px solid #E0E0E0;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.06);
            position: relative;
            overflow: hidden;
        }

        .register-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #8B0000, #DC143C);
        }

        .navbar-logo {
            max-width: auto;
            height: 50px;
            object-fit: contain;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }

        @keyframes floatIcon {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        .register-card .logo h2 {
            font-weight: 700;
            color: #333333;
            font-size: 1.8rem;
        }

        .register-card .logo h2 span {
            color: #DC143C;
        }

        .register-card .logo p {
            color: #888888;
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .register-card h3 {
            font-weight: 600;
            color: #333333;
            text-align: center;
            margin-bottom: 30px;
            font-size: 1.5rem;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-weight: 500;
            font-size: 0.85rem;
            color: #333333;
            margin-bottom: 8px;
        }

        .form-group .input-group {
            background: #F8F9FA;
            border-radius: 10px;
            border: 2px solid #E0E0E0;
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .form-group .input-group:focus-within {
            border-color: #DC143C;
            box-shadow: 0 0 0 3px rgba(220, 20, 60, 0.08);
        }

        .form-group .input-group-text {
            background: transparent;
            border: none;
            color: #888888;
            padding: 12px 15px;
        }

        .form-group .form-control {
            background: transparent;
            border: none;
            color: #333333;
            padding: 12px 15px 12px 0;
            font-size: 0.95rem;
        }

        .form-group .form-control:focus {
            outline: none;
            box-shadow: none;
            background: transparent;
        }

        .form-group .form-control::placeholder {
            color: #AAAAAA;
        }

        .form-group .form-control.is-invalid {
            background: transparent;
        }

        .invalid-feedback {
            color: #dc3545;
            font-size: 0.8rem;
            margin-top: 5px;
        }

        .btn-register {
            background: linear-gradient(135deg, #8B0000, #DC143C);
            color: #FFFFFF;
            border: none;
            padding: 14px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            width: 100%;
            transition: all 0.3s ease;
            letter-spacing: 1px;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(220, 20, 60, 0.2);
        }

        .btn-register:hover {
            background: #6b0000;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(220, 20, 60, 0.3);
            color: #FFFFFF;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9rem;
            color: #888888;
        }

        .login-link a {
            color: #DC143C;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .login-link a:hover {
            color: #6b0000;
            text-decoration: underline;
        }

        .alert-danger-custom {
            background: #F8D7DA;
            border: 1px solid #DC3545;
            color: #721C24;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        .alert-danger-custom i {
            margin-right: 8px;
            color: #DC3545;
        }

        .alert-success-custom {
            background: #D4EDDA;
            border: 1px solid #28A745;
            color: #155724;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        .alert-success-custom i {
            margin-right: 8px;
            color: #28A745;
        }

        @media (max-width: 480px) {
            .register-card {
                padding: 30px 20px;
            }
            .register-card .logo .icon {
                font-size: 2.5rem;
            }
            .register-card .logo h2 {
                font-size: 1.3rem;
            }
            .register-card h3 {
                font-size: 1.2rem;
            }
            .form-group .form-control {
                font-size: 0.85rem;
                padding: 10px 12px 10px 0;
            }
            .btn-register {
                font-size: 0.9rem;
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <!-- Logo -->
            <div class="logo">
                <img src="{{ asset('images/logo-nav.png') }}" alt="logo" class="navbar-logo">
                <h2>CV.MADJOE<span>58</span>TRANS</h2>
                <p>Sewa Mobil Mudah & Nyaman</p>
            </div>
            
            <h3>Sign Up</h3>
            
            <!-- Success Message -->
            @if(session('success'))
                <div class="alert alert-success-custom alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Error Messages -->
            @if($errors->any())
                <div class="alert alert-danger-custom alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle"></i> 
                    @foreach($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <div class="form-group">
                    <label><i class="fas fa-user" style="color: #DC143C;"></i> Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Username" value="{{ old('name') }}" required>
                    </div>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-envelope" style="color: #DC143C;"></i> Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" value="{{ old('email') }}" required>
                    </div>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-phone" style="color: #DC143C;"></i> Mobile Number</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                        <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="Mobile Number" value="{{ old('phone') }}">
                    </div>
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-lock" style="color: #DC143C;"></i> Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" required>
                    </div>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-check-circle" style="color: #DC143C;"></i> Confirm Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Password" required>
                    </div>
                </div>
                
                <button type="submit" class="btn-register">
                    <i class="fas fa-user-plus"></i> SIGN UP
                </button>
            </form>
            
            <div class="login-link">
                Already Have Account? <a href="{{ route('login') }}">Login Here</a>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>