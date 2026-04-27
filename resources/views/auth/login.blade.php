<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Login | DASUTRANSCO HRMIS</title>

    <!-- PWA Setup -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#1b4332">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.jpg') }}">
    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        .bg-image {
            position: absolute;
            top: -15px;
            left: -15px;
            width: calc(100% + 30px);
            height: calc(100vh + 30px);
            background: url('{{ asset("images/bus_bg.jpg") }}') no-repeat center center;
            background-size: cover;
            filter: blur(8px);
            z-index: -2;
            transform: scale(1.05); /* Prevent blurry edges from showing */
        }
        .bg-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            background: rgba(8, 28, 21, 0.5); /* Dark green overlay */
            z-index: -1;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 30px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.4), inset 0 2px 0 rgba(255, 255, 255, 0.8);
            width: 100%;
            max-width: 450px;
            padding: 50px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            z-index: 10;
        }
        .form-control {
            border-radius: 12px;
            padding: 12px 20px;
            border: 1px solid #e0e0e0;
            background: #f8f9fa;
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: #2d6a4f;
            background: #ffffff;
        }
        .input-group {
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
            border-radius: 12px;
        }
        .input-group:focus-within {
            box-shadow: 0 0 0 0.25rem rgba(45, 106, 79, 0.25);
        }
        .input-group:focus-within .form-control,
        .input-group:focus-within .btn {
            border-color: #2d6a4f !important;
        }
        .input-group .btn {
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }
        .btn-primary {
            background: #2d6a4f;
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        .btn-primary:hover {
            background: #1b4332;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(45, 106, 79, 0.3);
        }
        .btn-primary::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.3) 50%, rgba(255,255,255,0) 100%);
            transform: skewX(-25deg);
            animation: move-shine 4s infinite;
            animation-delay: 1.5s;
        }
        .logo-container {
            position: relative;
            width: 100px;
            height: 100px;
            margin: 0 auto 20px;
            overflow: hidden;
            border-radius: 50%;
            border: 4px solid white;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .shining-text {
            position: relative;
            color: #1b4332;
            font-weight: 800;
            letter-spacing: 2px;
            background: linear-gradient(to right, #1b4332 20%, #40916c 40%, #74c69d 60%, #1b4332 80%);
            background-size: 200% auto;
            color: #000;
            background-clip: text;
            text-fill-color: transparent;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shine 3s linear infinite;
        }
        @keyframes shine {
            to {
                background-position: 200% center;
            }
        }
        .glass-shine {
            position: absolute;
            top: 0;
            left: -100%;
            width: 50%;
            height: 100%;
            background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.3) 50%, rgba(255,255,255,0) 100%);
            transform: skewX(-25deg);
            animation: move-shine 3s infinite;
        }
        @keyframes move-shine {
            from { left: -100%; }
            to { left: 200%; }
        }
    </style>
</head>
<body>
    <div class="bg-image"></div>
    <div class="bg-overlay"></div>

    <div class="login-card">
        <div class="text-center">
            <div class="logo-container">
                <img src="{{ asset('images/logo.jpg') }}" alt="HRMIS Logo" class="w-100 h-100" style="object-fit: cover;">
                <div class="glass-shine"></div>
            </div>
            <h2 class="shining-text mb-1">HRMIS</h2>
            <p class="text-muted small mb-4 fw-bold">Davao del Sur Transport Cooperative</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger border-0 small rounded-3 mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="/login" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label text-muted small fw-bold">USERNAME</label>
                <input type="text" name="username" class="form-control" placeholder="Enter your username" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label text-muted small fw-bold">PASSWORD</label>
                <div class="input-group">
                    <input type="password" name="password" id="passwordField" class="form-control border-end-0" placeholder="••••••••" required>
                    <button class="btn btn-outline-secondary bg-light border-start-0" type="button" id="togglePassword" style="border-color: #e0e0e0; border-top-right-radius: 12px; border-bottom-right-radius: 12px;">
                        <i class="bi bi-eye-slash text-muted" id="toggleIcon"></i>
                    </button>
                </div>
            </div>
            
            <div class="form-check mb-4">
                <input class="form-check-input shadow-none" type="checkbox" name="remember" id="rememberMe" value="1" style="border-color: #2d6a4f;">
                <label class="form-check-label small text-muted" for="rememberMe" style="cursor:pointer;">
                    Remember me
                </label>
            </div>

            <button type="submit" class="btn btn-primary w-100">LOG IN</button>
        </form>
    </div>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <script>
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordField = document.getElementById('passwordField');
            const toggleIcon = document.getElementById('toggleIcon');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            }
        });
    </script>

    <!-- PWA Service Worker Registration -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').then(registration => {
                    console.log('PWA ServiceWorker registered successfully.');
                }).catch(err => {
                    console.log('PWA ServiceWorker registration failed: ', err);
                });
            });
        }
    </script>
</body>
</html>
