@extends('layouts.app')

@section('title', $classroom->name)
@section('page-title', $classroom->name)

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('mahasiswa.classrooms.index') }}">Kelas Saya</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $classroom->class_code }}</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <span class="badge text-bg-light border mb-1">{{ $classroom->class_code }}</span>
            <h1 class="h5 fw-bold mb-1">{{ $classroom->name }}</h1>
            <div class="small text-muted">Dosen Pengampu: {{ $classroom->lecturer->name }}</div>
        </div>
    </div>

    @if ($classroom->announcements->isNotEmpty())
        <div class="alert alert-primary border-0 shadow-sm mb-3">
            <div class="fw-bold small mb-1"><i class="bi bi-megaphone-fill me-1" aria-hidden="true"></i> PENGUMUMAN KELAS</div>
            @foreach ($classroom->announcements->take(2) as $ann)
                <div class="mb-1">
                    <span class="fw-semibold">{{ $ann->title }}:</span>
                    <span class="small">{{ $ann->content }}</span>
                </div>
            @endforeach
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold mb-0">Materi Pembelajaran</h2>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($classroom->materials as $material)
                        <div class="list-group-item d-flex justify-content-between align-items-center gap-2">
                            <div>
                                <div class="fw-semibold small">{{ $material->title }}</div>
                                <div class="small text-muted">{{ $material->description }}</div>
                                <span class="badge text-bg-light border text-uppercase mt-1">{{ $material->file_type }}</span>
                            </div>
                            <a href="{{ route('materials.download', $material) }}" class="btn btn-sm btn-outline-primary flex-shrink-0" target="{{ $material->isExternalLink() ? '_blank' : '_self' }}">
                                {{ $material->isExternalLink() ? 'Buka Tautan' : 'Unduh' }}
                            </a>
                        </div>
                    @empty
                        <div class="list-group-item text-center text-muted small py-3">Belum ada materi pembelajaran.</div>
                    @endforelse
                </div>
            </div>

            @include('partials.forum-section', ['classroom' => $classroom, 'isLecturer' => false])
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold mb-0">Daftar Tugas Kelas</h2>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($classroom->assignments as $assignment)
                        @php $submission = $assignment->submissions->first(); @endphp
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <div class="fw-semibold small">{{ $assignment->title }}</div>
                                    <div class="small text-muted">Deadline: {{ $assignment->deadline->format('d M Y, H:i') }}</div>
                                    <div class="mt-1">
                                        @if ($submission)
                                            <span class="badge {{ $submission->status === 'Graded' ? 'text-bg-success' : 'text-bg-primary' }}">
                                                {{ $submission->status }}
                                                @if ($submission->score !== null)
                                                    ({{ $submission->score }})
                                                @endif
                                            </span>
                                        @elseif ($assignment->isClosed())
                                            <span class="badge text-bg-danger">Terkunci</span>
                                        @else
                                            <span class="badge text-bg-warning text-dark">Belum Dikumpulkan</span>
                                        @endif
                                    </div>
                                </div>
                                <a href="{{ route('mahasiswa.assignments.show', $assignment) }}" class="btn btn-sm btn-outline-primary text-nowrap">Detail</a>
                            </div>
                        </div>
                    @empty
                        <div class="list-group-item text-center text-muted small py-3">Belum ada tugas pada kelas ini.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
