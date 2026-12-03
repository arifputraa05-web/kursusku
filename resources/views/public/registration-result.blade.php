@extends('layouts.app')

@section('title', 'Hasil Pendaftaran - KursusKu')

@push('styles')
<style>
    .result-wrap {
        max-width: 780px;
        margin: 40px auto;
        padding: 0 20px;
    }

    .result-card {
        background: #ffffff;
        border-radius: 24px;
        border: 1px solid #e2ecec;
        box-shadow: 0 18px 40px rgba(7, 94, 96, 0.1);
        overflow: hidden;
    }

    .result-hero {
        background: linear-gradient(120deg, #075e60, #118b83);
        color: #ffffff;
        padding: 28px 32px;
    }

    .result-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.18);
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.04em;
        margin-bottom: 10px;
    }

    .result-hero h1 {
        margin: 0 0 6px 0;
        font-size: 26px;
        font-weight: 800;
    }

    .result-hero p {
        margin: 0;
        font-size: 14px;
        opacity: 0.92;
    }

    .result-body {
        padding: 30px 32px;
    }

    .alert-ok {
        background-color: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
        padding: 13px 16px;
        border-radius: 12px;
        margin-bottom: 24px;
        font-size: 14px;
        font-weight: 600;
    }

    .profile-box {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 18px;
        border-radius: 18px;
        background-color: #f4faf9;
        border: 1px solid #d9ecea;
        margin-bottom: 24px;
    }

    .profile-photo {
        width: 88px;
        height: 88px;
        border-radius: 16px;
        object-fit: cover;
        border: 2px solid #118b83;
        background: #ffffff;
        flex-shrink: 0;
    }

    .profile-placeholder {
        width: 88px;
        height: 88px;
        border-radius: 16px;
        background: #e6f4f3;
        color: #075e60;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: 800;
        flex-shrink: 0;
    }

    .profile-meta h2 {
        margin: 0 0 4px 0;
        font-size: 20px;
        font-weight: 800;
        color: #075e60;
    }

    .profile-meta p {
        margin: 2px 0;
        font-size: 14px;
        color: #355656;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 180px 1fr;
        row-gap: 14px;
        column-gap: 18px;
        font-size: 14px;
        margin-bottom: 28px;
    }

    .info-grid dt {
        font-weight: 700;
        color: #075e60;
    }

    .info-grid dd {
        margin: 0;
        color: #183b3b;
    }

    .status-tag {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        background-color: #d1fae5;
        color: #065f46;
        font-size: 12px;
        font-weight: 700;
    }

    .result-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .btn-primary-green {
        display: inline-block;
        padding: 12px 20px;
        border-radius: 12px;
        background: linear-gradient(120deg, #075e60, #118b83);
        color: #ffffff;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
    }

    .btn-secondary-green {
        display: inline-block;
        padding: 12px 20px;
        border-radius: 12px;
        background: #ffffff;
        color: #075e60;
        border: 1px solid #cfe3e1;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
    }

    @media (max-width: 600px) {
        .profile-box {
            flex-direction: column;
            text-align: center;
        }

        .info-grid {
            grid-template-columns: 1fr;
            row-gap: 6px;
        }

        .info-grid dd {
            margin-bottom: 10px;
        }
    }
</style>
@endpush

@section('content')
<div class="result-wrap">
    <div class="result-card">
        <div class="result-hero">
            <span class="result-badge">BUKTI PENDAFTARAN</span>
            <h1>Pendaftaran Berhasil</h1>
            <p>Data peserta dan kursus pilihan telah tercatat di sistem KursusKu.</p>
        </div>

        <div class="result-body">
            @if(session('success'))
                <div class="alert-ok">{{ session('success') }}</div>
            @endif

            <div class="profile-box">
                @if($enrollment->participant?->photo)
                    <img src="{{ asset('storage/' . $enrollment->participant->photo) }}"
                         alt="Foto {{ $enrollment->participant->name }}"
                         class="profile-photo">
                @else
                    <div class="profile-placeholder">
                        {{ strtoupper(substr($enrollment->participant?->name ?? 'P', 0, 1)) }}
                    </div>
                @endif

                <div class="profile-meta">
                    <h2>{{ $enrollment->participant?->name }}</h2>
                    <p>{{ $enrollment->participant?->email }}</p>
                    <p>{{ $enrollment->participant?->phone ?: 'No. HP tidak diisi' }}</p>
                </div>
            </div>

            <dl class="info-grid">
                <dt>Course Dipilih</dt>
                <dd>
                    <strong>{{ $enrollment->course?->code }}</strong> - {{ $enrollment->course?->name }}
                </dd>

                <dt>Biaya Kursus</dt>
                <dd>Rp {{ number_format($enrollment->course?->fee ?? 0, 0, ',', '.') }}</dd>

                <dt>Tanggal Mulai</dt>
                <dd>{{ $enrollment->course?->start_date?->format('d-m-Y') ?? '-' }}</dd>

                <dt>Status Pendaftaran</dt>
                <dd><span class="status-tag">{{ ucfirst($enrollment->status) }}</span></dd>
            </dl>

            <div class="result-actions">
                <a href="{{ route('public.register.create') }}" class="btn-primary-green">
                    + Daftar Peserta Lain
                </a>
                <a href="{{ url('/') }}" class="btn-secondary-green">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection