<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Lupa Kata Sandi — LMS Sinau UNJANI</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/sinau-auth.css') }}" rel="stylesheet">
</head>
<body class="sinau-auth-body">
    <header class="sinau-topbar py-3 px-3">
        <div class="container text-center">
            <span class="sinau-topbar-title">
                <i class="bi bi-mortarboard-fill me-2" aria-hidden="true"></i>
                LMS &ldquo;SINAU&rdquo; &ndash; UNJANI
            </span>
        </div>
    </header>

    <main class="sinau-auth-wrapper">
        <div class="sinau-login-card">
            <div class="sinau-card-accent"></div>

            <div class="p-4 p-sm-5">
                <div class="text-center mb-4">
                    @php
                        $officialLogoPath = collect([
                            'images/logo-unjani.png',
                            'images/logo-unjani.svg',
                            'images/unjani.png',
                            'img/logo-unjani.png',
                        ])->first(fn (string $path) => file_exists(public_path($path)));
                    @endphp

                    @if ($officialLogoPath)
                        <img
                            src="{{ asset($officialLogoPath) }}"
                            alt="Logo Universitas Jenderal Achmad Yani"
                            class="sinau-logo-img mb-3"
                        >
                    @else
                        <div class="sinau-brand-badge mb-3">
                            <i class="bi bi-building-fill" aria-hidden="true"></i>
                            <span>UNIVERSITAS JENDERAL ACHMAD YANI</span>
                        </div>
                    @endif

                    <h1 class="sinau-login-title mb-2">Lupa Kata Sandi?</h1>
                    <p class="sinau-login-subtitle mb-0">
                        Masukkan alamat email yang terdaftar pada akun LMS Sinau Anda. Kami akan mengirimkan tautan untuk mengatur ulang kata sandi Anda.
                    </p>
                </div>

                @if (session('status'))
                    <div class="alert sinau-alert-success d-flex align-items-start gap-2 py-2 px-3 mb-3" role="status">
                        <i class="bi bi-check-circle-fill mt-1 flex-shrink-0" aria-hidden="true"></i>
                        <div class="small fw-medium">{{ session('status') }}</div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert sinau-alert-danger d-flex align-items-start gap-2 py-2 px-3 mb-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill mt-1 flex-shrink-0" aria-hidden="true"></i>
                        <div class="small fw-medium">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form
                    method="POST"
                    action="{{ route('password.email') }}"
                    data-sinau-auth-form
                    novalidate
                >
                    @csrf

                    <div class="mb-4">
                        <label for="email" class="form-label sinau-form-label">
                            Alamat Email Terdaftar
                        </label>
                        <div class="input-group sinau-input-group has-validation">
                            <span class="input-group-text bg-light text-secondary" aria-hidden="true">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="Contoh: mahasiswa@unjani.ac.id"
                                autocomplete="email"
                                required
                                autofocus
                            >
                            <div class="invalid-feedback">
                                Masukkan alamat email yang valid.
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button
                            type="submit"
                            class="btn btn-sinau-primary d-inline-flex align-items-center justify-content-center gap-2"
                        >
                            <span
                                class="spinner-border spinner-border-sm d-none"
                                role="status"
                                aria-hidden="true"
                            ></span>
                            <span data-loading-text="MENGIRIM LINK...">Kirim Link Reset Password</span>
                        </button>

                        <a
                            href="{{ route('login') }}"
                            class="btn btn-outline-secondary d-inline-flex align-items-center justify-content-center gap-2 py-2"
                        >
                            <i class="bi bi-arrow-left" aria-hidden="true"></i>
                            <span>Kembali ke Halaman Login</span>
                        </a>
                    </div>
                </form>
            </div>

            <div class="sinau-help-box px-4 py-3 text-center">
                <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
                <span>Kendala Akun? Hubungi Tendik</span>
            </div>
        </div>
    </main>

    <footer class="sinau-footer text-center pb-4 px-3">
        &copy; {{ date('Y') }} LMS Sinau &ndash; Universitas Jenderal Achmad Yani (UNJANI)
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="{{ asset('js/sinau-auth.js') }}"></script>
</body>
</html>
