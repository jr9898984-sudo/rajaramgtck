<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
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
        .welcome-section h1 {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 1rem;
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
        .password-toggle i {
            color: #33CC33 !important;
            font-size: 1.3rem;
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
        <div class="welcome-section" style="display: flex; flex-direction: column; align-items: center; justify-content: center;">
            <img src="/assets/img/logo.svg" alt="Logo" style="width: 180px; max-width: 90%; margin-bottom: 1.5rem;">
            <h1 class="mt-4">Hi {{ $username }}</h1>
        </div>
        <div class="login-card">
            <!-- Logo removed from right panel -->
            <h2>Change Password</h2>
            @if (session('status'))
                <div class="alert alert-success" role="alert">
                    {{ session('status') }}
                </div>
            @endif
            @if ($errors->has('password'))
                <div class="alert alert-danger" style="margin-bottom:10px;">
                    {{ $errors->first('password') }}
                </div>
            @endif
            <form method="POST" action="{{ route('password.change.update') }}">
                @csrf
                <div class="mb-3">
                    <label for="old_password" class="form-label">Old Password</label>
                    <div class="input-group">
                        <input id="old_password" type="password" class="form-control @error('old_password') is-invalid @enderror" name="old_password" required autocomplete="current-password">
                        <span class="input-group-text password-toggle" style="cursor:pointer;" onclick="togglePassword('old_password', this)"><i class="bi bi-eye-slash" style="color:#33CC33;"></i></span>
                    </div>
                    @error('old_password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">New Password</label>
                    <div class="input-group">
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" oninput="checkStrength()">
                        <span class="input-group-text password-toggle" style="cursor:pointer;" onclick="togglePassword('password', this)"><i class="bi bi-eye-slash" style="color:#33CC33;"></i></span>
                    </div>
                    <div id="password-strength" class="mt-1" style="font-size:0.95rem;"></div>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="password-confirm" class="form-label">Confirm New Password</label>
                    <div class="input-group">
                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                        <span class="input-group-text password-toggle" style="cursor:pointer;" onclick="togglePassword('password-confirm', this)"><i class="bi bi-eye-slash" style="color:#33CC33;"></i></span>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100">Change Password</button>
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
        function togglePassword(fieldId, el) {
            var input = document.getElementById(fieldId);
            var icon = el.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        }
        function checkStrength() {
            var pwd = document.getElementById('password').value;
            var strengthBar = document.getElementById('password-strength');
            var strength = 0;
            if (pwd.length >= 8) strength++;
            if (/[A-Z]/.test(pwd)) strength++;
            if (/[a-z]/.test(pwd)) strength++;
            if (/[0-9]/.test(pwd)) strength++;
            if (/[^A-Za-z0-9]/.test(pwd)) strength++;
            var msg = '';
            var color = '';
            switch(strength) {
                case 0:
                case 1:
                    msg = 'Very Weak'; color = '#dc3545'; break;
                case 2:
                    msg = 'Weak'; color = '#fd7e14'; break;
                case 3:
                    msg = 'Moderate'; color = '#ffc107'; break;
                case 4:
                    msg = 'Strong'; color = '#198754'; break;
                case 5:
                    msg = 'Very Strong'; color = '#33CC33'; break;
            }
            if (pwd.length === 0) {
                strengthBar.innerHTML = '';
            } else {
                strengthBar.innerHTML = '<span style="color:' + color + ';font-weight:600;">' + msg + '</span>';
            }
        }
    </script>
</body>
</html>
