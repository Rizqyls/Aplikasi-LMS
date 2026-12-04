@extends('layouts.app')

@section('title', 'Tugas & Penilaian')
@section('page-title', 'Tugas & Penilaian (Dosen)')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">Tugas &amp; Penilaian</li>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h5 fw-bold mb-0">Daftar Penugasan</h1>
        <a href="{{ route('dosen.assignments.create') }}" class="btn btn-sinau-primary btn-sm">+ Buat Tugas Baru</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th>Judul Tugas</th>
                        <th>Kelas</th>
                        <th>Deadline</th>
                        <th>Pengumpulan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($assignments as $assignment)
                        <tr>
                            <td class="fw-semibold">{{ $assignment->title }}</td>
                            <td>{{ $assignment->classroom->name }}</td>
                            <td class="text-nowrap">{{ $assignment->deadline->format('d M Y, H:i') }}</td>
                            <td>{{ $assignment->submissions_count }} berkas</td>
                            <td class="text-end">
                                <a href="{{ route('dosen.assignments.submissions', $assignment) }}" class="btn btn-sm btn-outline-primary">
                                    Review &amp; Nilai
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada tugas yang dibuat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
