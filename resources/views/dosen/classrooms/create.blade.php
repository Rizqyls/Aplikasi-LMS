@extends('layouts.app')

@section('title', 'Buat Kelas Baru')
@section('page-title', 'Buat Kelas Virtual Baru')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('dosen.classrooms.index') }}">Kelas Saya</a></li>
    <li class="breadcrumb-item active" aria-current="page">Buat Kelas</li>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <p class="small text-muted mb-3">
                        Sistem akan membangkitkan kode token unik 6 karakter secara otomatis saat kelas disimpan.
                    </p>
                    <form method="POST" action="{{ route('dosen.classrooms.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="class_code" class="form-label small fw-semibold">Kode Mata Kuliah / Kelas</label>
                            <input type="text" id="class_code" name="class_code" class="form-control text-uppercase" value="{{ old('class_code') }}" placeholder="Contoh: IF-RPL-A" required>
                        </div>
                        <div class="mb-3">
                            <label for="name" class="form-label small fw-semibold">Nama Kelas</label>
                            <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" placeholder="Contoh: Rekayasa Perangkat Lunak — Kelas A" required>
                        </div>
                        <div class="mb-4">
                            <label for="description" class="form-label small fw-semibold">Deskripsi Singkat (Opsional)</label>
                            <textarea id="description" name="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('dosen.classrooms.index') }}" class="btn btn-light btn-sm px-3">Batal</a>
                            <button type="submit" class="btn btn-sinau-primary btn-sm px-4">Simpan Kelas</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
