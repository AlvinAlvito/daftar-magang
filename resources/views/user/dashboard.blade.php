@extends('layouts.main')

@section('content')
@php
    // Inisial untuk avatar
    $displayName = $user->name ?? 'User';
    $parts = preg_split('/\s+/', trim($displayName));
    $initials = '';
    foreach ($parts as $i => $part) {
        if ($i < 2 && strlen($part)) $initials .= mb_strtoupper(mb_substr($part,0,1));
    }
    if ($initials === '') $initials = 'US';
@endphp

<style>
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

    .card{ border:1px solid #eef0f4; border-radius:16px; box-shadow:0 6px 14px rgba(20,37,63,.06); height:100%; }
    .stat-title{ color:#64748b; font-weight:700; font-size:13px; }
    .stat-value{ font-size:28px; font-weight:800; color:#0f172a; }
    .stat-acc{ color:#16a34a; } .stat-rej{ color:#dc2626; }
    .btn-soft{ border-radius:10px; border:1px solid #e8ecf2; background:#f8fafc; color:#0f172a; font-weight:600; }
    .btn-soft:hover{ background:#eef3f9; }
    .table thead th{ font-weight:700; color:#334155; }
    .badge{ font-weight:700; letter-spacing:.2px; }
    .text-muted-why{ color:#94a3b8; font-style: italic; }
</style>

<section class="dashboard">
    <div class="top d-flex align-items-center justify-content-between mb-3">
        <div class="search-box d-flex align-items-center gap-2">
            <i class="uil uil-search"></i>
            <input type="text" class="form-control form-control-sm" placeholder="Cari pengajuan...">
        </div>
        <img src="/images/profil.png" alt="" style="height:36px;width:36px;object-fit:cover;border-radius:50%;">
    </div>

    <div class="dash-content">
        {{-- HERO --}}
        <div class="profile-hero mb-4">
            <div class="row align-items-center g-3">
                <div class="col-auto">
                    <div class="avatar">{{ $initials }}</div>
                </div>
                <div class="col">
                    <div class="hero-name">{{ $displayName }}</div>
                    <div class="hero-sub">Selamat datang di Dashboard Peserta Magang 👋</div>
                    <div class="mt-2">
                        <span class="chip"><i class="uil uil-user"></i> Peserta</span>
                        <span class="chip"><i class="uil uil-file-plus-alt"></i> Ajukan Magang dengan mudah</span>
                    </div>
                </div>
                <div class="col-12 col-md-auto text-md-end mt-2 mt-md-0">
                    {{-- Arahkan ke halaman formulir pendaftaran magang milikmu --}}
                    <a href="{{ route('user.apply.form') }}" class="btn btn-light">
                        <i class="uil uil-file-plus-alt"></i> Formulir Magang Saya
                    </a>
                </div>
            </div>
        </div>

        {{-- Kartu ringkas --}}
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="card p-3 d-flex flex-row align-items-center gap-3">
                    <div class="icon-wrapper bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                        <i class="uil uil-files-landscapes fs-3"></i>
                    </div>
                    <div>
                        <div class="stat-title">Total Pengajuan</div>
                        <div class="stat-value">{{ $total }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card p-3 d-flex flex-row align-items-center gap-3">
                    <div class="icon-wrapper bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                        <i class="uil uil-history fs-3"></i>
                    </div>
                    <div>
                        <div class="stat-title">Menunggu</div>
                        <div class="stat-value">{{ $pending }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card p-3 d-flex flex-row align-items-center gap-3">
                    <div class="icon-wrapper bg-success bg-opacity-10 text-success rounded-3 p-3">
                        <i class="uil uil-check-circle fs-3"></i>
                    </div>
                    <div>
                        <div class="stat-title">Diterima</div>
                        <div class="stat-value stat-acc">{{ $accepted }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card p-3 d-flex flex-row align-items-center gap-3">
                    <div class="icon-wrapper bg-danger bg-opacity-10 text-danger rounded-3 p-3">
                        <i class="uil uil-times-circle fs-3"></i>
                    </div>
                    <div>
                        <div class="stat-title">Ditolak</div>
                        <div class="stat-value stat-rej">{{ $rejected }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Aktivitas terbaru --}}
        <div class="activity mt-4">
            <div class="title d-flex align-items-center gap-2 mb-2">
                <i class="uil uil-clipboard-notes"></i>
                <span class="text fw-bold">Pengajuan Magang Terbaru</span>
            </div>

            <div class="text-end mb-2">
                <a href="{{ route('user.apply.form') }}" class="btn btn-sm btn-primary">
                    <i class="uil uil-file-plus-alt"></i> Kelola Pengajuan
                </a>
            </div>

            <div class="card p-3">
                <table class="table table-hover table-striped align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Instansi</th>
                            <th>Periode</th>
                            <th>Surat Magang</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($terbaru as $a)
                            @php
                                $badge = ['pending'=>'secondary','accepted'=>'success','rejected'=>'danger'][$a->status] ?? 'secondary';
                            @endphp
                            <tr>
                                <td class="fw-semibold">{{ $a->applicant_name }}</td>
                                <td>{{ $a->school_origin }}</td>
                                <td>{{ \Carbon\Carbon::parse($a->start_date)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($a->end_date)->format('d/m/Y') }}</td>
                                <td>
                                    @if($a->letter_path)
                                        <a href="{{ asset($a->letter_path) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                            <i class="uil uil-file"></i> Lihat
                                        </a>
                                    @else
                                        <span class="text-muted small">Belum diunggah</span>
                                    @endif
                                </td>
                                <td><span class="badge bg-{{ $badge }}">{{ ucfirst($a->status) }}</span></td>
                                <td class="text-end">
                                    <a href="{{ route('user.apply.form') }}" class="btn btn-sm btn-soft">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center">Belum ada pengajuan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>
@endsection
