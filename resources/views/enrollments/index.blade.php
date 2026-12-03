@extends('layouts.app')

@section('title', 'Laporan Pendaftaran')

@push('styles')
<style>
    .page-wrap {
        max-width: 1200px;
        margin: 36px auto;
        padding: 0 20px;
    }

    .page-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 22px;
    }

    .page-head h2 {
        margin: 0;
        font-size: 26px;
        font-weight: 800;
        color: #075e60;
    }

    .page-sub {
        margin: 4px 0 0;
        font-size: 14px;
        color: #527979;
    }

    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 11px 18px;
        border-radius: 12px;
        background: linear-gradient(120deg, #075e60, #118b83);
        color: #ffffff;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        box-shadow: 0 6px 16px rgba(17, 139, 131, 0.22);
        transition: transform 0.2s ease, opacity 0.2s ease;
    }

    .btn-add:hover {
        transform: translateY(-1px);
        opacity: 0.95;
    }

    .alert-ok {
        background-color: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
        padding: 14px 18px;
        border-radius: 12px;
        margin-bottom: 20px;
        font-size: 14px;
        font-weight: 600;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 16px;
        margin-bottom: 22px;
    }

    .summary-card {
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid #d7ecea;
        padding: 18px 20px;
        box-shadow: 0 10px 24px rgba(7, 94, 96, 0.06);
        border-left: 5px solid #118b83;
    }

    .summary-label {
        font-size: 13px;
        font-weight: 700;
        color: #4f7777;
        margin-bottom: 6px;
    }

    .summary-value {
        font-size: 28px;
        font-weight: 800;
        color: #075e60;
        line-height: 1.1;
    }

    .table-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid #e2ecec;
        box-shadow: 0 14px 32px rgba(7, 94, 96, 0.08);
        overflow: hidden;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
        color: #183b3b;
    }

    .report-table thead th {
        background-color: #e6f4f3;
        color: #075e60;
        font-weight: 700;
        text-align: left;
        padding: 14px 16px;
        border-bottom: 2px solid #cbe4e2;
        white-space: nowrap;
    }

    .report-table tbody td {
        padding: 13px 16px;
        border-bottom: 1px solid #edf3f3;
        vertical-align: middle;
    }

    .report-table tbody tr:hover {
        background-color: #f7fcfc;
    }

    .report-table tbody tr:last-child td {
        border-bottom: none;
    }

    .participant-box {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .participant-photo {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        object-fit: cover;
        border: 2px solid #cbe4e2;
        background-color: #e6f4f3;
        flex-shrink: 0;
    }

    .participant-avatar-fallback {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, #075e60, #118b83);
        color: #ffffff;
        font-weight: 800;
        font-size: 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .participant-name {
        font-weight: 700;
        color: #0f2f2f;
        line-height: 1.3;
    }

    .participant-meta {
        font-size: 12px;
        color: #5f7d7d;
        margin-top: 2px;
    }

    .course-code {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 6px;
        background-color: #eef7f6;
        color: #075e60;
        font-size: 11px;
        font-weight: 800;
        margin-bottom: 3px;
    }

    .badge-status {
        display: inline-block;
        padding: 4px 11px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        background-color: #d1fae5;
        color: #065f46;
    }

    .action-group {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        align-items: center;
    }

    .action-group form {
        margin: 0;
    }

    .btn-act {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        border: none;
        cursor: pointer;
        transition: opacity 0.2s ease;
    }

    .btn-act:hover {
        opacity: 0.88;
    }

    .btn-edit {
        background-color: #fef3c7;
        color: #92400e;
    }

    .btn-delete {
        background-color: #fee2e2;
        color: #991b1b;
    }

    .empty-row {
        text-align: center;
        padding: 32px 16px !important;
        color: #64748b;
    }
</style>
@endpush

@section('content')
@php
    $totalEnrollments = $stats['total_enrollments'] ?? $enrollments->count();
    $totalParticipants = $stats['total_participants'] ?? $enrollments->pluck('participant_id')->filter()->unique()->count();
    $totalCourses = $stats['total_courses'] ?? (isset($courses) ? $courses->count() : $enrollments->pluck('course_id')->filter()->unique()->count());
@endphp

<div class="page-wrap">
    <div class="page-head">
        <div>
            <h2>Laporan Pendaftaran</h2>
            <p class="page-sub">Rekap data peserta dan kursus yang telah didaftarkan beserta detail pilihan.</p>
        </div>

        <a href="{{ route('enrollments.create') }}" class="btn-add">
            + Tambah Pendaftaran
        </a>
    </div>

    @if(session('success'))
        <div class="alert-ok">
            {{ session('success') }}
        </div>
    @endif

    <div class="summary-grid">
        <div class="summary-card">
            <div class="summary-label">Total Pendaftaran</div>
            <div class="summary-value">{{ $totalEnrollments }}</div>
        </div>
        <div class="summary-card">
            <div class="summary-label">Total Peserta Terdaftar</div>
            <div class="summary-value">{{ $totalParticipants }}</div>
        </div>
        <div class="summary-card">
            <div class="summary-label">Total Kursus</div>
            <div class="summary-value">{{ $totalCourses }}</div>
        </div>
    </div>

    <div class="table-card">
        <div class="table-responsive">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Peserta & Foto</th>
                        <th>Kontak</th>
                        <th>Course</th>
                        <th>Biaya</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($enrollments as $enrollment)
                        @php
                            $participant = $enrollment->participant;
                            $course = $enrollment->course;
                            $rawPhoto = $participant->photo
                                ?? $participant->foto
                                ?? $participant->avatar
                                ?? $participant->image
                                ?? null;

                            $photoUrl = null;
                            if ($rawPhoto) {
                                $cleanPath = ltrim($rawPhoto, '/');
                                if (\Illuminate\Support\Str::startsWith($cleanPath, ['http://', 'https://'])) {
                                    $photoUrl = $cleanPath;
                                } elseif (\Illuminate\Support\Str::startsWith($cleanPath, ['storage/', 'uploads/', 'images/'])) {
                                    $photoUrl = asset($cleanPath);
                                } else {
                                    $photoUrl = asset('storage/' . $cleanPath);
                                }
                            }

                            $nameText = $participant->name ?? 'Peserta';
                            $initials = collect(explode(' ', trim($nameText)))
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
                                ->implode('');
                        @endphp
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="participant-box">
                                    @if($photoUrl)
                                        <img src="{{ $photoUrl }}"
                                             alt="Foto {{ $nameText }}"
                                             class="participant-photo"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
                                        <span class="participant-avatar-fallback" style="display: none;">{{ $initials ?: 'P' }}</span>
                                    @else
                                        <span class="participant-avatar-fallback">{{ $initials ?: 'P' }}</span>
                                    @endif

                                    <div>
                                        <div class="participant-name">{{ $nameText }}</div>
                                        <div class="participant-meta">ID Pendaftaran #{{ $enrollment->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div>{{ $participant->email ?? '-' }}</div>
                                <div class="participant-meta">{{ $participant->phone ?? $participant->no_hp ?? '-' }}</div>
                            </td>
                            <td>
                                @if($course)
                                    @if(!empty($course->code))
                                        <div class="course-code">{{ $course->code }}</div><br>
                                    @endif
                                    <strong>{{ $course->name }}</strong>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($course && isset($course->fee))
                                    Rp {{ number_format($course->fee, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ optional($enrollment->created_at)->format('d-m-Y') ?? '-' }}</td>
                            <td>
                                <span class="badge-status">{{ ucfirst($enrollment->status ?? 'registered') }}</span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('enrollments.edit', $enrollment->id) }}" class="btn-act btn-edit">
                                        Edit
                                    </a>

                                    @if(auth()->check() && auth()->user()->role === 'admin')
                                        <form action="{{ route('enrollments.destroy', $enrollment->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus data pendaftaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-act btn-delete">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-row">
                                Belum ada data pendaftaran peserta.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection