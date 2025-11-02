@extends('layouts.main')

@section('content')
@php
    $displayName = $user->name ?? 'User';
    $profile = $user->profile;
    $genderText = $profile?->gender === 'L' ? 'Laki-laki' : ($profile?->gender === 'P' ? 'Perempuan' : '-');

    // Inisial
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
      .avatar{ width:70px; height:70px; border-radius:50%; background:rgba(255,255,255,.18); display:flex; align-items:center; justify-content:center; font-weight:700; font-size:24px; border:2px solid rgba(255,255,255,.35);}
    .chip{ display:inline-block; padding:6px 10px; border-radius:999px; background:rgba(255,255,255,.18); color:#fff; font-size:12px; font-weight:600; border:1px solid rgba(255,255,255,.35); margin-right:6px; }
    .card{ border:1px solid #eef0f4; border-radius:16px; box-shadow:0 6px 14px rgba(20,37,63,.06); }
</style>

{{-- Alert simple (bawaan browser) bila sukses --}}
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
                    <div class="small">Email: <strong>{{ $user->email }}</strong></div>
                    <div class="mt-2">
                        <span class="chip"><i class="uil uil-venus-mars"></i> {{ $genderText }}</span>
                        @if($profile?->institution)
                            <span class="chip"><i class="uil uil-graduation-cap"></i> {{ $profile->institution }}</span>
                        @endif
                        @if($profile?->whatsapp)
                            <span class="chip"><i class="uil uil-whatsapp"></i> {{ $profile->whatsapp }}</span>
                        @endif
                    </div>
                </div>
                <div class="col-12 col-md-auto text-md-end mt-2 mt-md-0">
                    <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                        <i class="uil uil-edit"></i> Edit Profil
                    </button>
                </div>
            </div>
        </div>

        {{-- DETAIL PROFIL --}}
        <div class="card p-3">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="text-muted small">Nama</div>
                    <div class="fw-semibold">{{ $user->name }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted small">Tanggal Lahir</div>
                    <div class="fw-semibold">{{ $profile?->birth_date ? \Carbon\Carbon::parse($profile->birth_date)->format('d/m/Y') : '-' }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted small">Jenis Kelamin</div>
                    <div class="fw-semibold">{{ $genderText }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Asal Instansi Pendidikan</div>
                    <div class="fw-semibold">{{ $profile?->institution ?? '-' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted small">Nomor WA</div>
                    <div class="fw-semibold">{{ $profile?->whatsapp ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== Modal Edit Profil (Bootstrap) ===== --}}
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:14px;">
      <div class="modal-header">
        <h5 class="modal-title" id="editProfileLabel">Perbarui Profil</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form method="POST" action="{{ route('user.profile.update') }}">
        @csrf
        @method('PUT')
        <div class="modal-body">
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', $profile?->birth_date) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <select name="gender" class="form-select">
                    <option value="">- Pilih -</option>
                    <option value="L" @selected(old('gender', $profile?->gender) === 'L')>Laki-laki</option>
                    <option value="P" @selected(old('gender', $profile?->gender) === 'P')>Perempuan</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Asal Instansi Pendidikan</label>
                <input type="text" name="institution" class="form-control" value="{{ old('institution', $profile?->institution) }}">
            </div>
            <div class="mb-2">
                <label class="form-label">Nomor WA</label>
                <input type="text" name="whatsapp" class="form-control" value="{{ old('whatsapp', $profile?->whatsapp) }}" placeholder="08xxxxxxxxxx">
            </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">
            <i class="uil uil-save me-1"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Bootstrap JS (jika belum dimuat di layout) --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection
