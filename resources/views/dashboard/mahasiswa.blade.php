@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')
@section('page-title', 'Dashboard Mahasiswa')

@section('content')
    @if ($overdueUnsubmittedCount > 0)
        <div class="alert sinau-alert-danger d-flex align-items-center gap-2 mb-3" role="alert">
            <i class="bi bi-exclamation-octagon-fill fs-5 flex-shrink-0" aria-hidden="true"></i>
            <div class="small fw-medium">
                Perhatian: Anda memiliki <strong>{{ $overdueUnsubmittedCount }} tugas</strong> yang telah melewati batas waktu dan belum dikumpulkan.
            </div>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h1 class="h5 fw-bold mb-0">Beranda Akademik Mahasiswa</h1>
        <button type="button" class="btn btn-sinau-primary btn-sm" data-bs-toggle="modal" data-bs-target="#joinClassModal">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Gabung Kelas (Token)
        </button>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small fw-semibold mb-1">KELAS AKTIF DIIKUTI</div>
                    <div class="fs-2 fw-bold text-primary">{{ $activeClassesCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small fw-semibold mb-1">TUGAS BELUM DIKERJAKAN</div>
                    <div class="fs-2 fw-bold text-warning">{{ $pendingTasksCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small fw-semibold mb-1">TUGAS TERLAMBAT / TERKUNCI</div>
                    <div class="fs-2 fw-bold text-danger">{{ $lateCount }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0">Daftar Tugas Mendatang</h2>
                    <a href="{{ route('mahasiswa.assignments.index') }}" class="small text-decoration-none">Semua Tugas</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small">
                            <tr>
                                <th>Judul Tugas</th>
                                <th>Kelas</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            @forelse ($upcomingAssignments as $assignment)
                                @php
                                    $submission = $assignment->submissions->first();
                                @endphp
                                <tr>
                                    <td class="fw-medium">{{ $assignment->title }}</td>
                                    <td>{{ $assignment->classroom->name }}</td>
                                    <td class="text-nowrap">{{ $assignment->deadline->format('d M Y, H:i') }}</td>
                                    <td>
                                        @if ($submission)
                                            <span class="badge {{ $submission->status === 'Graded' ? 'text-bg-success' : 'text-bg-primary' }}">
                                                {{ $submission->status }}
                                            </span>
                                        @elseif ($assignment->isClosed())
                                            <span class="badge text-bg-danger">Terkunci</span>
                                        @else
                                            <span class="badge text-bg-warning text-dark">Belum Dikumpulkan</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('mahasiswa.assignments.show', $assignment) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada tugas pada kelas Anda.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold mb-0">Pengumuman Terbaru</h2>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($recentAnnouncements as $announcement)
                        <div class="list-group-item">
                            <div class="small fw-bold text-primary">{{ $announcement->title }}</div>
                            <div class="small text-muted mb-1">{{ $announcement->classroom->name }} &bull; {{ $announcement->created_at?->diffForHumans() }}</div>
                            <p class="small mb-0 text-secondary">{{ Str::limit($announcement->content, 110) }}</p>
                        </div>
                    @empty
                        <div class="list-group-item text-center text-muted small py-4">Belum ada pengumuman terbaru.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Gabung Kelas via Token -->
    <div class="modal fade" id="joinClassModal" tabindex="-1" aria-labelledby="joinClassModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" action="{{ route('mahasiswa.classrooms.join') }}" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h2 class="modal-title fs-6 fw-bold" id="joinClassModalLabel">Gabung Kelas via Token</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <label for="token" class="form-label small fw-semibold">Kode Token Kelas (6 Karakter)</label>
                    <input type="text" id="token" name="token" class="form-control text-uppercase" maxlength="10" placeholder="Contoh: SINAU1" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sinau-primary btn-sm">Gabung Kelas</button>
                </div>
            </form>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('joinClassModal');

    if (modal && modal.parentElement !== document.body) {
        document.body.appendChild(modal);
    }
});
</script>

@endsection
