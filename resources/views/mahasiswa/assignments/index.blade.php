@extends('layouts.app')

@section('title', 'Daftar Tugas')
@section('page-title', 'Daftar Tugas (Mahasiswa)')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">Tugas</li>
@endsection

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th>Judul Tugas</th>
                        <th>Kelas</th>
                        <th>Deadline</th>
                        <th>Status</th>
                        <th>Nilai</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($assignments as $assignment)
                        @php $sub = $assignment->submissions->first(); @endphp
                        <tr>
                            <td class="fw-semibold">{{ $assignment->title }}</td>
                            <td>{{ $assignment->classroom->name }}</td>
                            <td class="text-nowrap">{{ $assignment->deadline->format('d M Y, H:i') }}</td>
                            <td>
                                @if ($sub)
                                    <span class="badge {{ $sub->status === 'Graded' ? 'text-bg-success' : 'text-bg-primary' }}">{{ $sub->status }}</span>
                                @elseif ($assignment->isClosed())
                                    <span class="badge text-bg-danger">Terkunci</span>
                                @else
                                    <span class="badge text-bg-warning text-dark">Belum Dikumpulkan</span>
                                @endif
                            </td>
                            <td>{{ $sub?->score ?? '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('mahasiswa.assignments.show', $assignment) }}" class="btn btn-sm btn-outline-primary">Buka</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada tugas pada kelas yang Anda ikuti.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
