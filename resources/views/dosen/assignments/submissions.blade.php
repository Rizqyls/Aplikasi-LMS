@extends('layouts.app')

@section('title', 'Review Pengumpulan: '.$assignment->title)
@section('page-title', 'Review & Penilaian Tugas')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('dosen.classrooms.show', $classroom) }}">{{ $classroom->class_code }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $assignment->title }}</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h1 class="h5 fw-bold mb-1">{{ $assignment->title }}</h1>
                <div class="small text-muted">
                    Kelas: {{ $classroom->name }} &bull; Deadline: {{ $assignment->deadline->format('d M Y, H:i') }} WIB
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('dosen.reports.export-xlsx', $classroom) }}" class="btn btn-success btn-sm">Export XLSX</a>
                <a href="{{ route('dosen.reports.export-pdf', $classroom) }}" class="btn btn-danger btn-sm">Export PDF</a>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th>NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Status</th>
                        <th>Berkas</th>
                        <th>Input Nilai (0-100) &amp; Feedback</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($students as $student)
                        @php $sub = $submissionsByStudent->get($student->id); @endphp
                        <tr>
                            <td class="fw-medium">{{ $student->identity_number }}</td>
                            <td>{{ $student->name }}</td>
                            <td>
                                @if ($sub)
                                    <span class="badge {{ $sub->status === 'Graded' ? 'text-bg-success' : ($sub->status === 'Late' ? 'text-bg-warning' : 'text-bg-primary') }}">
                                        {{ $sub->status }}
                                    </span>
                                    <div class="text-muted" style="font-size: 0.72rem;">{{ $sub->submitted_at?->format('d M Y H:i') }}</div>
                                @else
                                    <span class="badge text-bg-secondary">Belum Dikumpulkan</span>
                                @endif
                            </td>
                            <td>
                                @if ($sub)
                                    <a href="{{ route('dosen.submissions.download', $sub) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-download me-1" aria-hidden="true"></i> Unduh
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if ($sub)
                                    <form method="POST" action="{{ route('dosen.submissions.grade', $sub) }}" class="d-flex gap-2 align-items-center flex-wrap">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" name="score" step="0.01" min="0" max="100" value="{{ $sub->score }}" class="form-control form-control-sm" style="width: 90px;" placeholder="0-100" required>
                                        <input type="text" name="feedback" value="{{ $sub->feedback }}" class="form-control form-control-sm" style="min-width: 180px; flex: 1;" placeholder="Ulasan feedback dosen...">
                                        <button type="submit" class="btn btn-sinau-primary btn-sm text-nowrap">Simpan Nilai</button>
                                    </form>
                                @else
                                    <span class="text-muted">Menunggu unggahan mahasiswa</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada mahasiswa yang terdaftar di kelas ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
