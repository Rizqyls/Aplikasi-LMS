@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">Profil Saya</li>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h1 class="h6 fw-bold mb-0">Pengaturan Profil Pribadi</h1>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Nomor Identitas (NIM/NIDN/NIP)</label>
                                <input type="text" class="form-control bg-light" value="{{ $user->identity_number }}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Email</label>
                                <input type="email" class="form-control bg-light" value="{{ $user->email }}" disabled>
                            </div>
                            <div class="col-md-6">
                                <label for="name" class="form-label small fw-semibold">Nama Lengkap</label>
                                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="study_program" class="form-label small fw-semibold">Program Studi</label>
                                <input type="text" id="study_program" name="study_program" class="form-control" value="{{ old('study_program', $user->study_program) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label small fw-semibold">Nomor Telepon</label>
                                <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Peran Akun</label>
                                <input type="text" class="form-control bg-light text-uppercase" value="{{ $user->role }}" disabled>
                            </div>

                            <hr class="my-3">
                            <div class="col-12">
                                <h2 class="h6 fw-semibold mb-1">Ubah Kata Sandi (Opsional)</h2>
                                <p class="small text-muted mb-2">Kosongkan apabila Anda tidak ingin mengubah kata sandi saat ini.</p>
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label small fw-semibold">Kata Sandi Baru</label>
                                <input type="password" id="password" name="password" class="form-control" placeholder="Min. 8 karakter (huruf & angka)">
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Kata Sandi Baru</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi baru">
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-sinau-primary px-4">
                                <i class="bi bi-save me-1" aria-hidden="true"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
