<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Log Aktivitas Staff - KursusKu</title>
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
            gap: 18px;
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
        .page-wrap {
            max-width: 1180px;
            margin: 30px auto;
            padding: 0 20px 48px;
        }
        .top-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }
        .top-head h1 {
            font-size: 1.7rem;
            color: #0b6658;
            margin-bottom: 4px;
        }
        .top-head p {
            color: #52606d;
            font-size: 0.92rem;
        }
        .btn-back {
            background: #ffffff;
            color: #0b6658;
            border: 1.5px solid #0b6658;
            padding: 9px 16px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.88rem;
        }
        .card {
            background: #ffffff;
            border-radius: 20px;
            padding: 24px;
            border: 1px solid #ece6d8;
            box-shadow: 0 10px 24px rgba(16, 42, 39, 0.06);
            margin-bottom: 20px;
        }
        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 14px;
            margin-bottom: 16px;
        }
        .form-group label {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }
        .form-control {
            width: 100%;
            height: 40px;
            padding: 0 12px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            font-size: 0.9rem;
            background: #fffdf9;
        }
        .filter-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btn-filter {
            background: #0b6658;
            color: #ffffff;
            border: none;
            padding: 9px 18px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.88rem;
            cursor: pointer;
        }
        .btn-reset {
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #cbd5e1;
            padding: 9px 16px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.88rem;
        }
        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }
        th {
            background: #f0fdf4;
            color: #0b6658;
            text-align: left;
            padding: 12px 14px;
            border-bottom: 2px solid #bbf7d0;
            white-space: nowrap;
        }
        td {
            padding: 12px 14px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: top;
        }
        tr:hover td {
            background: #fafafa;
        }
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 800;
        }
        .badge-create { background: #dcfce7; color: #166534; }
        .badge-update { background: #fef3c7; color: #92400e; }
        .badge-delete { background: #fee2e2; color: #991b1b; }
        .muted { color: #64748b; font-size: 0.8rem; }
        .pagination-wrap {
            margin-top: 16px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ url('/') }}" class="brand">KursusKu</a>
        <div class="nav-links">
            <a href="{{ url('/') }}">Beranda</a>
            <a href="{{ url('/courses') }}">Daftar Kursus</a>
            <a href="{{ url('/laporan-pendaftaran') }}">Laporan</a>
            <a href="{{ route('admin.activity-logs.index') }}" class="active">Audit Log</a>
            <a href="{{ route('staff.index') }}">Kelola Staff</a>
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="page-wrap">
        <div class="top-head">
            <div>
                <h1>Audit Log Aktivitas Staff</h1>
                <p>Mencatat aktivitas CREATE, UPDATE, dan DELETE beserta user, modul, record ID, waktu, dan IP address.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="btn-back">← Kembali ke Dashboard</a>
        </div>

        <div class="card">
            <form method="GET" action="{{ route('admin.activity-logs.index') }}">
                <div class="filter-grid">
                    <div class="form-group">
                        <label for="action">Action</label>
                        <select id="action" name="action" class="form-control">
                            <option value="">Semua Action</option>
                            @foreach (['CREATE', 'UPDATE', 'DELETE'] as $act)
                                <option value="{{ $act }}" @selected($action === $act)>{{ $act }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="module">Module</label>
                        <select id="module" name="module" class="form-control">
                            <option value="">Semua Module</option>
                            @foreach ($modules as $mod)
                                <option value="{{ $mod }}" @selected($module === $mod)>{{ $mod }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="user_id">User</label>
                        <select id="user_id" name="user_id" class="form-control">
                            <option value="">Semua Staff</option>
                            @foreach ($users as $staff)
                                <option value="{{ $staff->id }}" @selected((string) $userId === (string) $staff->id)>
                                    {{ $staff->name }} ({{ $staff->role }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="date">Tanggal</label>
                        <input id="date" type="date" name="date" value="{{ $date }}" class="form-control">
                    </div>
                </div>

                <div class="filter-actions">
                    <button type="submit" class="btn-filter">Filter Log</button>
                    <a href="{{ route('admin.activity-logs.index') }}" class="btn-reset">Reset</a>
                </div>
            </form>
        </div>

        <div class="card">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Module</th>
                            <th>Record ID</th>
                            <th>Deskripsi</th>
                            <th>IP Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($logs as $log)
                            @php
                                $badgeClass = match($log->action) {
                                    'CREATE' => 'badge-create',
                                    'UPDATE' => 'badge-update',
                                    'DELETE' => 'badge-delete',
                                    default => 'badge-update',
                                };
                            @endphp
                            <tr>
                                <td>{{ $log->created_at?->format('d/m/Y H:i:s') ?? '-' }}</td>
                                <td>
                                    <strong>{{ $log->user->name ?? 'Sistem / Terhapus' }}</strong><br>
                                    <span class="muted">{{ $log->user->role ?? '-' }}</span>
                                </td>
                                <td><span class="badge {{ $badgeClass }}">{{ $log->action }}</span></td>
                                <td>{{ $log->module }}</td>
                                <td>{{ $log->record_id ?? '-' }}</td>
                                <td>{{ $log->description }}</td>
                                <td>{{ $log->ip_address ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align:center; padding: 28px; color:#64748b;">
                                    Belum ada data audit log yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pagination-wrap">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</body>
</html>