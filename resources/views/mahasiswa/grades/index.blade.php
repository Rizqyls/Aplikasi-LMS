@extends('layouts.app')

@section('title', 'Riwayat Nilai')
@section('page-title', 'Riwayat Nilai Mahasiswa')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">Nilai</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th>Kelas</th>
                        <th>Judul Tugas</th>
                        <th>Status</th>
                        <th>Nilai</th>
                        <th>Feedback Dosen</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($submissions as $sub)
                        <tr>
                            <td>{{ $sub->assignment->classroom->name }}</td>
                            <td class="fw-semibold">{{ $sub->assignment->title }}</td>
                            <td>
                                <span class="badge {{ $sub->status === 'Graded' ? 'text-bg-success' : 'text-bg-primary' }}">
                                    {{ $sub->status }}
                                </span>
                            </td>
                            <td class="fw-bold">{{ $sub->score !== null ? $sub->score : '-' }}</td>
                            <td class="text-secondary">{{ $sub->feedback ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada riwayat pengumpulan tugas dan nilai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
