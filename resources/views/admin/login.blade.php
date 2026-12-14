<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Nakula Padel Court</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --forest: #102b24;
            --forest-light: #1c4035;
            --gold: #c6a66b;
            --gold-light: #e7c98e;
            --cream: #f5f2e9;
            --white: #ffffff;
            --muted: #777f79;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            font-family: 'DM Sans', sans-serif;
            background:
                radial-gradient(circle at 15% 15%, rgba(198,166,107,.13), transparent 30%),
                radial-gradient(circle at 85% 85%, rgba(198,166,107,.10), transparent 30%),
                var(--forest);
        }

        .login-wrapper {
            width: 100%;
            max-width: 460px;
        }

        .login-card {
            background: var(--cream);
            border-radius: 25px;
            padding: 45px;
            box-shadow: 0 25px 70px rgba(0,0,0,.25);
        }

        .login-brand {
            text-align: center;
            margin-bottom: 35px;
        }

        .login-brand h1 {
            font-family: 'Playfair Display', serif;
            font-size: 38px;
            font-weight: 700;
            letter-spacing: 3px;
            color: var(--forest);
            margin-bottom: 8px;
        }

        .login-brand h1 span {
            color: var(--gold);
        }

        .login-brand p {
            color: var(--muted);
            font-size: 13px;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: 700;
            margin: 0;
        }

        .login-heading {
            margin-bottom: 25px;
        }

        .login-heading h2 {
            color: var(--forest);
            font-family: 'Playfair Display', serif;
            font-size: 29px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .login-heading p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
            margin: 0;
        }

        .demo-account {
            background: rgba(16,43,36,.06);
            border: 1px solid rgba(198,166,107,.55);
            border-radius: 14px;
            padding: 17px;
            margin-bottom: 23px;
        }

        .demo-account-title {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--forest);
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 13px;
        }

        .demo-account-title i {
            color: var(--gold);
            font-size: 17px;
        }

        .demo-info {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }

        .demo-info:last-child {
            margin-bottom: 0;
        }

        .demo-label {
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
        }

        .demo-value {
            color: var(--forest);
            font-size: 13px;
            font-weight: 700;
            text-align: right;
            word-break: break-all;
        }

        .form-label {
            color: var(--forest);
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .form-control {
            background: var(--white);
            border: 1px solid #e5e0d4;
            border-radius: 12px;
            padding: 14px 16px;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(198,166,107,.15);
        }

        .input-group-text {
            background: var(--white);
            border: 1px solid #e5e0d4;
            color: var(--gold);
            border-radius: 12px;
            padding: 0 15px;
        }

        .input-group .form-control {
            border-left: none;
        }

        .input-group .input-group-text:first-child {
            border-right: none;
        }

        .password-toggle {
            border-left: none;
            cursor: pointer;
            color: var(--muted);
            transition: .2s ease;
        }

        .password-toggle:hover {
            color: var(--forest);
        }

        .login-button {
            width: 100%;
            border: none;
            border-radius: 50px;
            padding: 15px;
            background: linear-gradient(135deg, var(--gold), var(--gold-light));
            color: var(--forest);
            font-size: 15px;
            font-weight: 800;
            transition: .3s ease;
        }

        .login-button:hover {
            background: var(--forest);
            color: var(--gold-light);
            transform: translateY(-2px);
        }

        .login-error {
            background: #f8e4e2;
            border: 1px solid #edc4bf;
            color: #a33b32;
            border-radius: 12px;
            padding: 12px 15px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .login-footer {
            text-align: center;
            margin-top: 28px;
            color: var(--muted);
            font-size: 12px;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 32px 24px;
            }

            .login-brand h1 {
                font-size: 33px;
            }

            .demo-info {
                align-items: flex-start;
                flex-direction: column;
                gap: 3px;
            }

            .demo-value {
                text-align: left;
            }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <div class="login-card">

            <div class="login-brand">
                <h1>NAKULA<span>.</span></h1>
                <p>Padel Court Management</p>
            </div>

            <div class="login-heading">
                <h2>Selamat Datang</h2>
                <p>Silakan masuk menggunakan akun administrator untuk mengelola Nakula Padel Court.</p>
            </div>

            <div class="demo-account">
                <div class="demo-account-title">
                    <i class="bi bi-person-badge"></i>
                    Akun Demo Administrator
                </div>

                <div class="demo-info">
                    <span class="demo-label">Email</span>
                    <span class="demo-value">admin@nakulapadel.com</span>
                </div>

                <div class="demo-info">
                    <span class="demo-label">Password</span>
                    <span class="demo-value">admin123</span>
                </div>
            </div>

            @if ($errors->any())
                <div class="login-error">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.authenticate') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            placeholder="Masukkan email admin"
                            value="{{ old('email') }}"
                            autocomplete="username"
                            required
                        >
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >
                        <span class="input-group-text password-toggle" id="togglePassword">
                            <i class="bi bi-eye" id="togglePasswordIcon"></i>
                        </span>
                    </div>
                </div>

                <button type="submit" class="login-button">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="login-footer">
                &copy; {{ date('Y') }} Nakula Padel Court
            </div>

        </div>
    </div>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const togglePasswordIcon = document.getElementById('togglePasswordIcon');

        togglePassword.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';
            togglePasswordIcon.classList.toggle('bi-eye', !isPassword);
            togglePasswordIcon.classList.toggle('bi-eye-slash', isPassword);
        });
    </script>

</body>
</html>