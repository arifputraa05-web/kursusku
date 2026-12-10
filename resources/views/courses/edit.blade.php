@extends('layouts.app')

@section('title', 'Edit Kursus')

@section('content')
@php
    $rawStartDate = old('start_date', $course->start_date);
    $formattedStartDate = empty($rawStartDate)
        ? ''
        : (\Illuminate\Support\Carbon::parse($rawStartDate)->format('Y-m-d'));
    $currentStatus = old('status', $course->status);
@endphp

<style>
    .kk-edit-wrap {
        max-width: 860px;
        margin: 0 auto;
        padding: 28px 16px 48px;
    }
    .kk-edit-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 20px;
    }
    .kk-edit-title {
        margin: 0;
        font-size: 26px;
        font-weight: 800;
        color: #1e293b;
    }
    .kk-btn-back {
        display: inline-flex;
        align-items: center;
        padding: 9px 16px;
        border-radius: 999px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }
    .kk-btn-back:hover {
        background: #f8fafc;
        color: #0f172a;
    }
    .kk-form-card {
        background: #ffffff;
        border: 1px solid #efe6d5;
        border-radius: 20px;
        box-shadow: 0 10px 28px rgba(30, 41, 59, 0.05);
        overflow: hidden;
    }
    .kk-form-body {
        padding: 26px;
    }
    .kk-field {
        margin-bottom: 18px;
    }
    .kk-label {
        display: block;
        margin-bottom: 7px;
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
    }
    .kk-input,
    .kk-textarea,
    .kk-select {
        width: 100%;
        padding: 10px 14px;
        border-radius: 12px;
        border: 1px solid #d6cbb7;
        background: #fffdf9;
        color: #1e293b;
        font-size: 14px;
        font-family: inherit;
    }
    .kk-input:focus,
    .kk-textarea:focus,
    .kk-select:focus {
        outline: none;
        border-color: #f59e0b;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
    }
    .kk-textarea {
        min-height: 110px;
        resize: vertical;
    }
    .kk-grid-2 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px;
    }
    @media (max-width: 680px) {
        .kk-grid-2 {
            grid-template-columns: 1fr;
        }
    }
    .kk-photo-preview {
        margin-bottom: 12px;
        padding: 12px;
        border-radius: 14px;
        background: #fffaf0;
        border: 1px solid #f1e5cd;
    }
    .kk-photo-preview img {
        display: block;
        max-width: 240px;
        max-height: 150px;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        margin-bottom: 8px;
    }
    .kk-photo-preview video {
        display: block;
        width: 100%;
        max-height: 170px;
        border-radius: 10px;
        background: #000000;
        margin-bottom: 8px;
    }
    .kk-help-text {
        font-size: 12.5px;
        color: #64748b;
    }
    .kk-error-text {
        margin-top: 6px;
        font-size: 12.5px;
        font-weight: 600;
        color: #dc2626;
    }
    .kk-form-footer {
        padding: 16px 26px;
        background: #fffaf0;
        border-top: 1px solid #f1e5cd;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .kk-btn-cancel {
        display: inline-flex;
        align-items: center;
        padding: 10px 18px;
        border-radius: 999px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }
    .kk-btn-save {
        display: inline-flex;
        align-items: center;
        padding: 10px 22px;
        border-radius: 999px;
        border: 1px solid #d97706;
        background: #ffb627;
        color: #111827;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
    }
    .kk-btn-save:hover {
        background: #f59e0b;
    }
</style>

<div class="kk-edit-wrap">
    <div class="kk-edit-head">
        <h2 class="kk-edit-title">Edit Kursus</h2>
        <a href="{{ route('courses.index') }}" class="kk-btn-back">Kembali ke Daftar</a>
    </div>

    <form action="{{ route('courses.update', $course) }}" method="POST" enctype="multipart/form-data" class="kk-form-card">
        @csrf
        @method('PUT')

        <div class="kk-form-body">
            <div class="kk-field">
                <label for="code" class="kk-label">Kode Kursus</label>
                <input
                    type="text"
                    id="code"
                    name="code"
                    value="{{ old('code', $course->code) }}"
                    maxlength="20"
                    required
                    class="kk-input"
                >
                @error('code')
                    <div class="kk-error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="kk-field">
                <label for="name" class="kk-label">Nama Kursus</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $course->name) }}"
                    maxlength="120"
                    required
                    class="kk-input"
                >
                @error('name')
                    <div class="kk-error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="kk-field">
                <label for="description" class="kk-label">Deskripsi</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    class="kk-textarea"
                >{{ old('description', $course->description) }}</textarea>
                @error('description')
                    <div class="kk-error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="kk-field">
                <label for="image" class="kk-label">Foto Kursus (JPG, JPEG, PNG, WEBP, Maks. 2MB)</label>
                @if ($course->imageUrl())
                    <div class="kk-photo-preview">
                        <img src="{{ $course->imageUrl() }}" alt="Foto {{ $course->name }}">
                        <div class="kk-help-text">Foto saat ini. Pilih file baru di bawah jika ingin menggantinya.</div>
                    </div>
                @endif
                <input
                    type="file"
                    id="image"
                    name="image"
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    class="kk-input"
                >
                @error('image')
                    <div class="kk-error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="kk-grid-2">
                <div class="kk-field">
                    <label for="icon" class="kk-label">Icon Kursus (PNG, JPG, WEBP, SVG, Maks. 1MB)</label>
                    @if ($course->icon)
                        <div class="kk-photo-preview">
                            <img
                                src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($course->icon) }}"
                                alt="Icon {{ $course->name }}"
                                style="max-width: 72px; max-height: 72px; object-fit: contain;"
                            >
                            <div class="kk-help-text">Icon saat ini. Pilih file baru jika ingin menggantinya.</div>
                        </div>
                    @endif
                    <input
                        type="file"
                        id="icon"
                        name="icon"
                        accept=".png,.jpg,.jpeg,.webp,.svg,image/*"
                        class="kk-input"
                    >
                    @error('icon')
                        <div class="kk-error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="kk-field">
                    <label for="video" class="kk-label">Video Singkat Materi (MP4, WEBM, OGG, Maks. 20MB)</label>
                    @if ($course->video)
                        <div class="kk-photo-preview">
                            <video controls>
                                <source src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($course->video) }}">
                            </video>
                            <div class="kk-help-text">Video saat ini. Pilih file baru jika ingin menggantinya.</div>
                        </div>
                    @endif
                    <input
                        type="file"
                        id="video"
                        name="video"
                        accept=".mp4,.webm,.ogg,video/mp4,video/webm,video/ogg"
                        class="kk-input"
                    >
                    @error('video')
                        <div class="kk-error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="kk-grid-2">
                <div class="kk-field">
                    <label for="fee" class="kk-label">Biaya (Rp)</label>
                    <input
                        type="number"
                        id="fee"
                        name="fee"
                        min="0"
                        value="{{ old('fee', $course->fee) }}"
                        required
                        class="kk-input"
                    >
                    @error('fee')
                        <div class="kk-error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="kk-field">
                    <label for="quota" class="kk-label">Kuota</label>
                    <input
                        type="number"
                        id="quota"
                        name="quota"
                        min="1"
                        max="500"
                        value="{{ old('quota', $course->quota) }}"
                        required
                        class="kk-input"
                    >
                    @error('quota')
                        <div class="kk-error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="kk-grid-2">
                <div class="kk-field">
                    <label for="start_date" class="kk-label">Tanggal Mulai</label>
                    <input
                        type="date"
                        id="start_date"
                        name="start_date"
                        value="{{ $formattedStartDate }}"
                        required
                        class="kk-input"
                    >
                    @error('start_date')
                        <div class="kk-error-text">{{ $message }}</div>
                    @enderror
                </div>

                <div class="kk-field">
                    <label for="status" class="kk-label">Status</label>
                    <select
                        id="status"
                        name="status"
                        required
                        class="kk-select"
                    >
                        @foreach (['draft' => 'Draft', 'open' => 'Open', 'closed' => 'Closed'] as $value => $label)
                            <option value="{{ $value }}" @selected($currentStatus === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <div class="kk-error-text">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="kk-form-footer">
            <a href="{{ route('courses.index') }}" class="kk-btn-cancel">Batal</a>
            <button type="submit" class="kk-btn-save">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection