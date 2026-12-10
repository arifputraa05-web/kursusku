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
            overflow-x: hidden;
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
            max-width: 1120px;
            margin: 34px auto;
            padding: 0 20px 48px;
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
        .section-heading {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 14px;
        }
        .section-heading h2 {
            font-size: 1.15rem;
            color: #0b6658;
        }
        .section-heading span {
            font-size: 0.84rem;
            color: #64748b;
        }
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .kpi-grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .kpi-card {
            background: #ffffff;
            border: 1px solid #ece6d8;
            border-radius: 18px;
            padding: 20px 22px;
            box-shadow: 0 8px 20px rgba(16, 42, 39, 0.04);
        }
        .kpi-card.accent {
            border-left: 4px solid #0b6658;
        }
        .kpi-label {
            font-size: 0.82rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }
        .kpi-value {
            font-size: 1.65rem;
            font-weight: 800;
            color: #0b6658;
            margin-bottom: 4px;
            word-break: break-word;
        }
        .kpi-value.sm {
            font-size: 1.25rem;
        }
        .kpi-sub {
            font-size: 0.82rem;
            color: #475569;
        }
        .chart-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }
        @media (max-width: 860px) {
            .chart-grid {
                grid-template-columns: 1fr;
            }
        }
        .chart-wrap {
            position: relative;
            height: 280px;
            width: 100%;
            min-width: 0;
        }
        .chart-wrap canvas {
            display: block;
            width: 100% !important;
            height: 100% !important;
        }
        .chart-caption {
            margin-top: 10px;
            font-size: 0.82rem;
            color: #64748b;
        }
        .analytics-grid {
            display: grid;
            grid-template-columns: 1.35fr 1fr;
            gap: 20px;
            margin-bottom: 24px;
        }
        @media (max-width: 860px) {
            .analytics-grid {
                grid-template-columns: 1fr;
            }
        }
        .panel-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 24px;
            border: 1px solid #ece6d8;
            box-shadow: 0 10px 24px rgba(16, 42, 39, 0.06);
            margin-bottom: 24px;
            min-width: 0;
        }
        .analytics-grid .panel-card,
        .chart-grid .panel-card {
            margin-bottom: 0;
        }
        .panel-card h2 {
            font-size: 1.15rem;
            color: #0b6658;
            margin-bottom: 6px;
        }
        .panel-subtitle {
            font-size: 0.84rem;
            color: #64748b;
            margin-bottom: 16px;
        }
        .course-bar-item {
            margin-bottom: 14px;
        }
        .course-bar-item:last-child {
            margin-bottom: 0;
        }
        .course-bar-head {
            display: flex;
            justify-content: space-between;
            font-size: 0.88rem;
            font-weight: 600;
            margin-bottom: 6px;
            gap: 10px;
        }
        .course-bar-track {
            width: 100%;
            height: 10px;
            background: #f1f5f9;
            border-radius: 999px;
            overflow: hidden;
        }
        .course-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #0b6658, #14b8a6);
            border-radius: 999px;
        }
        .status-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .status-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 14px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.9rem;
        }
        .status-count {
            background: #fef3c7;
            color: #92400e;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.82rem;
        }
        .recent-table-wrap {
            overflow-x: auto;
        }
        .recent-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }
        .recent-table th {
            text-align: left;
            padding: 10px 12px;
            background: #f8fafc;
            color: #475569;
            font-size: 0.8rem;
            text-transform: uppercase;
            border-bottom: 1px solid #e2e8f0;
        }
        .recent-table td {
            padding: 11px 12px;
            border-bottom: 1px solid #f1f5f9;
        }
        .recent-table tr:last-child td {
            border-bottom: none;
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
                <a href="{{ route('admin.activity-logs.index') }}">Audit Log</a>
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
            <span class="banner-kicker">✦ Advanced Analytics Dashboard</span>
            <h1>Profil Saya / Dashboard</h1>
            <p>Selamat datang kembali, {{ $user->name }}. Pantau ringkasan kursus, pendaftar, dan estimasi pendapatan secara real-time.</p>
        </div>

        <div class="kpi-grid">
            <div class="kpi-card">
                <div class="kpi-label">Total Kursus</div>
                <div class="kpi-value">{{ $analytics['total_courses'] ?? 0 }}</div>
                <div class="kpi-sub">
                    Open: {{ $analytics['open_courses'] ?? 0 }} · Closed: {{ $analytics['closed_courses'] ?? 0 }} · Draft: {{ $analytics['draft_courses'] ?? 0 }}
                </div>
            </div>

            <div class="kpi-card">
                <div class="kpi-label">Total Pendaftaran</div>
                <div class="kpi-value">{{ $analytics['total_enrollments'] ?? 0 }}</div>
                <div class="kpi-sub">Peserta terdaftar di seluruh kursus</div>
            </div>

            <div class="kpi-card">
                <div class="kpi-label">Total Kuota Kursus</div>
                <div class="kpi-value">{{ $analytics['total_quota'] ?? 0 }}</div>
                <div class="kpi-sub">Kapasitas peserta tersedia</div>
            </div>

            <div class="kpi-card">
                <div class="kpi-label">Estimasi Pendapatan</div>
                <div class="kpi-value">Rp {{ number_format($analytics['estimated_revenue'] ?? 0, 0, ',', '.') }}</div>
                <div class="kpi-sub">Akumulasi biaya pendaftaran aktif</div>
            </div>
        </div>

        <div class="section-heading">
            <h2>KPI Tambahan Analitik</h2>
            <span>Dihitung langsung dari query database</span>
        </div>

        <div class="kpi-grid-3">
            <div class="kpi-card accent">
                <div class="kpi-label">Enrollment Bulan Ini</div>
                <div class="kpi-value">{{ $analytics['enrollments_this_month'] ?? 0 }}</div>
                <div class="kpi-sub">Pendaftaran pada {{ now()->translatedFormat('F Y') }}</div>
            </div>

            <div class="kpi-card accent">
                <div class="kpi-label">Course Paling Diminati</div>
                <div class="kpi-value sm">{{ $analytics['top_course_label'] ?? 'Belum ada data' }}</div>
                <div class="kpi-sub">Jumlah pendaftar tertinggi berdasarkan database</div>
            </div>

            <div class="kpi-card accent">
                <div class="kpi-label">Pemakaian Total Kuota</div>
                <div class="kpi-value">{{ number_format($analytics['quota_usage_rate'] ?? 0, 1, ',', '.') }}%</div>
                <div class="kpi-sub">
                    {{ $analytics['total_enrollments'] ?? 0 }} dari {{ $analytics['total_quota'] ?? 0 }} total kuota
                </div>
            </div>
        </div>

        <div class="chart-grid">
            <div class="panel-card">
                <h2>Enrollment per Course</h2>
                <p class="panel-subtitle">Perbandingan jumlah pendaftar antar kursus (maksimal 8 kursus teratas).</p>
                <div class="chart-wrap">
                    <canvas id="enrollmentPerCourseChart"></canvas>
                </div>
                <div class="chart-caption">Tujuan analisis: mengidentifikasi kursus dengan minat pendaftaran tertinggi.</div>
            </div>

            <div class="panel-card">
                <h2>Trend Enrollment (6 Bulan Terakhir)</h2>
                <p class="panel-subtitle">Perkembangan jumlah pendaftaran per bulan secara kronologis.</p>
                <div class="chart-wrap">
                    <canvas id="trendEnrollmentChart"></canvas>
                </div>
                <div class="chart-caption">Tujuan analisis: memantau pola kenaikan atau penurunan pendaftaran dari waktu ke waktu.</div>
            </div>
        </div>

        <div class="analytics-grid">
            <div class="panel-card">
                <h2>Pendaftar per Kursus (Top 6)</h2>
                <p class="panel-subtitle">Persentase keterisian kuota tiap kursus.</p>
                @if(!empty($analytics['course_analytics']) && count($analytics['course_analytics']) > 0)
                    @foreach($analytics['course_analytics'] as $course)
                        @php
                            $quota = max(1, (int) ($course->quota ?? 1));
                            $enrolled = (int) ($course->enrollments_count ?? 0);
                            $percent = min(100, (int) round(($enrolled / $quota) * 100));
                        @endphp
                        <div class="course-bar-item">
                            <div class="course-bar-head">
                                <span>{{ $course->code ?? '-' }} - {{ $course->name ?? '-' }}</span>
                                <span>{{ $enrolled }} / {{ $course->quota ?? 0 }} ({{ $percent }}%)</span>
                            </div>
                            <div class="course-bar-track">
                                <div class="course-bar-fill" style="width: {{ $percent }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p style="color: #64748b; font-size: 0.9rem;">Belum ada data kursus untuk ditampilkan.</p>
                @endif
            </div>

            <div class="panel-card">
                <h2>Status Pendaftaran</h2>
                <p class="panel-subtitle">Rekap jumlah pendaftaran berdasarkan status.</p>
                <div class="status-list">
                    @if(!empty($analytics['enrollment_by_status']) && count($analytics['enrollment_by_status']) > 0)
                        @foreach($analytics['enrollment_by_status'] as $item)
                            <div class="status-item">
                                <span>{{ ucfirst($item->status ?: 'Tidak diketahui') }}</span>
                                <span class="status-count">{{ $item->total ?? 0 }}</span>
                            </div>
                        @endforeach
                    @else
                        <p style="color: #64748b; font-size: 0.9rem;">Belum ada data pendaftaran.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="panel-card">
            <h2>Pendaftaran Terbaru</h2>
            <div class="recent-table-wrap">
                <table class="recent-table">
                    <thead>
                        <tr>
                            <th>Peserta</th>
                            <th>Kursus</th>
                            <th>Status</th>
                            <th>Waktu Daftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(!empty($analytics['recent_enrollments']) && count($analytics['recent_enrollments']) > 0)
                            @foreach($analytics['recent_enrollments'] as $enrollment)
                                <tr>
                                    <td><strong>{{ $enrollment->participant->name ?? '-' }}</strong></td>
                                    <td>{{ $enrollment->course->name ?? '-' }}</td>
                                    <td>{{ ucfirst($enrollment->status ?? '-') }}</td>
                                    <td>{{ $enrollment->created_at ? $enrollment->created_at->format('d-m-Y H:i') : '-' }}</td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="4" style="text-align: center; color: #64748b;">Belum ada pendaftaran terbaru.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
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
                    <a href="{{ route('admin.activity-logs.index') }}" class="btn-outline-green">Lihat Audit Log</a>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const courseLabels = @json($analytics['enrollment_chart_labels'] ?? []);
            const courseTotals = @json($analytics['enrollment_chart_totals'] ?? []);
            const trendLabels = @json($analytics['trend_labels'] ?? []);
            const trendTotals = @json($analytics['trend_totals'] ?? []);

            function prepareCanvas(canvas) {
                const parent = canvas.parentElement;
                const width = Math.max(240, parent.clientWidth);
                const height = Math.max(200, parent.clientHeight);
                const dpr = window.devicePixelRatio || 1;
                canvas.width = width * dpr;
                canvas.height = height * dpr;
                const ctx = canvas.getContext('2d');
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                return { ctx, width, height };
            }

            const barCanvas = document.getElementById('enrollmentPerCourseChart');
            if (barCanvas) {
                const { ctx, width, height } = prepareCanvas(barCanvas);
                const pad = { top: 28, right: 14, bottom: 52, left: 36 };
                const plotW = Math.max(60, width - pad.left - pad.right);
                const plotH = Math.max(60, height - pad.top - pad.bottom);
                const maxVal = Math.max(1, ...courseTotals);

                ctx.font = 'bold 12px Segoe UI, sans-serif';
                ctx.fillStyle = '#0b6658';
                ctx.fillText('Jumlah Enrollment', pad.left, 16);

                ctx.strokeStyle = '#e2e8f0';
                ctx.lineWidth = 1;
                ctx.font = '11px Segoe UI, sans-serif';
                ctx.fillStyle = '#64748b';

                const steps = 4;
                for (let i = 0; i <= steps; i++) {
                    const val = Math.round((maxVal / steps) * i);
                    const y = pad.top + plotH - (plotH * (i / steps));
                    ctx.beginPath();
                    ctx.moveTo(pad.left, y);
                    ctx.lineTo(pad.left + plotW, y);
                    ctx.stroke();
                    ctx.fillText(String(val), 6, y + 4);
                }

                const count = Math.max(1, courseLabels.length);
                const slotW = plotW / count;
                const barW = Math.min(30, Math.max(10, slotW * 0.5));

                courseLabels.forEach((label, idx) => {
                    const val = Number(courseTotals[idx] || 0);
                    const barH = (val / maxVal) * plotH;
                    const x = pad.left + idx * slotW + (slotW - barW) / 2;
                    const y = pad.top + plotH - barH;

                    ctx.fillStyle = '#0b6658';
                    ctx.fillRect(x, y, barW, barH);

                    ctx.fillStyle = '#102a27';
                    ctx.font = 'bold 11px Segoe UI, sans-serif';
                    ctx.textAlign = 'center';
                    ctx.fillText(String(val), x + barW / 2, y - 5);

                    const shortLabel = String(label).length > 8 ? String(label).slice(0, 8) + '…' : String(label);
                    ctx.fillStyle = '#475569';
                    ctx.font = '10px Segoe UI, sans-serif';
                    ctx.fillText(shortLabel, x + barW / 2, pad.top + plotH + 16);
                });
                ctx.textAlign = 'left';
            }

            const lineCanvas = document.getElementById('trendEnrollmentChart');
            if (lineCanvas) {
                const { ctx, width, height } = prepareCanvas(lineCanvas);
                const pad = { top: 28, right: 18, bottom: 42, left: 36 };
                const plotW = Math.max(60, width - pad.left - pad.right);
                const plotH = Math.max(60, height - pad.top - pad.bottom);
                const maxVal = Math.max(1, ...trendTotals);

                ctx.font = 'bold 12px Segoe UI, sans-serif';
                ctx.fillStyle = '#0b6658';
                ctx.fillText('Enrollment per Bulan', pad.left, 16);

                ctx.strokeStyle = '#e2e8f0';
                ctx.lineWidth = 1;
                ctx.font = '11px Segoe UI, sans-serif';
                ctx.fillStyle = '#64748b';

                const steps = 4;
                for (let i = 0; i <= steps; i++) {
                    const val = Math.round((maxVal / steps) * i);
                    const y = pad.top + plotH - (plotH * (i / steps));
                    ctx.beginPath();
                    ctx.moveTo(pad.left, y);
                    ctx.lineTo(pad.left + plotW, y);
                    ctx.stroke();
                    ctx.fillText(String(val), 6, y + 4);
                }

                const pts = trendLabels.map((label, idx) => {
                    const val = Number(trendTotals[idx] || 0);
                    const x = trendLabels.length > 1
                        ? pad.left + (idx / (trendLabels.length - 1)) * plotW
                        : pad.left + plotW / 2;
                    const y = pad.top + plotH - (val / maxVal) * plotH;
                    return { label, val, x, y };
                });

                if (pts.length > 0) {
                    ctx.beginPath();
                    pts.forEach((p, i) => {
                        if (i === 0) ctx.moveTo(p.x, p.y);
                        else ctx.lineTo(p.x, p.y);
                    });
                    ctx.strokeStyle = '#0b6658';
                    ctx.lineWidth = 2.5;
                    ctx.stroke();

                    pts.forEach((p) => {
                        ctx.beginPath();
                        ctx.arc(p.x, p.y, 4.5, 0, Math.PI * 2);
                        ctx.fillStyle = '#f59e0b';
                        ctx.fill();
                        ctx.lineWidth = 2;
                        ctx.strokeStyle = '#0b6658';
                        ctx.stroke();

                        ctx.fillStyle = '#102a27';
                        ctx.font = 'bold 11px Segoe UI, sans-serif';
                        ctx.textAlign = 'center';
                        ctx.fillText(String(p.val), p.x, p.y - 9);

                        ctx.fillStyle = '#475569';
                        ctx.font = '10px Segoe UI, sans-serif';
                        ctx.fillText(String(p.label), p.x, pad.top + plotH + 18);
                    });
                    ctx.textAlign = 'left';
                }
            }
        });
    </script>
</body>
</html>