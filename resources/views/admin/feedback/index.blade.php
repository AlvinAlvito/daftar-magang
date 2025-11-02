@extends('layouts.main')

@section('content')
@php
    $q = $q ?? '';
    $status = $status ?? null;
@endphp

<style>
    .card{ border:1px solid #eef0f4; border-radius:16px; box-shadow:0 6px 14px rgba(20,37,63,.06); }
    .badge{ font-weight:700; letter-spacing:.2px; }
    .filter-chip a{ text-decoration:none; }
    .filter-chip .active{ background:#0ea5e9; color:#fff; }
</style>

@if(session('ok'))
<script>
document.addEventListener('DOMContentLoaded', () => { alert('✅ {{ session('ok') }}'); });
</script>
@endif

<section class="dashboard">
    <div class="top d-flex align-items-center justify-content-between mb-3">
        <div class="h5 mb-0">Kelola Feedback</div>
        <img src="/images/profil.png" alt="" style="height:36px;width:36px;object-fit:cover;border-radius:50%;">
    </div>

    <div class="dash-content">

        {{-- Filter + Search --}}
        <div class="card p-3 mb-3">
            <form method="GET" class="row g-2 align-items-center">
                <div class="col-12 col-md">
                    <div class="d-flex gap-2 filter-chip flex-wrap">
                        @php
                            $mk = fn($s) => route('admin.feedback.index', array_filter(['status'=>$s, 'q'=>$q]));
                        @endphp
                        <a href="{{ route('admin.feedback.index', array_filter(['q'=>$q])) }}"
                           class="badge rounded-pill px-3 py-2 {{ $status ? '' : 'active' }}">
                           Semua ({{ $countAll }})
                        </a>
                        <a href="{{ $mk('pending') }}"
                           class="badge rounded-pill px-3 py-2 {{ $status==='pending' ? 'active' : '' }}">
                           Pending ({{ $countPending }})
                        </a>
                        <a href="{{ $mk('approved') }}"
                           class="badge rounded-pill px-3 py-2 {{ $status==='approved' ? 'active' : '' }}">
                           Approved ({{ $countApproved }})
                        </a>
                        <a href="{{ $mk('rejected') }}"
                           class="badge rounded-pill px-3 py-2 {{ $status==='rejected' ? 'active' : '' }}">
                           Rejected ({{ $countRejected }})
                        </a>
                    </div>
                </div>
                <div class="col-12 col-md-auto">
                    <div class="input-group">
                        <input type="text" class="form-control" name="q" value="{{ $q }}" placeholder="Cari nama/isi feedback...">
                        <button class="btn btn-primary" type="submit"><i class="uil uil-search"></i></button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Tabel Feedback --}}
        <div class="card p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Pengirim</th>
                            <th>Isi</th>
                            <th>Dikirim</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $fb)
                            @php
                                $badge = ['pending'=>'secondary','approved'=>'success','rejected'=>'danger'][$fb->status] ?? 'secondary';
                            @endphp
                            <tr>
                                <td class="fw-semibold">
                                    {{ $fb->user->name ?? '—' }}<br>
                                    <span class="text-muted small">{{ $fb->user->email ?? '' }}</span>
                                </td>
                                <td style="max-width:500px">
                                    {{ \Illuminate\Support\Str::limit($fb->content, 160) }}
                                </td>
                                <td>{{ $fb->created_at?->format('d/m/Y H:i') }}</td>
                                <td><span class="badge bg-{{ $badge }}">{{ ucfirst($fb->status) }}</span></td>
                                <td class="text-end">
                                    {{-- Approve --}}
                                    @if($fb->status !== 'approved')
                                    <form action="{{ route('admin.feedback.approve', $fb->id) }}" method="POST" class="d-inline">
                                        @csrf @method('PUT')
                                        <button class="btn btn-sm btn-success" title="Setujui">
                                            <i class="uil uil-check"></i>
                                        </button>
                                    </form>
                                    @endif

                                    {{-- Reject --}}
                                    @if($fb->status !== 'rejected')
                                    <form action="{{ route('admin.feedback.reject', $fb->id) }}" method="POST" class="d-inline">
                                        @csrf @method('PUT')
                                        <button class="btn btn-sm btn-danger" title="Tolak">
                                            <i class="uil uil-times"></i>
                                        </button>
                                    </form>
                                    @endif

                                    {{-- Hapus --}}
                                    <form action="{{ route('admin.feedback.destroy', $fb->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Hapus feedback ini?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-secondary" title="Hapus">
                                            <i class="uil uil-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center">Belum ada feedback.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $items->links() }}
            </div>
        </div>
    </div>
</section>
@endsection
