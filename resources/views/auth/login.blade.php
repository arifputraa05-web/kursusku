<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KursusKu</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #fbf7ef;
            color: #102a27;
            min-height: 100vh;
        }
        .navbar {
            background: #ffffff;
            padding: 16px 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            border-bottom: 1px solid #ece6d8;
        }
        .brand {
            font-size: 1.35rem;
            font-weight: 800;
            color: #0b6658;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
        }
        .nav-links a {
            color: #334155;
            text-decoration: none;
            font-size: 0.94rem;
            font-weight: 600;
        }
        .nav-links a:hover, .nav-links a.active {
            color: #0b6658;
        }
        .btn-nav-pill {
            background: #f59e0b;
            color: #111827 !important;
            padding: 9px 18px;
            border-radius: 999px;
            font-weight: 700 !important;
        }
        .btn-nav-pill:hover {
            background: #e59005;
        }
        .page-wrap {
            max-width: 980px;
            margin: 34px auto;
            padding: 0 20px;
        }
        .hero-auth {
            background: #0b6658;
            border-radius: 26px;
            padding: 36px;
            display: grid;
            grid-template-columns: 1fr 1.05fr;
            gap: 32px;
            align-items: center;
            box-shadow: 0 18px 36px rgba(11, 102, 88, 0.14);
        }
        @media (max-width: 820px) {
            .hero-auth {
                grid-template-columns: 1fr;
                padding: 24px;
            }
        }
        .hero-kicker {
            display: inline-block;
            color: #fbbf24;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }
        .hero-side h1 {
            color: #ffffff;
            font-size: 2.1rem;
            line-height: 1.18;
            margin-bottom: 14px;
        }
        .hero-side p {
            color: #d1fae5;
            font-size: 0.96rem;
            line-height: 1.6;
            margin-bottom: 20px;
        }
        .hero-chip {
            display: inline-block;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #ffffff;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .auth-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.12);
        }
        .auth-card h2 {
            font-size: 1.4rem;
            color: #0b6658;
            margin-bottom: 6px;
        }
        .card-sub {
            font-size: 0.88rem;
            color: #64748b;
            margin-bottom: 18px;
        }
        .alert-error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 0.88rem;
            margin-bottom: 16px;
        }
        .alert-success {
            background: #ecfdf5;
            color: #0b6658;
            border: 1px solid #6ee7b7;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 0.88rem;
            margin-bottom: 16px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label.field-label {
            display: block;
            font-size: 0.88rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 6px;
        }
        .input-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 0.94rem;
            outline: none;
        }
        .input-control:focus {
            border-color: #0b6658;
            box-shadow: 0 0 0 3px rgba(11, 102, 88, 0.14);
        }
        .password-wrapper {
            display: flex;
            gap: 8px;
        }
        .toggle-btn {
            padding: 0 14px;
            border: 1px solid #0b6658;
            background: #ecfdf5;
            color: #0b6658;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }
        .toggle-btn:hover {
            background: #d1fae5;
        }
        .form-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 0.88rem;
            gap: 8px;
            flex-wrap: wrap;
        }
        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #334155;
            font-weight: 500;
            cursor: pointer;
        }
        .remember-label input[type="checkbox"] {
            accent-color: #0b6658;
        }
        .link-gold {
            color: #b45309;
            text-decoration: none;
            font-weight: 700;
        }
        .link-gold:hover {
            text-decoration: underline;
        }
        .btn-gold {
            width: 100%;
            padding: 12px 18px;
            background: #f59e0b;
            color: #111827;
            border: none;
            border-radius: 999px;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-gold:hover {
            background: #e59005;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ url('/') }}" class="brand">KursusKu</a>
        <div class="nav-links">
            <a href="{{ url('/') }}">Beranda</a>
            <a href="{{ url('/courses') }}">Daftar Kursus</a>
            <a href="{{ url('/pendaftaran') }}">Pendaftaran</a>
            <a href="{{ url('/laporan-pendaftaran') }}">Laporan</a>
            @auth
                <a href="{{ route('dashboard') }}" class="btn-nav-pill">Profil / Dashboard →</a>
            @else
                <a href="{{ route('login') }}" class="btn-nav-pill active">Login →</a>
            @endauth
        </div>
    </nav>

    <div class="page-wrap">
        <div class="hero-auth">
            <div class="hero-side">
                <span class="hero-kicker">✦ Portal Akun KursusKu</span>
                <h1>Masuk &amp; Lanjutkan Belajar</h1>
                <p>Akses profil, dashboard, pengelolaan kursus, dan data pendaftaran dengan akun terdaftar.</p>
                <span class="hero-chip">Password Ter-Hash &amp; Aman</span>
            </div>

            <div class="auth-card">
                <h2>Login Akun</h2>
                <p class="card-sub">Masukkan email dan password akun Anda.</p>

                @if (session('status'))
                    <div class="alert-success">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert-error">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email" class="field-label">Email</label>
                        <input id="email" type="email" name="email" class="input-control"
                               value="{{ old('email') }}" placeholder="contoh: admin@kursusku.test" required autofocus>
                    </div>

                    <div class="form-group">
                        <label for="password" class="field-label">Password</label>
                        <div class="password-wrapper">
                            <input id="password" type="password" name="password" class="input-control"
                                   placeholder="Masukkan password" required>
                            <button type="button" id="togglePassword" class="toggle-btn">Show</button>
                        </div>
                    </div>

                    <div class="form-meta">
                        <label class="remember-label">
                            <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                            Remember Password
                        </label>
                        <a href="{{ route('password.request') }}" class="link-gold">Lupa Password?</a>
                    </div>

                    <button type="submit" class="btn-gold">Login Sekarang →</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const toggleBtn = document.getElementById('togglePassword');

        toggleBtn.addEventListener('click', function () {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            toggleBtn.textContent = isPassword ? 'Hide' : 'Show';
        });
    </script>
</body>
</html>