@extends('layouts.app')

@section('title', 'Detail Kursus')

@push('styles')
<style>
    .detail-wrap {
        max-width: 860px;
        margin: 36px auto;
        padding: 0 20px;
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

    .detail-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
        margin-bottom: 22px;
    }

    .detail-head h1 {
        margin: 0 0 4px 0;
        font-size: 26px;
        font-weight: 800;
        color: #075e60;
    }

    .detail-subtitle {
        margin: 0;
        font-size: 14px;
        color: #527070;
        font-weight: 600;
    }

    .detail-actions {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .btn-back {
        display: inline-block;
        padding: 10px 16px;
        border-radius: 12px;
        background-color: #ffffff;
        color: #075e60;
        border: 1px solid #cfe3e1;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        transition: background-color 0.2s ease;
    }

    .btn-back:hover {
        background-color: #f0f9f8;
    }

    .btn-edit-main {
        display: inline-block;
        padding: 10px 18px;
        border-radius: 12px;
        background: linear-gradient(120deg, #075e60, #118b83);
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 6px 16px rgba(17, 139, 131, 0.22);
        transition: transform 0.2s ease, opacity 0.2s ease;
    }

    .btn-edit-main:hover {
        transform: translateY(-1px);
        opacity: 0.95;
    }

    .detail-card {
        background: #ffffff;
        border-radius: 22px;
        border: 1px solid #e2ecec;
        box-shadow: 0 14px 32px rgba(7, 94, 96, 0.08);
        padding: 28px 32px;
    }

    .course-banner-box {
        margin-bottom: 24px;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #e2ecec;
        background-color: #f4faf9;
    }

    .course-banner-img {
        display: block;
        width: 100%;
        max-height: 320px;
        object-fit: cover;
    }

    .course-banner-placeholder {
        padding: 36px 20px;
        text-align: center;
        color: #527070;
        font-size: 14px;
        font-weight: 600;
    }

    .course-video-title {
        font-size: 13px;
        font-weight: 700;
        color: #075e60;
        margin-bottom: 10px;
    }

    .course-video-player {
        display: block;
        width: 100%;
        max-height: 340px;
        border-radius: 12px;
        background-color: #000000;
    }

    .course-icon-thumb {
        width: 44px;
        height: 44px;
        object-fit: contain;
        border-radius: 8px;
        border: 1px solid #e2ecec;
        padding: 4px;
        background-color: #f8fafc;
    }

    .detail-list {
        margin: 0;
        display: grid;
        grid-template-columns: 200px 1fr;
        row-gap: 16px;
        column-gap: 20px;
        font-size: 14px;
    }

    .detail-list dt {
        font-weight: 700;
        color: #075e60;
        margin: 0;
    }

    .detail-list dd {
        margin: 0;
        color: #183b3b;
        line-height: 1.55;
    }

    .status-pill {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        background-color: #e6f4f3;
        color: #075e60;
    }

    @media (max-width: 640px) {
        .detail-card {
            padding: 20px;
        }

        .detail-list {
            grid-template-columns: 1fr;
            row-gap: 6px;
        }

        .detail-list dd {
            margin-bottom: 10px;
        }
    }
</style>
@endpush

@section('content')
<div class="detail-wrap">
    @if (session('success'))
        <div class="alert-ok" role="alert">{{ session('success') }}</div>
    @endif

    <div class="detail-head">
        <div>
            <h1>Detail Kursus</h1>
            <p class="detail-subtitle">{{ $course->code }} - {{ $course->name }}</p>
        </div>
        <div class="detail-actions">
            <a href="{{ route('courses.index') }}" class="btn-back">Kembali</a>
            <a href="{{ route('courses.edit', $course) }}" class="btn-edit-main">Edit</a>
        </div>
    </div>

    <div class="detail-card">
        <div class="course-banner-box">
            @if ($course->imageUrl())
                <img
                    src="{{ $course->imageUrl() }}"
                    alt="Foto {{ $course->name }}"
                    class="course-banner-img"
                >
            @else
                <div class="course-banner-placeholder">
                    Belum ada foto kursus yang diunggah.
                </div>
            @endif
        </div>

        @if ($course->video)
            <div class="course-banner-box" style="padding: 16px;">
                <div class="course-video-title">Video Singkat Materi Kursus</div>
                <video controls class="course-video-player">
                    <source src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($course->video) }}">
                    Browser Anda tidak mendukung pemutar video HTML5.
                </video>
            </div>
        @endif

        <dl class="detail-list">
            <dt>Icon</dt>
            <dd>
                @if ($course->icon)
                    <img
                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($course->icon) }}"
                        alt="Icon {{ $course->name }}"
                        class="course-icon-thumb"
                    >
                @else
                    -
                @endif
            </dd>

            <dt>Kode</dt>
            <dd><strong>{{ $course->code }}</strong></dd>

            <dt>Nama</dt>
            <dd>{{ $course->name }}</dd>

            <dt>Deskripsi</dt>
            <dd>{{ $course->description ?: '-' }}</dd>

            <dt>Biaya</dt>
            <dd>Rp {{ number_format($course->fee, 0, ',', '.') }}</dd>

            <dt>Kuota</dt>
            <dd>{{ $course->quota }} peserta</dd>

            <dt>Jumlah Pendaftar</dt>
            <dd>{{ $course->enrollments_count ?? $course->enrollments()->count() }} peserta</dd>

            <dt>Tanggal Mulai</dt>
            <dd>{{ $course->start_date?->format('d-m-Y') ?: '-' }}</dd>

            <dt>Status</dt>
            <dd><span class="status-pill">{{ ucfirst($course->status) }}</span></dd>
        </dl>
    </div>
</div>
@endsection