@extends('layouts.main')

@section('content')
<style>
    .admin-hero{
        background: linear-gradient(135deg, #0ea5e9 0%, #6366f1 100%);
        border-radius: 18px; padding: 22px 20px; color:#fff; position:relative; overflow:hidden; margin-top:8px;
    }
    .admin-hero::after{ content:''; position:absolute; right:-60px; top:-60px; width:180px; height:180px;
        background:rgba(255,255,255,0.15); filter:blur(8px); border-radius:50%; }
    .card{ border:1px solid #eef0f4; border-radius:16px; box-shadow:0 6px 14px rgba(20,37,63,.06); height:100%; }
    .stat-title{ color:#64748b; font-weight:700; font-size:13px; }
    .stat-value{ font-size:28px; font-weight:800; color:#0f172a; }
    .badge{ font-weight:700; letter-spacing:.2px; }
    .btn-soft{ border-radius:10px; border:1px solid #e8ecf2; background:#f8fafc; color:#0f172a; font-weight:600; }
    .btn-soft:hover{ background:#eef3f9; }
</style>

<section class="dashboard">
    <div class="top d-flex align-items-center justify-content-between mb-3">
        <div class="search-box d-flex align-items-center gap-2">
            <i class="uil uil-search"></i>
            <input type="text" class="form-control form-control-sm" placeholder="Cari...">
        </div>
        <img src="/images/profil.png" alt="" style="height:36px;width:36px;object-fit:cover;border-radius:50%;">
    </div>

    <div class="dash-content">
        {{-- HERO --}}
        <div class="admin-hero mb-4">
            <div class="row align-items-center g-3">
                <div class="col">
                    <div class="h5 mb-1">Dashboard Admin</div>
                    <div class="small">Ringkasan pendaftaran magang dan feedback.</div>
                </div>
                <div class="col-12 col-md-auto text-md-end">
                    <a href="#pendaftar" class="btn btn-light me-2">
                        <i class="uil uil-users-alt"></i> Lihat Pendaftar
                    </a>
                    <a href="{{ route('admin.feedback.index') }}" class="btn btn-outline-light">
                        <i class="uil uil-comment-check"></i> Moderasi Feedback
                    </a>
                </div>
            </div>
        </div>

        {{-- STAT CARDS --}}
        <div class="row g-3">
            <div class="col-6 col-lg-3">
                <div class="card p-3 d-flex flex-row gap-3 align-items-center">
                    <div class="icon-wrapper bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                        <i class="uil uil-files-landscapes fs-3"></i>
                    </div>
                    <div>
                        <div class="stat-title">Total Pendaftar</div>
                        <div class="stat-value">{{ $totalApplicants }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card p-3 d-flex flex-row gap-3 align-items-center">
                    <div class="icon-wrapper bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                        <i class="uil uil-history fs-3"></i>
                    </div>
                    <div>
                        <div class="stat-title">Menunggu</div>
                        <div class="stat-value">{{ $pendingApplicants }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card p-3 d-flex flex-row gap-3 align-items-center">
                    <div class="icon-wrapper bg-success bg-opacity-10 text-success rounded-3 p-3">
                        <i class="uil uil-check-circle fs-3"></i>
                    </div>
                    <div>
                        <div class="stat-title">Diterima</div>
                        <div class="stat-value">{{ $acceptedApplicants }}</div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card p-3 d-flex flex-row gap-3 align-items-center">
                    <div class="icon-wrapper bg-danger bg-opacity-10 text-danger rounded-3 p-3">
                        <i class="uil uil-times-circle fs-3"></i>
                    </div>
                    <div>
                        <div class="stat-title">Ditolak</div>
                        <div class="stat-value">{{ $rejectedApplicants }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- FEEDBACK STAT --}}
        <div class="row g-3 mt-1">
            <div class="col-md-4">
                <div class="card p-3 d-flex flex-row gap-3 align-items-center">
                    <div class="icon-wrapper bg-secondary bg-opacity-10 text-secondary rounded-3 p-3">
                        <i class="uil uil-comment-alt-plus fs-3"></i>
                    </div>
                    <div>
                        <div class="stat-title">Feedback Pending</div>
                        <div class="stat-value">{{ $feedbackPending }}</div>
                    </div>
                    <div class="ms-auto">
                        <a href="{{ route('admin.feedback.index') }}" class="btn btn-soft btn-sm">Moderasi</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 d-flex flex-row gap-3 align-items-center">
                    <div class="icon-wrapper bg-success bg-opacity-10 text-success rounded-3 p-3">
                        <i class="uil uil-comment-check fs-3"></i>
                    </div>
                    <div>
                        <div class="stat-title">Feedback Approved</div>
                        <div class="stat-value">{{ $feedbackApproved }}</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 d-flex flex-row gap-3 align-items-center">
                    <div class="icon-wrapper bg-danger bg-opacity-10 text-danger rounded-3 p-3">
                        <i class="uil uil-comment-slash fs-3"></i>
                    </div>
                    <div>
                        <div class="stat-title">Feedback Rejected</div>
                        <div class="stat-value">{{ $feedbackRejected }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABEL PENDAFTAR TERBARU --}}
        <div id="pendaftar" class="mt-4">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="h6 mb-0">Pendaftar Terbaru</div>
                {{-- Nanti ganti ke halaman kelola pendaftar saat CRUD admin siap --}}
                <a href="#pendaftar" class="btn btn-sm btn-primary"><i class="uil uil-list-ul"></i> Kelola Pendaftar</a>
            </div>
            <div class="card p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Instansi</th>
                                <th>Periode</th>
                                <th>Surat</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestApplications as $a)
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
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                    <td><span class="badge bg-{{ $badge }}">{{ ucfirst($a->status) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center">Belum ada pendaftar.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
