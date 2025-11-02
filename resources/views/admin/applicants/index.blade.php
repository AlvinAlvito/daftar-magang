@extends('layouts.main')

@section('content')
    <style>
        .card {
            border: 1px solid #eef0f4;
            border-radius: 16px;
            box-shadow: 0 6px 14px rgba(20, 37, 63, .06);
        }

        .badge {
            font-weight: 700;
            letter-spacing: .2px;
        }

        .filter-chip a {
            text-decoration: none;
        }

        .filter-chip .active {
            background: #0ea5e9;
            color: #fff;
        }
    </style>

    @if (session('ok'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                alert('✅ {{ session('ok') }}');
            });
        </script>
    @endif
    @php
        $q = $q ?? ''; // pastikan $q selalu ada walau null
        $status = $status ?? null;
    @endphp

    <section class="dashboard">
        <div class="top d-flex align-items-center justify-content-between mb-3">
            <div class="h5 mb-0">Kelola Pendaftar</div>
            <img src="/images/profil.png" alt="" style="height:36px;width:36px;object-fit:cover;border-radius:50%;">
        </div>

        <div class="dash-content">

            {{-- Filter chips + search --}}
            <div class="card p-3 mb-3">
                <form method="GET" class="row g-2 align-items-center">
                    <div class="col-12 col-md">
                        <div class="d-flex gap-2 filter-chip flex-wrap">
                            @php
                                $mk = fn($s) => route(
                                    'admin.applicants.index',
                                    array_filter(['status' => $s, 'q' => $q]),
                                );
                            @endphp
                            <a href="{{ route('admin.applicants.index', array_filter(['q' => $q])) }}"
                                class="badge rounded-pill px-3 py-2 {{ $status ? '' : 'active' }}">
                                Semua ({{ $countAll }})
                            </a>
                            <a href="{{ $mk('pending') }}"
                                class="badge rounded-pill px-3 py-2 {{ $status === 'pending' ? 'active' : '' }}">
                                Pending ({{ $countPending }})
                            </a>
                            <a href="{{ $mk('accepted') }}"
                                class="badge rounded-pill px-3 py-2 {{ $status === 'accepted' ? 'active' : '' }}">
                                Diterima ({{ $countAccepted }})
                            </a>
                            <a href="{{ $mk('rejected') }}"
                                class="badge rounded-pill px-3 py-2 {{ $status === 'rejected' ? 'active' : '' }}">
                                Ditolak ({{ $countRejected }})
                            </a>
                        </div>
                    </div>
                    <div class="col-12 col-md-auto">
                        <div class="input-group">
                            <input type="text" class="form-control" name="q" value="{{ $q }}"
                                placeholder="Cari nama/instansi...">
                            <button class="btn btn-primary" type="submit"><i class="uil uil-search"></i></button>
                        </div>
                    </div>
                </form>
            </div>

            {{-- Tabel --}}
            <div class="card p-3">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Instansi</th>
                                <th>Periode</th>
                                <th>Surat</th>
                                <th>Diajukan</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($apps as $a)
                                @php
                                    $badge =
                                        ['pending' => 'secondary', 'accepted' => 'success', 'rejected' => 'danger'][
                                            $a->status
                                        ] ?? 'secondary';
                                @endphp
                                <tr>
                                    <td class="fw-semibold">{{ $a->applicant_name }}</td>
                                    <td>{{ $a->school_origin }}</td>
                                    <td>
                                        {{ \Carbon\Carbon::parse($a->start_date)->format('d/m/Y') }}
                                        -
                                        {{ \Carbon\Carbon::parse($a->end_date)->format('d/m/Y') }}
                                    </td>
                                    <td>
                                        @if ($a->letter_path)
                                            <a href="{{ asset($a->letter_path) }}" target="_blank"
                                                class="btn btn-sm btn-outline-secondary">
                                                <i class="uil uil-file"></i> Lihat
                                            </a>
                                        @else
                                            <span class="text-muted small">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $a->created_at?->format('d/m/Y H:i') }}</td>
                                    <td><span class="badge bg-{{ $badge }}">{{ ucfirst($a->status) }}</span></td>
                                    <td class="text-end">
                                        {{-- Ubah status: Accepted --}}
                                        @if ($a->status !== 'accepted')
                                            <form action="{{ route('admin.applicants.status', $a->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="status" value="accepted">
                                                <button class="btn btn-sm btn-success">
                                                    <i class="uil uil-check"></i>
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Ubah status: Rejected --}}
                                        @if ($a->status !== 'rejected')
                                            <form action="{{ route('admin.applicants.status', $a->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="status" value="rejected">
                                                <button class="btn btn-sm btn-danger">
                                                    <i class="uil uil-times"></i>
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Set Pending --}}
                                        @if ($a->status !== 'pending')
                                            <form action="{{ route('admin.applicants.status', $a->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="status" value="pending">
                                                <button class="btn btn-sm btn-warning">
                                                    <i class="uil uil-history"></i>
                                                </button>
                                            </form>
                                        @endif

                                        {{-- Hapus --}}
                                        <form action="{{ route('admin.applicants.destroy', $a->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('Hapus pendaftar ini?');">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-secondary">
                                                <i class="uil uil-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">Belum ada data.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $apps->links() }}
                </div>
            </div>

        </div>
    </section>
@endsection
