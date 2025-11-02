@extends('layouts.main')

@section('content')
@php
    // Data user & profil
    $displayName = $user->name ?? 'User';
    $profile     = $user->profile ?? null;

    // Inisial avatar
    $parts = preg_split('/\s+/', trim($displayName));
    $initials = '';
    foreach ($parts as $i => $part) {
        if ($i < 2 && strlen($part)) $initials .= mb_strtoupper(mb_substr($part, 0, 1));
    }
    if ($initials === '') $initials = 'US';

    // Gender text (dari profile->gender: 'L' atau 'P')
    $gender = '-';
    if ($profile && $profile->gender !== null) {
        $gender = $profile->gender === 'L' ? 'Laki-laki' : ($profile->gender === 'P' ? 'Perempuan' : '-');
    }
@endphp

<style>
    /* ====== Hero Styling ====== */
    .profile-hero{
        background: linear-gradient(135deg, #0ea5e9 0%, #6366f1 100%);
        border-radius: 18px;
        padding: 24px 20px;
        color: #fff;
        position: relative;
        overflow: hidden;
        margin-top: 8px;
    }
    .profile-hero::after{
        content:''; position:absolute; right:-60px; top:-60px;
        width:180px; height:180px; background: rgba(255,255,255,0.15);
        filter: blur(8px); border-radius: 50%;
    }
    .avatar{
        width: 70px; height: 70px; border-radius: 50%;
        background: rgba(255,255,255,0.18);
        display:flex; align-items:center; justify-content:center;
        font-weight: 700; font-size: 24px;
        backdrop-filter: blur(2px);
        border: 2px solid rgba(255,255,255,0.35);
    }
    .hero-name{ font-size: 20px; font-weight: 700; letter-spacing:.2px; }
    .hero-sub{ opacity:.95; }
    .chip{
        display:inline-block; padding:6px 10px; border-radius:999px;
        background: rgba(255,255,255,0.18); color:#fff; font-size:12px; font-weight:600;
        border:1px solid rgba(255,255,255,0.35); margin-right:6px;
    }

    /* ====== Form/Card ====== */
    .card {
        border: 1px solid #eef0f4;
        border-radius: 16px;
        box-shadow: 0 6px 14px rgba(20, 37, 63, .06);
    }
    .form-label { font-weight: 600; }
</style>

<section class="dashboard">
    <div class="top">
        <i class="uil uil-bars sidebar-toggle"></i>
        <div class="search-box">
            <i class="uil uil-search"></i>
            <input type="text" placeholder="Search here...">
        </div>
        <img src="/images/profil.png" alt="">
    </div>

    <div class="dash-content">
        {{-- HERO --}}
        <div class="profile-hero mb-4 mt-3">
            <div class="row align-items-center g-3">
                <div class="col-auto">
                    <div class="avatar">{{ $initials }}</div>
                </div>
                <div class="col">
                    <div class="hero-name">{{ $displayName }}</div>
                    {{-- NIP tidak ada di skema kita. Kalau mau tampilkan email: --}}
                    <div class="hero-sub">Email: <strong>{{ $user->email }}</strong></div>
                    <div class="mt-2">
                        <span class="chip"><i class="uil uil-user"></i> Peserta</span>
                        <span class="chip"><i class="uil uil-venus-mars"></i> {{ $gender }}</span>
                        @if($profile && $profile->institution)
                            <span class="chip"><i class="uil uil-graduation-cap"></i> {{ $profile->institution }}</span>
                        @endif
                    </div>
                </div>
                <div class="col-12 col-md-auto text-md-end mt-2 mt-md-0">
                    <a href="{{ route('user.apply.form') }}" class="btn btn-light">
                        <i class="uil uil-file-plus-alt"></i> Ajukan Magang
                    </a>
                </div>
            </div>
        </div>

        {{-- FORMULIR PENGAJUAN DI DASHBOARD --}}
        <section class="container py-3">
            <h4 class="mb-3">Formulir Pengajuan Magang</h4>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <div class="fw-bold mb-1">Periksa kembali input Anda:</div>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card p-3">
                <form method="POST" action="{{ route('user.apply.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Pendaftar</label>
                            <input type="text" name="applicant_name" class="form-control"
                                   value="{{ old('applicant_name', $displayName) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Asal Sekolah/Kampus</label>
                            <input type="text" name="school_origin" class="form-control"
                                   value="{{ old('school_origin') }}" placeholder="Contoh: UINSU / SMAN 1 ..." required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Tanggal Mulai</label>
                            <input type="date" name="start_date" class="form-control"
                                   value="{{ old('start_date') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tanggal Selesai</label>
                            <input type="date" name="end_date" class="form-control"
                                   value="{{ old('end_date') }}" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label">Surat Pengantar Magang (PDF/JPG/PNG, maks 2MB)</label>
                            <input type="file" name="letter" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                        </div>
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <a href="{{ route('user.index') }}" class="btn btn-light">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="uil uil-upload me-1"></i> Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>
</section>
@endsection
