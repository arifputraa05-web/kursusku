<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun Staff - KursusKu</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f8f5; color: #1f2937; margin: 0; padding: 24px; }
        .container { max-width: 920px; margin: 0 auto; background: #ffffff; border-radius: 10px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); border-top: 5px solid #16a34a; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; }
        h1 { margin: 0; color: #15803d; font-size: 22px; }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 6px; text-decoration: none; border: none; cursor: pointer; font-size: 14px; }
        .btn-green { background: #16a34a; color: #fff; }
        .btn-green:hover { background: #15803d; }
        .btn-gray { background: #e5e7eb; color: #1f2937; }
        .btn-red { background: #dc2626; color: #fff; }
        .btn-red:hover { background: #b91c1c; }
        .alert-success { background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; }
        .alert-error { background: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; background: #f0fdf4; padding: 16px; border-radius: 8px; margin-bottom: 24px; border: 1px solid #bbf7d0; }
        label { display: block; font-size: 13px; font-weight: bold; margin-bottom: 4px; color: #166534; }
        input, select { width: 100%; padding: 8px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #e5e7eb; text-align: left; font-size: 14px; }
        th { background: #f0fdf4; color: #166534; }
        .badge { padding: 3px 8px; border-radius: 999px; font-size: 12px; font-weight: bold; }
        .badge-admin { background: #dcfce7; color: #166534; }
        .badge-operator { background: #e0f2fe; color: #075985; }
        .actions { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
    </style>
</head>
<body>
<div class="container">
    <div class="top-bar">
        <div>
            <h1>Kelola Akun Staff</h1>
            <small>Login sebagai: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->role }})</small>
        </div>
        <div class="actions">
            <a href="{{ route('dashboard') }}" class="btn btn-gray">Dashboard</a>
            <a href="{{ route('courses.index') }}" class="btn btn-gray">Daftar Kursus</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert-error">{{ session('error') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('staff.store') }}" method="POST" class="form-grid">
        @csrf
        <div>
            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>
        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div>
            <label for="role">Role</label>
            <select id="role" name="role" required>
                <option value="operator" {{ old('role') === 'operator' ? 'selected' : '' }}>Operator</option>
                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>
        <div style="grid-column: 1 / -1; text-align: right;">
            <button type="submit" class="btn btn-green">+ Tambah Akun Staff</button>
        </div>
    </form>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role Saat Ini</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($staffs as $staff)
                <tr>
                    <td>{{ $staff->id }}</td>
                    <td>{{ $staff->name }}</td>
                    <td>{{ $staff->email }}</td>
                    <td>
                        <span class="badge {{ $staff->role === 'admin' ? 'badge-admin' : 'badge-operator' }}">
                            {{ strtoupper($staff->role) }}
                        </span>
                    </td>
                    <td>
                        <div class="actions">
                            <form action="{{ route('staff.updateRole', $staff) }}" method="POST" style="display:flex; gap:6px; margin:0;">
                                @csrf
                                @method('PATCH')
                                <select name="role" style="width:auto; padding:5px;">
                                    <option value="admin" {{ $staff->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="operator" {{ $staff->role === 'operator' ? 'selected' : '' }}>Operator</option>
                                </select>
                                <button type="submit" class="btn btn-green" style="padding:5px 10px;">Simpan Role</button>
                            </form>

                            @if($staff->id !== auth()->id())
                                <form action="{{ route('staff.destroy', $staff) }}" method="POST" style="margin:0;" onsubmit="return confirm('Yakin ingin menghapus akun ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-red" style="padding:5px 10px;">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>