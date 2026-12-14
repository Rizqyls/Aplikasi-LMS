@extends('layouts.app')

@section('title', $isEdit ? 'Ubah Pengguna' : 'Tambah Pengguna')
@section('page-title', $isEdit ? 'Ubah Data Pengguna' : 'Tambah Pengguna Baru')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('tendik.users.index') }}">Manajemen Pengguna</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $isEdit ? 'Ubah' : 'Tambah' }}</li>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ $isEdit ? route('tendik.users.update', $user) : route('tendik.users.store') }}">
                        @csrf
                        @if ($isEdit)
                            @method('PUT')
                        @endif

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="identity_number" class="form-label small fw-semibold">Nomor Identitas (NIM/NIDN/NIP)</label>
                                <input type="text" id="identity_number" name="identity_number" class="form-control" value="{{ old('identity_number', $user->identity_number) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="role" class="form-label small fw-semibold">Peran Pengguna</label>
                                <select id="role" name="role" class="form-select" required>
                                    <option value="mahasiswa" @selected(old('role', $user->role) === 'mahasiswa')>Mahasiswa</option>
                                    <option value="dosen" @selected(old('role', $user->role) === 'dosen')>Dosen</option>
                                    <option value="tendik" @selected(old('role', $user->role) === 'tendik')>Tendik</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
                                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label small fw-semibold">Email</label>
                                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="study_program" class="form-label small fw-semibold">Program Studi</label>
                                <input type="text" id="study_program" name="study_program" class="form-control" value="{{ old('study_program', $user->study_program) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label small fw-semibold">Nomor Telepon</label>
                                <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                            </div>
                            <div class="col-md-6">
                                <label for="password" class="form-label small fw-semibold">
                                    Kata Sandi {{ $isEdit ? '(Opsional jika tidak diubah)' : '' }}
                                </label>
                                <input type="password" id="password" name="password" class="form-control" {{ $isEdit ? '' : 'required' }} placeholder="Min. 8 karakter (huruf & angka)">
                                <button
                                type="button"
                                id="togglePasswordBtn"
                                class="btn sinau-toggle-password"
                                aria-label="Tampilkan kata sandi"
                                aria-pressed="false"
                                title="Tampilkan / sembunyikan kata sandi"
                            >
                                <i id="togglePasswordIcon" class="bi bi-eye" aria-hidden="true"></i>
                            </button>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1" @checked(old('is_active', $user->is_active))>
                                    <label class="form-check-label small fw-semibold" for="is_active">Akun Aktif</label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-between">
                            <a href="{{ route('tendik.users.index') }}" class="btn btn-light btn-sm px-3">Kembali</a>
                            <button type="submit" class="btn btn-sinau-primary btn-sm px-4">
                                {{ $isEdit ? 'Simpan Perubahan' : 'Buat Akun' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
