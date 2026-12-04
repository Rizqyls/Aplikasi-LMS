@extends('layouts.app')

@section('title', 'Dashboard Dosen')
@section('page-title', 'Dashboard Dosen')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h1 class="h5 fw-bold mb-0">Ringkasan Akademik Dosen</h1>
        <a href="{{ route('dosen.classrooms.create') }}" class="btn btn-sinau-primary btn-sm">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> + Buat Kelas Baru
        </a>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small fw-semibold mb-1">JUMLAH KELAS AKTIF</div>
                    <div class="fs-2 fw-bold text-primary">{{ $activeClassesCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small fw-semibold mb-1">TOTAL MAHASISWA TERDAFTAR</div>
                    <div class="fs-2 fw-bold text-success">{{ $totalStudentsCount }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small fw-semibold mb-1">TUGAS TERPUBLIKASI</div>
                    <div class="fs-2 fw-bold text-dark">{{ $totalAssignmentsCount }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0">Daftar Kelas yang Diampu</h2>
                    <a href="{{ route('dosen.classrooms.index') }}" class="small text-decoration-none">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @forelse ($classrooms as $classroom)
                            <div class="col-md-6">
                                <div class="border rounded-3 p-3 h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <span class="badge text-bg-light border mb-2">{{ $classroom->class_code }}</span>
                                        <h3 class="h6 fw-bold mb-1">{{ $classroom->name }}</h3>
                                        <div class="small text-muted mb-2">
                                            Token: <span class="fw-bold text-primary">{{ $classroom->token }}</span> &bull;
                                            {{ $classroom->students_count }} Mahasiswa
                                        </div>
                                    </div>
                                    <a href="{{ route('dosen.classrooms.show', $classroom) }}" class="btn btn-sm btn-outline-primary w-100 mt-2">
                                        Kelola Kelas &rarr;
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center text-muted py-3 small">
                                Anda belum membuat kelas. Klik "+ Buat Kelas Baru" untuk memulai.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold mb-0">Forum Diskusi Terbaru</h2>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($recentThreads as $thread)
                        <a href="{{ route('dosen.classrooms.show', $thread->class_id) }}#forum" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between small">
                                <span class="fw-semibold">{{ $thread->title }}</span>
                                <span class="text-muted">{{ $thread->created_at?->diffForHumans() }}</span>
                            </div>
                            <div class="small text-muted">{{ $thread->classroom->name }} &bull; {{ $thread->author->name }}</div>
                        </a>
                    @empty
                        <div class="list-group-item text-center text-muted small py-3">Belum ada topik diskusi terbaru.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold mb-0">Tugas Perlu Dinilai ({{ $pendingSubmissions->count() }})</h2>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($pendingSubmissions as $sub)
                        <a href="{{ route('dosen.assignments.submissions', $sub->assignment_id) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="fw-semibold small">{{ $sub->student->name }}</div>
                                <span class="badge {{ $sub->status === 'Late' ? 'text-bg-warning' : 'text-bg-primary' }}">{{ $sub->status }}</span>
                            </div>
                            <div class="small text-muted">{{ $sub->assignment->title }} ({{ $sub->assignment->classroom->class_code }})</div>
                        </a>
                    @empty
                        <div class="list-group-item text-center text-muted small py-4">Tidak ada jawaban tugas yang menunggu penilaian.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
