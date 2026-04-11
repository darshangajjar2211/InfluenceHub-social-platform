<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - InfluenceHub</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f8fbff;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 0;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.05) 0%, rgba(236, 72, 153, 0.05) 100%);
        }
        .card-custom {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.05);
            padding: 3rem;
            max-width: 500px;
            width: 100%;
            background-color: #ffffff;
            position: relative;
            overflow: hidden;
        }
        .icon-circle {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.1) 0%, rgba(236, 72, 153, 0.1) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: #4f46e5;
            font-size: 2.5rem;
        }
        .form-control {
            border-radius: 12px;
            padding: 0.85rem 1rem;
            border-color: #e2e8f0;
            background-color: #f8fafc;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(79, 70, 229, 0.25);
            border-color: #4f46e5;
            background-color: #ffffff;
        }
        .btn-brand {
            background: linear-gradient(to right, #4f46e5, #ec4899);
            border: none;
            color: #ffffff;
            font-weight: 600;
            padding: 0.85rem;
            border-radius: 12px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.3);
        }
        .btn-brand:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(79, 70, 229, 0.4);
            color: white;
        }
        .back-link {
            color: #64748b;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        .back-link:hover {
            color: #4f46e5;
        }
    </style>
</head>
<body>

    <div class="container auth-wrapper">
        <div class="card-custom">
            
            <a href="{{ route('website.home') }}" class="position-absolute top-0 start-0 m-4 text-decoration-none" style="color:#cbd5e1;">
                <i class="fa-solid fa-bolt fs-4"></i>
            </a>

            <div class="text-center">
                <div class="icon-circle">
                    <i class="fa-solid fa-key"></i>
                </div>
                <h2 class="fw-bold mb-2 text-dark">Forgot Password?</h2>
                <p class="text-secondary mb-4">No worries! Enter your email address and we will send you a link to reset your password.</p>
            </div>

            <form action="#" method="POST" class="needs-validation" novalidate>
                <div class="mb-4">
                    <label for="email" class="form-label fw-semibold text-secondary">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com" required>
                    <div class="invalid-feedback">Please enter a valid email address.</div>
                </div>

                <div class="d-grid mb-4">
                    <button type="submit" class="btn btn-brand">Send Reset Link</button>
                </div>

                <div class="text-center">
                    <a href="{{ route('login') }}" class="back-link">
                        <i class="fa-solid fa-arrow-left me-2"></i>Back to login
                    </a>
                </div>
            </form>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // form logic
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
