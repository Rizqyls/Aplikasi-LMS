@extends('layouts.app')

@section('title', $classroom->name)
@section('page-title', $classroom->name)

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('dosen.classrooms.index') }}">Kelas Saya</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $classroom->class_code }}</li>
@endsection

@section('content')
    <!-- Header Info Kelas & Ekspor Rekap Nilai -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <span class="badge text-bg-light border mb-1">{{ $classroom->class_code }}</span>
                <span class="badge text-bg-primary mb-1 ms-1">Token Kelas: {{ $classroom->token }}</span>
                <h1 class="h5 fw-bold mb-1">{{ $classroom->name }}</h1>
                <p class="small text-muted mb-0">{{ $classroom->description }}</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('dosen.reports.export-xlsx', $classroom) }}" class="btn btn-success btn-sm">
                    <i class="bi bi-file-earmark-excel me-1" aria-hidden="true"></i> Export XLSX
                </a>
                <a href="{{ route('dosen.reports.export-pdf', $classroom) }}" class="btn btn-danger btn-sm">
                    <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i> Export PDF
                </a>
            </div>
        </div>
    </div>

    <!-- Pengumuman Siaran Kelas (FR-23) -->
    @if ($classroom->announcements->isNotEmpty())
        <div class="alert alert-primary border-0 shadow-sm mb-3">
            <div class="fw-bold small mb-1"><i class="bi bi-megaphone-fill me-1" aria-hidden="true"></i> PENGUMUMAN KELAS TERBARU</div>
            @php $latestAnnouncement = $classroom->announcements->first(); @endphp
            <div class="fw-semibold">{{ $latestAnnouncement->title }}</div>
            <div class="small">{{ $latestAnnouncement->content }}</div>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <!-- Materi Pembelajaran (FR-09 s/d FR-12) -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold mb-0">Materi Pembelajaran ({{ $classroom->materials->count() }})</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('dosen.materials.store', $classroom) }}" enctype="multipart/form-data" class="border rounded-3 p-3 bg-light mb-3">
                        @csrf
                        <div class="fw-semibold small mb-2">Unggah Materi Baru (Maks. 20 MB / Tautan Video)</div>
                        <div class="row g-2">
                            <div class="col-md-7">
                                <input type="text" name="title" class="form-control form-control-sm" placeholder="Judul materi" required>
                            </div>
                            <div class="col-md-5">
                                <select name="source_type" id="source_type" class="form-select form-select-sm" onchange="toggleMaterialSource(this.value)">
                                    <option value="file">Berkas (PDF/PPT/DOCX)</option>
                                    <option value="link">Tautan Video</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <textarea name="description" rows="2" class="form-control form-control-sm" placeholder="Deskripsi singkat (opsional)"></textarea>
                            </div>
                            <div class="col-12" id="materialFileWrapper">
                                <input type="file" name="file" class="form-control form-control-sm" accept=".pdf,.ppt,.pptx,.doc,.docx">
                            </div>
                            <div class="col-12 d-none" id="materialLinkWrapper">
                                <input type="url" name="video_url" class="form-control form-control-sm" placeholder="https://www.youtube.com/watch?v=...">
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-sinau-primary btn-sm">Unggah &amp; Publikasikan</button>
                            </div>
                        </div>
                    </form>

                    <div class="list-group list-group-flush">
                        @forelse ($classroom->materials as $material)
                            <div class="list-group-item px-0 d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <div class="fw-semibold small">{{ $material->title }}</div>
                                    <div class="small text-muted">{{ $material->description }}</div>
                                    <span class="badge text-bg-light border text-uppercase mt-1">{{ $material->file_type }}</span>
                                </div>
                                <div class="d-flex gap-1 flex-shrink-0">
                                    <a href="{{ route('materials.download', $material) }}" class="btn btn-sm btn-outline-primary" target="{{ $material->isExternalLink() ? '_blank' : '_self' }}">
                                        {{ $material->isExternalLink() ? 'Buka' : 'Unduh' }}
                                    </a>
                                    <form method="POST" action="{{ route('dosen.materials.destroy', $material) }}" onsubmit="return confirm('Hapus materi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted small py-3">Belum ada materi pembelajaran.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Forum Diskusi -->
            @include('partials.forum-section', ['classroom' => $classroom, 'isLecturer' => true])
        </div>

        <div class="col-lg-5">
            <!-- Buat Pengumuman -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold mb-0">Buat Pengumuman Kelas</h2>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('dosen.announcements.store', $classroom) }}">
                        @csrf
                        <div class="mb-2">
                            <input type="text" name="title" class="form-control form-control-sm" placeholder="Judul pengumuman" required>
                        </div>
                        <div class="mb-2">
                            <textarea name="content" rows="2" class="form-control form-control-sm" placeholder="Isi pengumuman siaran..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-outline-primary btn-sm">Terbitkan Pengumuman</button>
                    </form>
                </div>
            </div>

            <!-- Daftar Tugas & Buat Tugas (FR-13) -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0">Penugasan ({{ $classroom->assignments->count() }})</h2>
                    <a href="{{ route('dosen.assignments.create', ['class_id' => $classroom->id]) }}" class="btn btn-sinau-primary btn-sm">+ Buat Tugas</a>
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($classroom->assignments as $assignment)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <div class="fw-semibold small">{{ $assignment->title }}</div>
                                    <div class="small text-muted">Deadline: {{ $assignment->deadline->format('d M Y, H:i') }}</div>
                                    <div class="small text-muted">Terkumpul: {{ $assignment->submissions->count() }} / {{ $classroom->students->count() }}</div>
                                </div>
                                <a href="{{ route('dosen.assignments.submissions', $assignment) }}" class="btn btn-sm btn-outline-primary text-nowrap">
                                    Review &amp; Nilai
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="list-group-item text-center text-muted small py-3">Belum ada tugas di kelas ini.</div>
                    @endforelse
                </div>
            </div>

            <!-- Anggota Kelas -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h2 class="h6 fw-bold mb-0">Mahasiswa Terdaftar ({{ $classroom->students->count() }})</h2>
                </div>
                <ul class="list-group list-group-flush small">
                    @forelse ($classroom->students as $student)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>{{ $student->name }}</span>
                            <span class="text-muted">{{ $student->identity_number }}</span>
                        </li>
                    @empty
                        <li class="list-group-item text-center text-muted py-3">Belum ada mahasiswa yang bergabung.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <script>
        function toggleMaterialSource(val) {
            document.getElementById('materialFileWrapper').classList.toggle('d-none', val !== 'file');
            document.getElementById('materialLinkWrapper').classList.toggle('d-none', val !== 'link');
        }
    </script>
@endsection
