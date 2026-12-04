@extends('layouts.app')

@section('title', 'Kelas Saya')
@section('page-title', 'Kelas Saya (Dosen)')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">Kelas Saya</li>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h5 fw-bold mb-0">Daftar Kelas yang Diampu</h1>
        <a href="{{ route('dosen.classrooms.create') }}" class="btn btn-sinau-primary btn-sm">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> + Buat Kelas Baru
        </a>
    </div>

    <div class="row g-3">
        @forelse ($classrooms as $classroom)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge text-bg-light border">{{ $classroom->class_code }}</span>
                                <span class="badge text-bg-primary">Token: {{ $classroom->token }}</span>
                            </div>
                            <h2 class="h6 fw-bold mb-1">{{ $classroom->name }}</h2>
                            <p class="small text-muted mb-3">{{ Str::limit($classroom->description, 90) ?: 'Tidak ada deskripsi.' }}</p>
                        </div>
                        <div>
                            <div class="small text-muted mb-2">
                                {{ $classroom->students_count }} Mahasiswa &bull;
                                {{ $classroom->materials_count }} Materi &bull;
                                {{ $classroom->assignments_count }} Tugas
                            </div>
                            <a href="{{ route('dosen.classrooms.show', $classroom) }}" class="btn btn-outline-primary btn-sm w-100">
                                Kelola Kelas &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm p-4 text-center text-muted small">
                    Belum ada kelas yang dibuat. Klik tombol "+ Buat Kelas Baru" untuk memulai.
                </div>
            </div>
        @endforelse
    </div>
@endsection
