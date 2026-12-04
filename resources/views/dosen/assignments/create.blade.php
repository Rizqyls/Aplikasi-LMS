@extends('layouts.app')

@section('title', 'Buat Tugas Baru')
@section('page-title', 'Buat Instrumen Tugas')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('dosen.assignments.index') }}">Tugas &amp; Penilaian</a></li>
    <li class="breadcrumb-item active" aria-current="page">Buat Tugas</li>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('dosen.assignments.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="class_id" class="form-label small fw-semibold">Pilih Kelas</label>
                            <select id="class_id" name="class_id" class="form-select" required>
                                <option value="">-- Pilih Kelas --</option>
                                @foreach ($classrooms as $c)
                                    <option value="{{ $c->id }}" @selected((string) old('class_id', $selectedClassId) === (string) $c->id)>
                                        {{ $c->class_code }} — {{ $c->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="title" class="form-label small fw-semibold">Judul Tugas</label>
                            <input type="text" id="title" name="title" class="form-control" value="{{ old('title') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="instructions" class="form-label small fw-semibold">Instruksi Penugasan</label>
                            <textarea id="instructions" name="instructions" rows="4" class="form-control" required>{{ old('instructions') }}</textarea>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="deadline" class="form-label small fw-semibold">Batas Akhir (Deadline)</label>
                                <input type="datetime-local" id="deadline" name="deadline" class="form-control" value="{{ old('deadline') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="attachment" class="form-label small fw-semibold">Lampiran Soal (Opsional, maks 10 MB)</label>
                                <input type="file" id="attachment" name="attachment" class="form-control" accept=".pdf,.doc,.docx,.zip">
                            </div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('dosen.assignments.index') }}" class="btn btn-light btn-sm px-3">Batal</a>
                            <button type="submit" class="btn btn-sinau-primary btn-sm px-4">Publikasikan Tugas</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
