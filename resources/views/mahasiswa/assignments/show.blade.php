@extends('layouts.app')

@section('title', $assignment->title)
@section('page-title', 'Detail Penugasan')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('mahasiswa.classrooms.show', $classroom) }}">{{ $classroom->class_code }}</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $assignment->title }}</li>
@endsection

@section('content')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                        <div>
                            <span class="badge text-bg-light border mb-1">{{ $classroom->name }}</span>
                            <h1 class="h5 fw-bold mb-1">{{ $assignment->title }}</h1>
                            <div class="small text-muted">
                                Batas Waktu: <strong>{{ $assignment->deadline->format('d M Y, H:i') }} WIB</strong>
                            </div>
                        </div>
                        <div>
                            @if ($submission)
                                <span class="badge {{ $submission->status === 'Graded' ? 'text-bg-success' : 'text-bg-primary' }} fs-6">
                                    {{ $submission->status }}
                                </span>
                            @elseif ($assignment->isClosed())
                                <span class="badge text-bg-danger fs-6">TERKUNCI (DEADLINE LEWAT)</span>
                            @else
                                <span class="badge text-bg-warning text-dark fs-6">BELUM MENGUMPULKAN</span>
                            @endif
                        </div>
                    </div>

                    <hr>
                    <h2 class="h6 fw-bold">Petunjuk Penugasan</h2>
                    <p class="small text-secondary mb-3" style="white-space: pre-line;">{{ $assignment->instructions }}</p>
                    <div class="small text-muted mb-4">Format diizinkan: <strong>PDF atau ZIP</strong> (Maksimal 10 MB).</div>

                    <hr>
                    <h2 class="h6 fw-bold mb-3">Unggah Jawaban Anda</h2>

                    @if ($assignment->isClosed())
                        <div class="alert sinau-alert-danger small mb-0">
                            <i class="bi bi-lock-fill me-1" aria-hidden="true"></i>
                            Batas waktu pengumpulan telah berakhir. Formulir unggah jawaban otomatis dikunci.
                        </div>
                    @elseif ($submission && $submission->status === 'Graded')
                        <div class="alert sinau-alert-success small mb-0">
                            <i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i>
                            Tugas Anda telah dinilai oleh dosen pada {{ $submission->graded_at?->format('d M Y, H:i') }}.
                        </div>
                    @else
                        <form method="POST" action="{{ route('mahasiswa.assignments.submit', $assignment) }}" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="file" class="form-label small fw-semibold">
                                    {{ $submission ? 'Unggah Ulang Jawaban (Menimpa Berkas Sebelumnya)' : 'Pilih Berkas Jawaban (PDF / ZIP)' }}
                                </label>
                                <input type="file" id="file" name="file" class="form-control" accept=".pdf,.zip" required>
                            </div>
                            <button type="submit" class="btn btn-sinau-primary">
                                <i class="bi bi-upload me-1" aria-hidden="true"></i> KIRIM JAWABAN TUGAS
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold mb-0">Hasil Evaluasi &amp; Nilai</h2>
                </div>
                <div class="card-body">
                    @if ($submission)
                        <div class="mb-2 small text-muted">Dikumpulkan pada: {{ $submission->submitted_at?->format('d M Y, H:i') }}</div>
                        @if ($submission->status === 'Graded')
                            <div class="display-6 fw-bold text-success mb-2">{{ $submission->score }} / 100</div>
                            <div class="small fw-semibold">Umpan Balik Dosen:</div>
                            <p class="small text-secondary mb-0">{{ $submission->feedback ?: 'Tidak ada catatan tambahan.' }}</p>
                        @else
                            <div class="small text-muted">Jawaban sudah diterima dan sedang menunggu penilaian dosen.</div>
                        @endif
                    @else
                        <div class="small text-muted">Anda belum mengumpulkan jawaban untuk tugas ini.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
