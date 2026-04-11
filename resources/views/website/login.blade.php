<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Influencer Marketplace</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 0;
        }
        .card-custom {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            background-color: #ffffff;
        }
        .btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 0.8rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(118, 75, 162, 0.4);
            color: white;
        }
        .form-control, .input-group-text {
            border-radius: 8px;
            padding: 0.75rem 1rem;
        }
        .input-group-text {
            background-color: transparent;
            border-right: none;
            color: #6c757d;
        }
        .form-control {
            border-left: none;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #ced4da;
        }
        .input-group:focus-within {
            box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
            border-radius: 8px;
        }
        .input-group:focus-within .form-control, 
        .input-group:focus-within .input-group-text {
            border-color: #764ba2;
        }
        .password-toggle {
            cursor: pointer;
            z-index: 10;
        }
        .left-panel {
            background: linear-gradient(135deg, rgba(102,126,234,0.95) 0%, rgba(118,75,162,0.95) 100%), url('https://images.unsplash.com/photo-1557804506-669a67965ba0?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80') center/cover;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem;
        }
    </style>
</head>
<body>

    <div class="container auth-wrapper">
        <div class="row w-100 justify-content-center">
            <div class="col-md-10 col-lg-8 col-xl-9">
                <div class="card card-custom">
                    <div class="row g-0">
                        <!-- Left Panel -->
                        <div class="col-md-5 left-panel d-none d-md-flex">
                            <h2 class="fw-bold mb-3">Welcome Back!</h2>
                            <p class="lead">Sign in to connect with top brands and influencers in the marketplace.</p>
                            <div class="mt-4">
                                <a href="javascript:history.back()" class="btn btn-outline-light rounded-pill px-4">
                                    <i class="fa-solid fa-arrow-left me-2"></i> Go Back
                                </a>
                            </div>
                        </div>

                        <!-- Right Form Panel -->
                        <div class="col-md-7 p-4 p-md-5">
                            <div class="text-center mb-4 d-md-none">
                                <h3 class="fw-bold text-primary">Welcome Back!</h3>
                            </div>
                            
                            <h4 class="fw-bold mb-4 text-dark">Account Login</h4>
                            
                            <form action="{{ route('login') }}" method="POST" class="needs-validation" novalidate>
                                @csrf

                                @error('email')
                                <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                                    <div>{{ $message }}</div>
                                </div>
                                @enderror
                                
                                <!-- Email Field -->
                                <div class="mb-4">
                                    <label for="email" class="form-label fw-semibold">Email address</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fa-regular fa-envelope"></i></span>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="name@example.com" required>
                                        <div class="invalid-feedback">
                                            Please provide a valid email.
                                        </div>
                                    </div>
                                </div>

                                <!-- Password Field -->
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between">
                                        <label for="password" class="form-label fw-semibold">Password</label>
                                        <a href="{{ route('password.request') }}" class="text-decoration-none text-muted small">Forgot password?</a>
                                    </div>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" placeholder="••••••••" required>
                                        <span class="input-group-text password-toggle" onclick="togglePassword('password', 'eye-icon-pass')">
                                            <i class="fa-regular fa-eye" id="eye-icon-pass"></i>
                                        </span>
                                        <div class="invalid-feedback">
                                            Please enter your password.
                                        </div>
                                    </div>
                                </div>

                                <!-- Remember Me -->
                                <div class="mb-4 form-check">
                                    <input type="checkbox" name="rememberMe" class="form-check-input" id="rememberMe">
                                    <label class="form-check-label text-muted" for="rememberMe">Remember me</label>
                                </div>

                                <!-- Submit Button -->
                                <div class="d-grid mb-4">
                                    <button type="submit" class="btn btn-custom btn-lg">
                                        <i class="fa-solid fa-right-to-bracket me-2"></i> Login
                                    </button>
                                </div>

                                <!-- Registration Link -->
                                <div class="text-center">
                                    <p class="text-muted mb-0">Don't have an account? 
                                        <a href="{{ route('register') }}" class="text-decoration-none fw-bold" style="color: #764ba2;">Register here</a>
                                    </p>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Scripts -->
    <script>
        // Toggle Password Visibility
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const eyeIcon = document.getElementById(iconId);
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }

        // Bootstrap basic validation
        (() => {
            'use strict'
            const forms = document.querySelectorAll('.needs-validation')
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>
</body>
</html>
