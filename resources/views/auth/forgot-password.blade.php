<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - KursusKu</title>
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
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .nav-links a {
            color: #334155;
            text-decoration: none;
            font-size: 0.94rem;
            font-weight: 600;
        }
        .nav-links a:hover {
            color: #0b6658;
        }
        .btn-nav-pill {
            background: #f59e0b;
            color: #111827 !important;
            padding: 9px 18px;
            border-radius: 999px;
            font-weight: 700 !important;
        }
        .page-wrap {
            max-width: 520px;
            margin: 38px auto;
            padding: 0 20px;
        }
        .card-wrap {
            background: #0b6658;
            border-radius: 26px;
            padding: 28px;
            box-shadow: 0 18px 36px rgba(11, 102, 88, 0.14);
        }
        .inner-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 26px;
        }
        .kicker {
            display: inline-block;
            color: #fbbf24;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        .inner-card h1 {
            font-size: 1.45rem;
            color: #0b6658;
            margin-bottom: 6px;
        }
        .subtitle {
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
            margin-bottom: 14px;
        }
        .btn-gold:hover {
            background: #e59005;
        }
        .back-link {
            display: inline-block;
            color: #0b6658;
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 700;
        }
        .back-link:hover {
            text-decoration: underline;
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
            <a href="{{ route('login') }}" class="btn-nav-pill">Login →</a>
        </div>
    </nav>

    <div class="page-wrap">
        <div class="card-wrap">
            <span class="kicker">✦ Pemulihan Akun</span>
            <div class="inner-card">
                <h1>Reset Password</h1>
                <p class="subtitle">Masukkan email terdaftar dan password baru Anda.</p>

                @if ($errors->any())
                    <div class="alert-error">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf

                    <div class="form-group">
                        <label for="email" class="field-label">Email Terdaftar</label>
                        <input id="email" type="email" name="email" class="input-control"
                               value="{{ old('email') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="password" class="field-label">Password Baru</label>
                        <input id="password" type="password" name="password" class="input-control" required>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="field-label">Konfirmasi Password Baru</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="input-control" required>
                    </div>

                    <button type="submit" class="btn-gold">Simpan Password Baru →</button>
                </form>

                <a href="{{ route('login') }}" class="back-link">← Kembali ke Halaman Login</a>
            </div>
        </div>
    </div>
</body>
</html>