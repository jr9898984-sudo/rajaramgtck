<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link rel="stylesheet" href="/assets/css/backend-plugin.min.css">
    <link rel="stylesheet" href="/assets/css/backende209.css?v=1.0.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body style="background-color: #152440;">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">Change Password</div>
                    <div class="card-body">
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
                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf
                            <div class="form-group mb-3">
                                <label for="old_password">Old Password</label>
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
                            <div class="form-group mb-3">
                                <label for="password">New Password</label>
                                <div class="input-group">
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" oninput="checkStrength(this.value)">
                                    <span class="input-group-text password-toggle" style="cursor:pointer;" onclick="togglePassword('password', this)"><i class="bi bi-eye-slash" style="color:#33CC33;"></i></span>
                                </div>
                                <div id="password-strength" style="height:6px;width:100%;margin-top:6px;background:#eee;border-radius:4px;overflow:hidden;">
                                    <div id="password-strength-bar" style="height:100%;width:0%;background:#ff4d4d;transition:width 0.3s,background 0.3s;"></div>
                                </div>
                                <small id="password-strength-text" style="font-size:0.95em;"></small>
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="form-group mb-3">
                                <label for="password-confirm">Confirm New Password</label>
                                <div class="input-group">
                                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
                                    <span class="input-group-text password-toggle" style="cursor:pointer;" onclick="togglePassword('password-confirm', this)"><i class="bi bi-eye-slash" style="color:#33CC33;"></i></span>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">Change Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style>
        .password-toggle i {
            color: #33CC33 !important;
            font-size: 1.3rem;
        }
    </style>
    <script>
        function togglePassword(inputId, el) {
            var input = document.getElementById(inputId);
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

        function checkStrength(password) {
            var bar = document.getElementById('password-strength-bar');
            var text = document.getElementById('password-strength-text');
            var strength = 0;
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/)) strength++;
            if (password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;
            var percent = [0, 20, 40, 60, 80, 100][strength];
            var colors = ['#ff4d4d','#ff884d','#ffd24d','#a2d45e','#33CC33','#33CC33'];
            var labels = ['Very Weak','Weak','Fair','Good','Strong','Very Strong'];
            bar.style.width = percent + '%';
            bar.style.background = colors[strength];
            text.textContent = password ? labels[strength] : '';
            text.style.color = colors[strength];
        }
    </script>
</body>
</html>
