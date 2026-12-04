@extends('layouts.app')

@section('title', 'Kelas Saya')
@section('page-title', 'Kelas Saya (Mahasiswa)')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">Kelas Saya</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h1 class="h6 fw-bold mb-2">Gabung Kelas Menggunakan Token</h1>
            <form method="POST" action="{{ route('mahasiswa.classrooms.join') }}" class="row g-2 align-items-center">
                @csrf
                <div class="col-sm-6 col-md-4">
                    <input type="text" name="token" class="form-control form-control-sm text-uppercase" placeholder="Masukkan token 6 karakter (mis. SINAU1)" required>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-sinau-primary btn-sm">Gabung Kelas</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row g-3">
        @forelse ($classrooms as $classroom)
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <span class="badge text-bg-light border mb-2">{{ $classroom->class_code }}</span>
                            <h2 class="h6 fw-bold mb-1">{{ $classroom->name }}</h2>
                            <div class="small text-muted mb-2">Dosen: {{ $classroom->lecturer->name }}</div>
                            <div class="small text-muted mb-3">
                                {{ $classroom->materials_count }} Materi &bull; {{ $classroom->assignments_count }} Tugas
                            </div>
                        </div>
                        <a href="{{ route('mahasiswa.classrooms.show', $classroom) }}" class="btn btn-outline-primary btn-sm w-100">
                            Buka Kelas &rarr;
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 shadow-sm p-4 text-center text-muted small">
                    Anda belum bergabung ke kelas manapun. Masukkan token dari dosen Anda di atas.
                </div>
            </div>
        @endforelse
    </div>
@endsection
