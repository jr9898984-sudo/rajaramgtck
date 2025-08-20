<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | {{ env('APP_NAME') }}</title>
    <link href="https://fonts.googleapis.com/css?family=Roboto:400,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(120deg, #1e3c72 0%, #2a5298 100%);
            font-family: 'Roboto', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-container {
            display: flex;
            width: 900px;
            max-width: 98vw;
            min-height: 500px;
            background: rgba(255,255,255,0.97);
            border-radius: 18px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.2);
            overflow: hidden;
        }
        .welcome-section {
            background: linear-gradient(120deg, #1e3c72 0%, #2a5298 100%);
            color: #fff;
            flex: 1.2;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 2rem;
        }
        .login-card {
            flex: 1;
            background: transparent;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2.5rem 2rem;
        }
        .login-card .logo {
            display: block;
            margin: 0 auto 2rem auto;
            width: 50%;
            max-width: 320px;
            height: auto;
        }
        .login-card h2 {
            text-align: center;
            margin-bottom: 1.5rem;
            color: #1e3c72;
            font-weight: 700;
        }
        .form-control:focus {
            border-color: #2a5298;
            box-shadow: 0 0 0 0.2rem rgba(42,82,152,.15);
        }
        .btn-primary {
            background: #2a5298;
            border: none;
            font-weight: 600;
        }
        .btn-primary:hover {
            background: #1e3c72;
        }
        @media (max-width: 900px) {
            .login-container {
                flex-direction: column;
                min-height: unset;
            }
            .welcome-section, .login-card {
                flex: unset;
                width: 100%;
                min-height: 220px;
            }
            .welcome-section {
                border-radius: 18px 18px 0 0;
            }
            .login-card {
                border-radius: 0 0 18px 18px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="welcome-section" style="display: flex; align-items: center; justify-content: center;">
            <!-- Logo SVG with animated tick -->
            <svg id="logo-anim" width="180" height="180" viewBox="0 0 180 180" fill="none" xmlns="http://www.w3.org/2000/svg"></svg>
                <rect x="10" y="10" width="160" height="160" rx="30" fill="#fff" stroke="#33CC33" stroke-width="8"/>
                <path id="tick-anim" d="M55 100 L85 130 L135 60" stroke="#33CC33" stroke-width="10" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
            </svg>
        </div>
        <div class="login-card">
            <img src="/assets/img/logo.svg" alt="Logo" class="logo">
            <h2>Forgot Password</h2>
            @if (session('status'))
                <div class="alert alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif
            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-3 position-relative">
                    <label for="email" class="form-label">Email address</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary w-100">Send Password Reset Link</button>
            </form>
        </div>
    </div>
    <script>
        // Tick animation for logo, slower and repeats every 15s
        function animateTick() {
            var tick = document.getElementById('tick-anim');
            if (tick) {
                var length = tick.getTotalLength();
                tick.style.transition = 'none';
                tick.style.strokeDasharray = length;
                tick.style.strokeDashoffset = length;
                // Force reflow
                void tick.offsetWidth;
                tick.style.transition = 'stroke-dashoffset 2.2s cubic-bezier(0.77,0,0.175,1)';
                setTimeout(function() {
                    tick.style.strokeDashoffset = 0;
                }, 400);
            }
        }
        window.addEventListener('DOMContentLoaded', function() {
            animateTick();
            setInterval(animateTick, 15000);
        });
    </script>
</body>
</html>
