@extends('layouts.main')

@section('content')
@php
    $displayName = $user->name ?? 'User';
    $parts = preg_split('/\s+/', trim($displayName));
    $initials = '';
    foreach ($parts as $i => $part) { if ($i < 2 && strlen($part)) $initials .= mb_strtoupper(mb_substr($part,0,1)); }
    if ($initials === '') $initials = 'US';
@endphp

<style>
    .profile-hero{
        background: linear-gradient(135deg, #0ea5e9 0%, #6366f1 100%);
        border-radius: 18px; padding: 24px 20px; color:#fff; position:relative; overflow:hidden; margin-top:8px;
    }
    .profile-hero::after{ content:''; position:absolute; right:-60px; top:-60px; width:180px; height:180px; background:rgba(255,255,255,.15); filter:blur(8px); border-radius:50%; }
    .avatar{ width:70px; height:70px; border-radius:50%; background:rgba(255,255,255,.18); display:flex; align-items:center; justify-content:center; font-weight:700; font-size:24px; border:2px solid rgba(255,255,255,.35); }
    .card{ border:1px solid #eef0f4; border-radius:16px; box-shadow:0 6px 14px rgba(20,37,63,.06); }
</style>

@if(session('ok'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        alert('✅ {{ session('ok') }}');
    });
</script>
@endif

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
        <div class="profile-hero mb-4 mt-1">
            <div class="row align-items-center g-3">
                <div class="col-auto">
                    <div class="avatar">{{ $initials }}</div>
                </div>
                <div class="col">
                    <div class="h5 mb-0">{{ $displayName }}</div>
                    <div class="small">Silakan kirimkan feedback/komentar Anda tentang pengalaman magang.</div>
                </div>
            </div>
        </div>

        {{-- FORM FEEDBACK --}}
        <div class="card p-3">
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

            <form method="POST" action="{{ route('user.feedback.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Isi Feedback / Komentar</label>
                    <textarea name="content" rows="5" class="form-control" placeholder="Tulis pengalaman, saran, atau masukan Anda..." required>{{ old('content') }}</textarea>
                    <div class="form-text">Akan ditinjau admin terlebih dahulu (status: pending).</div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('user.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="uil uil-message me-1"></i> Kirim Feedback
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
