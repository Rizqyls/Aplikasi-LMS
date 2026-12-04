@extends('layouts.app')

@section('title', 'Log Aktivitas Sistem')
@section('page-title', 'Log Aktivitas Sistem')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">Log Aktivitas</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('tendik.logs.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label for="user_id" class="form-label small fw-semibold">Pengguna</label>
                    <select id="user_id" name="user_id" class="form-select form-select-sm">
                        <option value="">Semua Pengguna</option>
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}" @selected((string) $userId === (string) $u->id)>
                                {{ $u->name }} ({{ strtoupper($u->role) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="date_from" class="form-label small fw-semibold">Dari Tanggal</label>
                    <input type="date" id="date_from" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-3">
                    <label for="date_to" class="form-label small fw-semibold">Sampai Tanggal</label>
                    <input type="date" id="date_to" name="date_to" value="{{ $dateTo }}" class="form-control form-control-sm">
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-outline-primary btn-sm">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Aktivitas</th>
                        <th>IP Address</th>
                        <th>Perangkat / Browser</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($logs as $log)
                        <tr>
                            <td class="text-nowrap">{{ $log->created_at?->format('d M Y, H:i:s') }}</td>
                            <td class="fw-medium">{{ $log->user?->name ?? 'Pengguna Dihapus' }}</td>
                            <td>{{ $log->activity }}</td>
                            <td class="text-muted">{{ $log->ip_address }}</td>
                            <td class="text-muted text-truncate" style="max-width: 260px;">{{ $log->user_agent }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada log aktivitas yang sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($logs->hasPages())
            <div class="card-footer bg-white">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
@endsection
