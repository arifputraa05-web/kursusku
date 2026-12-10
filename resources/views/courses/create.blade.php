@extends('layouts.app')

@section('title', 'Tambah Kursus - KursusKu')

@section('content')
<main class="kursusku-home">
    <div class="form-wrap" style="max-width: 850px; margin: 40px auto; padding: 0 20px;">
        <div class="form-card" style="background: #ffffff; border-radius: 24px; box-shadow: 0 15px 35px rgba(7, 94, 96, 0.08); overflow: hidden; border: 1px solid #e2ecec;">
            <div style="background: linear-gradient(120deg, #075e60, #118b83); padding: 40px 45px; color: #ffffff;">
                <span style="display: inline-block; color: #ffbd38; font-size: 13px; font-weight: 800; letter-spacing: 2px; margin-bottom: 8px;">
                    ✦ MANAJEMEN KURSUS KURSUSKU
                </span>
                <h1 style="font-size: 32px; font-weight: 800; color: #ffffff; margin-bottom: 8px;">
                    Tambah Kursus Baru
                </h1>
                <p style="color: #e5ffff; font-size: 15px; line-height: 1.6; max-width: 600px;">
                    Lengkapi data, foto, icon, dan video singkat kursus di bawah ini untuk menambah program baru ke sistem KursusKu.
                </p>
            </div>

            <div style="padding: 45px;">
                @if (session('error'))
                    <div class="alert-err">{{ session('error') }}</div>
                @endif
                @if (session('success'))
                    <div class="alert-ok">{{ session('success') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert-err">
                        @foreach ($errors->all() as $e)
                            <div>{{ $e }}</div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('courses.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-grid">
                        <div>
                            <label for="code">Kode Kursus</label>
                            <input id="code" type="text" name="code" value="{{ old('code') }}" maxlength="20" required placeholder="Contoh: WEB-102">
                        </div>
                        <div>
                            <label for="name">Nama Kursus</label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" maxlength="120" required placeholder="Masukkan nama kursus">
                        </div>
                        <div class="full">
                            <label for="description">Deskripsi</label>
                            <textarea id="description" name="description" rows="4" maxlength="2000" placeholder="Tuliskan deskripsi singkat kursus...">{{ old('description') }}</textarea>
                        </div>
                        <div class="full">
                            <label for="image">Foto Kursus (Opsional - JPG, JPEG, PNG, WEBP, Maks. 2MB)</label>
                            <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        </div>
                        <div>
                            <label for="icon">Icon Kursus (Opsional - PNG, JPG, WEBP, SVG, Maks. 1MB)</label>
                            <input id="icon" type="file" name="icon" accept=".png,.jpg,.jpeg,.webp,.svg,image/*">
                        </div>
                        <div>
                            <label for="video">Video Singkat Materi (Opsional - MP4, WEBM, OGG, Maks. 20MB)</label>
                            <input id="video" type="file" name="video" accept=".mp4,.webm,.ogg,video/mp4,video/webm,video/ogg">
                        </div>
                        <div>
                            <label for="fee">Biaya Kursus (Rp)</label>
                            <input id="fee" type="number" name="fee" min="0" value="{{ old('fee', 0) }}" required placeholder="Contoh: 150000">
                        </div>
                        <div>
                            <label for="quota">Kuota Peserta</label>
                            <input id="quota" type="number" name="quota" min="1" max="500" value="{{ old('quota', 25) }}" required placeholder="Contoh: 25">
                        </div>
                        <div>
                            <label for="start_date">Tanggal Mulai</label>
                            <input id="start_date" type="date" name="start_date" value="{{ old('start_date') }}" required>
                        </div>
                        <div>
                            <label for="status">Status Kursus</label>
                            <select id="status" name="status" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="draft" @selected(old('status') === 'draft')>Draft</option>
                                <option value="open" @selected(old('status') === 'open')>Open</option>
                                <option value="closed" @selected(old('status') === 'closed')>Closed</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions" style="margin-top: 35px; display: flex; gap: 15px; align-items: center;">
                        <button type="submit" class="btn-primary" style="border: none; cursor: pointer; font-family: 'Poppins', sans-serif; font-size: 15px;">
                            Simpan Kursus →
                        </button>
                        <a href="{{ route('courses.index') }}" class="btn-secondary" style="background: transparent; border: 2px solid #075e60; color: #075e60; padding: 15px 28px; border-radius: 50px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; transition: 0.3s;">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection