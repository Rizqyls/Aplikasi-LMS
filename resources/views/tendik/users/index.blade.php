@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">Manajemen Pengguna</li>
@endsection

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h1 class="h5 fw-bold mb-0">Daftar Akun Pengguna</h1>
        <a href="{{ route('tendik.users.create') }}" class="btn btn-sinau-primary btn-sm">
            <i class="bi bi-person-plus me-1" aria-hidden="true"></i> Tambah Pengguna
        </a>
    </div>

    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('tendik.users.index') }}" class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label for="search" class="form-label small fw-semibold">Cari Nama / Email / NIM / NIDN</label>
                    <input type="text" id="search" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Ketik kata kunci...">
                </div>
                <div class="col-md-3">
                    <label for="role" class="form-label small fw-semibold">Filter Peran</label>
                    <select id="role" name="role" class="form-select form-select-sm">
                        <option value="">Semua Peran</option>
                        <option value="tendik" @selected($role === 'tendik')>Tendik</option>
                        <option value="dosen" @selected($role === 'dosen')>Dosen</option>
                        <option value="mahasiswa" @selected($role === 'mahasiswa')>Mahasiswa</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label for="per_page" class="form-label small fw-semibold">Baris</label>
                    <select id="per_page" name="per_page" class="form-select form-select-sm">
                        <option value="10" @selected($perPage === 10)>10</option>
                        <option value="25" @selected($perPage === 25)>25</option>
                        <option value="50" @selected($perPage === 50)>50</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-outline-primary btn-sm">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th>NIM / NIDN / NIP</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($users as $item)
                        <tr>
                            <td class="fw-medium">{{ $item->identity_number }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->email }}</td>
                            <td><span class="badge text-bg-secondary text-uppercase">{{ $item->role }}</span></td>
                            <td>
                                @if ($item->is_active)
                                    <span class="badge text-bg-success">Aktif</span>
                                @else
                                    <span class="badge text-bg-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('tendik.users.edit', $item) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                                <button
                                    type="button"
                                    class="btn btn-sm btn-outline-warning"
                                    data-bs-toggle="modal"
                                    data-bs-target="#resetPasswordModal"
                                    data-user-name="{{ $item->name }}"
                                    data-reset-url="{{ route('tendik.users.reset-password', $item) }}"
                                >
                                    Reset Password
                                </button>
                                @if ($item->id !== auth()->id())
                                    <form method="POST" action="{{ route('tendik.users.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Hapus pengguna {{ $item->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Tidak ada pengguna ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="card-footer bg-white">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Reset Password Khusus Tendik -->
    <div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-labelledby="resetPasswordModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" id="resetPasswordForm" action="" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h2 class="modal-title fs-6 fw-bold" id="resetPasswordModalLabel">Reset Kata Sandi Pengguna</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">
                        Anda akan mengatur ulang kata sandi untuk akun: <strong id="resetTargetName"></strong>.
                    </p>
                    <div class="mb-3">
                        <label for="reset_password" class="form-label small fw-semibold">Kata Sandi Baru</label>
                        <input type="password" id="reset_password" name="password" class="form-control form-control-sm" minlength="8" placeholder="Minimal 8 karakter (huruf & angka)" required>
                    </div>
                    <div class="mb-2">
                        <label for="reset_password_confirmation" class="form-label small fw-semibold">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" id="reset_password_confirmation" name="password_confirmation" class="form-control form-control-sm" minlength="8" placeholder="Ulangi kata sandi baru" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sinau-primary btn-sm">Simpan Kata Sandi Baru</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('resetPasswordModal')?.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            if (!button) return;
            document.getElementById('resetTargetName').textContent = button.getAttribute('data-user-name') || '';
            document.getElementById('resetPasswordForm').setAttribute('action', button.getAttribute('data-reset-url') || '');
        });
    </script>
@endsection
