@extends('layouts.app')

@section('title', 'Daftar Kursus')

@section('content')
@php
    $keyword = $search ?? request('q');
    $selectedStatus = $status ?? request('status');
@endphp

<style>
    .kk-courses-wrapper {
        max-width: 1140px;
        margin: 0 auto;
        padding: 28px 16px 48px;
    }
    .kk-page-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        margin-bottom: 22px;
    }
    .kk-page-title {
        margin: 0 0 4px 0;
        font-size: 28px;
        font-weight: 800;
        color: #1e293b;
        letter-spacing: -0.02em;
    }
    .kk-page-subtitle {
        margin: 0;
        font-size: 14px;
        color: #64748b;
    }
    .kk-head-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .kk-btn-staff {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 18px;
        border-radius: 999px;
        background-color: #16a34a;
        color: #ffffff;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        border: 1px solid #15803d;
    }
    .kk-btn-staff:hover {
        background-color: #15803d;
        color: #ffffff;
    }
    .kk-btn-add {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 20px;
        border-radius: 999px;
        background-color: #ffb627;
        color: #1e293b;
        font-weight: 700;
        font-size: 14px;
        text-decoration: none;
        border: 1px solid #f59e0b;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);
    }
    .kk-btn-add:hover {
        background-color: #f59e0b;
        color: #111827;
    }
    .kk-panel {
        background-color: #ffffff;
        border: 1px solid #efe6d5;
        border-radius: 20px;
        box-shadow: 0 10px 28px rgba(30, 41, 59, 0.05);
        overflow: hidden;
    }
    .kk-panel-head {
        padding: 16px 24px;
        background: linear-gradient(90deg, #fff8e7 0%, #fffdf8 100%);
        border-bottom: 1px solid #f2e8d5;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }
    .kk-panel-head h5 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
    }
    .kk-count-pill {
        background-color: #fef3c7;
        color: #92400e;
        font-size: 12px;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 999px;
    }
    .kk-panel-body {
        padding: 22px 24px;
    }
    .kk-filter-row {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }
    .kk-search-input {
        flex: 1;
        min-width: 240px;
        height: 42px;
        padding: 0 14px;
        border-radius: 12px;
        border: 1px solid #e4dac7;
        background-color: #fffdf9;
        color: #1e293b;
        font-size: 14px;
    }
    .kk-status-select {
        min-width: 170px;
        height: 42px;
        padding: 0 14px;
        border-radius: 12px;
        border: 1px solid #e4dac7;
        background-color: #fffdf9;
        color: #1e293b;
        font-size: 14px;
    }
    .kk-search-input:focus,
    .kk-status-select:focus {
        outline: none;
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        background-color: #ffffff;
    }
    .kk-btn-filter {
        height: 42px;
        padding: 0 20px;
        border-radius: 12px;
        border: none;
        background-color: #1e293b;
        color: #ffffff;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }
    .kk-btn-filter:hover {
        background-color: #0f172a;
    }
    .kk-btn-reset {
        height: 42px;
        padding: 0 16px;
        border-radius: 12px;
        border: 1px solid #e2d9c8;
        background-color: #fbf6eb;
        color: #475569;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
    }
    .kk-table-box {
        width: 100%;
        overflow-x: auto;
        border-radius: 14px;
        border: 1px solid #f1e9d8;
    }
    .kk-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }
    .kk-table th {
        background-color: #fef3c7;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 13px 16px;
        text-align: left;
        border-bottom: 1px solid #efe1c4;
        white-space: nowrap;
    }
    .kk-table td {
        padding: 13px 16px;
        font-size: 14px;
        color: #334155;
        border-bottom: 1px solid #f6f1e6;
        vertical-align: middle;
    }
    .kk-table tbody tr:last-child td {
        border-bottom: none;
    }
    .kk-table tbody tr:hover {
        background-color: #fffdf7;
    }
    .kk-code {
        display: inline-block;
        background-color: #fef3c7;
        color: #92400e;
        font-weight: 700;
        font-size: 12px;
        padding: 4px 10px;
        border-radius: 8px;
    }
    .kk-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }
    .kk-badge-open {
        background-color: #dcfce7;
        color: #166534;
    }
    .kk-badge-closed {
        background-color: #fee2e2;
        color: #991b1b;
    }
    .kk-badge-draft {
        background-color: #f1f5f9;
        color: #475569;
    }
    .kk-actions {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .kk-act-btn {
        padding: 5px 11px;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        border: none;
        cursor: pointer;
        display: inline-block;
    }
    .kk-act-detail {
        background-color: #e0f2fe;
        color: #0369a1;
    }
    .kk-act-edit {
        background-color: #fef3c7;
        color: #92400e;
    }
    .kk-act-delete {
        background-color: #fee2e2;
        color: #b91c1c;
    }
    .kk-alert {
        padding: 12px 16px;
        border-radius: 12px;
        margin-bottom: 18px;
        font-size: 14px;
        font-weight: 500;
    }
    .kk-alert-ok {
        background-color: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
    }
    .kk-alert-err {
        background-color: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }
    .kk-pagination-wrap {
        margin-top: 18px;
        padding-top: 14px;
        border-top: 1px solid #f2e8d5;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .kk-pagination-info {
        font-size: 13px;
        color: #64748b;
    }
    .kk-pagination-links nav {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .kk-pagination-links nav > div:first-child {
        display: none;
    }
    .kk-pagination-links ul.pagination {
        list-style: none !important;
        display: flex !important;
        flex-wrap: wrap !important;
        align-items: center !important;
        gap: 6px !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    .kk-pagination-links ul.pagination li {
        list-style: none !important;
        display: inline-flex !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    .kk-pagination-links ul.pagination li a,
    .kk-pagination-links ul.pagination li span.page-link {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        min-width: 36px;
        height: 36px;
        padding: 0 11px;
        border-radius: 10px !important;
        border: 1px solid #e6dcc8 !important;
        background-color: #fffdf8 !important;
        color: #334155 !important;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none !important;
    }
    .kk-pagination-links ul.pagination li a:hover {
        background-color: #fef3c7 !important;
        border-color: #f59e0b !important;
        color: #1e293b !important;
    }
    .kk-pagination-links ul.pagination li.active span.page-link,
    .kk-pagination-links ul.pagination li.active span {
        background-color: #ffb627 !important;
        border-color: #f59e0b !important;
        color: #1e293b !important;
        font-weight: 800;
    }
    .kk-pagination-links ul.pagination li.disabled span.page-link,
    .kk-pagination-links ul.pagination li.disabled span {
        background-color: #f8f5ee !important;
        color: #94a3b8 !important;
        border-color: #efe8d8 !important;
    }
    .kk-pagination-links svg {
        width: 16px !important;
        height: 16px !important;
    }
</style>

<div class="kk-courses-wrapper">
    <div class="kk-page-head">
        <div>
            <h2 class="kk-page-title">Daftar Kursus</h2>
            <p class="kk-page-subtitle">Kelola data kursus yang tersedia.</p>
        </div>

        <div class="kk-head-actions">
            @if(auth()->check() && auth()->user()->role === 'admin')
                <a href="{{ route('staff.index') }}" class="kk-btn-staff">
                    Kelola Staff
                </a>
            @endif

            <a href="{{ route('courses.create') }}" class="kk-btn-add">
                + Tambah Kursus
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="kk-alert kk-alert-ok alert alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="kk-alert kk-alert-err">
            {{ session('error') }}
        </div>
    @endif

    <div class="kk-panel">
        <div class="kk-panel-head">
            <h5>Data Kursus</h5>
            <span class="kk-count-pill">Total {{ $courses->total() }} Kursus</span>
        </div>

        <div class="kk-panel-body">
            <form method="GET" action="{{ route('courses.index') }}" class="kk-filter-row">
                <input type="search"
                       id="live-search"
                       name="q"
                       value="{{ $keyword }}"
                       class="kk-search-input"
                       placeholder="Cari kode atau nama kursus">

                <select id="status-filter" name="status" class="kk-status-select">
                    <option value="">Semua status</option>
                    <option value="open" @selected($selectedStatus === 'open')>Open</option>
                    <option value="closed" @selected($selectedStatus === 'closed')>Closed</option>
                    <option value="draft" @selected($selectedStatus === 'draft')>Draft</option>
                </select>

                <button type="submit" class="kk-btn-filter">Cari</button>
                <a href="{{ route('courses.index') }}" class="kk-btn-reset">Reset</a>
            </form>

            @include('courses._results')
        </div>
    </div>
</div>
@endsection