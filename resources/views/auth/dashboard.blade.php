<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil &amp; Dashboard - KursusKu</title>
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
        .nav-links a:hover, .nav-links a.active {
            color: #0b6658;
        }
        .btn-logout {
            background: #dc2626;
            color: #ffffff;
            border: none;
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-logout:hover {
            background: #b91c1c;
        }
        .page-wrap {
            max-width: 980px;
            margin: 34px auto;
            padding: 0 20px;
        }
        .banner-green {
            background: #0b6658;
            color: #ffffff;
            border-radius: 26px;
            padding: 32px 36px;
            margin-bottom: 24px;
            box-shadow: 0 18px 36px rgba(11, 102, 88, 0.14);
        }
        .banner-kicker {
            display: inline-block;
            color: #fbbf24;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .banner-green h1 {
            font-size: 1.9rem;
            margin-bottom: 8px;
        }
        .banner-green p {
            color: #d1fae5;
            font-size: 0.96rem;
        }
        .panel-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 28px;
            border: 1px solid #ece6d8;
            box-shadow: 0 10px 24px rgba(16, 42, 39, 0.06);
        }
        .panel-card h2 {
            font-size: 1.25rem;
            color: #0b6658;
            margin-bottom: 16px;
        }
        .profile-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 14px;
            padding: 18px;
            margin-bottom: 22px;
        }
        .profile-row {
            margin-bottom: 8px;
            font-size: 0.95rem;
        }
        .profile-row:last-child {
            margin-bottom: 0;
        }
        .actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        .btn-gold {
            background: #f59e0b;
            color: #111827;
            padding: 10px 18px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.9rem;
        }
        .btn-outline-green {
            border: 1.5px solid #0b6658;
            color: #0b6658;
            background: #ffffff;
            padding: 10px 18px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.9rem;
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
            @if(auth()->check() && auth()->user()->role === 'admin')
                <a href="{{ route('staff.index') }}">Kelola Staff</a>
            @endif
            <a href="{{ route('dashboard') }}" class="active">Profil / Dashboard</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="page-wrap">
        <div class="banner-green">
            <span class="banner-kicker">✦ Dashboard Pengguna</span>
            <h1>Profil Saya / Dashboard</h1>
            <p>Selamat datang kembali, {{ $user->name }}. Semua menu navigasi tetap aktif dan siap digunakan.</p>
        </div>

        <div class="panel-card">
            <h2>Informasi Profil Akun</h2>
            <div class="profile-box">
                <div class="profile-row"><strong>Nama:</strong> {{ $user->name }}</div>
                <div class="profile-row"><strong>Email:</strong> {{ $user->email }}</div>
                <div class="profile-row"><strong>Role:</strong> {{ strtoupper($user->role ?? 'operator') }}</div>
                <div class="profile-row"><strong>Status Login:</strong> Aktif</div>
            </div>

            <div class="actions">
                <a href="{{ url('/courses') }}" class="btn-gold">Jelajahi Kursus →</a>
                <a href="{{ url('/pendaftaran') }}" class="btn-outline-green">Daftar Kursus Baru</a>
                <a href="{{ url('/laporan-pendaftaran') }}" class="btn-outline-green">Lihat Laporan</a>
                @if(auth()->check() && auth()->user()->role === 'admin')
                    <a href="{{ route('staff.index') }}" class="btn-outline-green">Kelola Akun Staff</a>
                @endif
            </div>
        </div>
    </div>
</body>
</html>