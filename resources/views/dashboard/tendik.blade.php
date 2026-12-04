@extends('layouts.app')

@section('title', 'Dashboard Tendik')
@section('page-title', 'Dashboard Tendik')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small fw-semibold mb-1">TOTAL DOSEN AKTIF</div>
                    <div class="fs-2 fw-bold text-primary">{{ $activeLecturersCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small fw-semibold mb-1">TOTAL MAHASISWA AKTIF</div>
                    <div class="fs-2 fw-bold text-success">{{ $activeStudentsCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small fw-semibold mb-1">TOTAL KELAS TERDAFTAR</div>
                    <div class="fs-2 fw-bold text-dark">{{ $classroomsCount }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h1 class="h6 fw-bold mb-0">10 Aktivitas Pengguna Terbaru</h1>
            <a href="{{ route('tendik.logs.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua Log</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Role</th>
                        <th>Aktivitas</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($recentLogs as $log)
                        <tr>
                            <td class="text-nowrap">{{ $log->created_at?->format('d M Y, H:i') }}</td>
                            <td class="fw-medium">{{ $log->user?->name ?? 'Pengguna Dihapus' }}</td>
                            <td>
                                @if ($log->user)
                                    <span class="badge text-bg-secondary text-uppercase">{{ $log->user->role }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $log->activity }}</td>
                            <td class="text-muted">{{ $log->ip_address }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada catatan aktivitas sistem.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
