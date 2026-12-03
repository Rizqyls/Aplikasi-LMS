<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk ke Portal Sinau — LMS Sinau UNJANI</title>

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

                    <h1 class="sinau-login-title mb-1">Masuk ke Portal Sinau</h1>
                    <p class="sinau-login-subtitle mb-0">
                        Learning Management System &bull; Teknik Informatika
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
                    id="sinauLoginForm"
                    method="POST"
                    action="{{ route('login.attempt') }}"
                    novalidate
                >
                    @csrf

                    <div class="mb-3">
                        <label for="login" class="form-label sinau-form-label">
                            Email / Nomor Identitas (NIM/NIDN)
                        </label>
                        <div class="input-group sinau-input-group has-validation">
                            <span class="input-group-text bg-light text-secondary" aria-hidden="true">
                                <i class="bi bi-person-badge"></i>
                            </span>
                            <input
                                type="text"
                                id="login"
                                name="login"
                                value="{{ old('login') }}"
                                class="form-control @error('login') is-invalid @enderror"
                                placeholder="Contoh: mahasiswa@unjani.ac.id atau 2450081136"
                                autocomplete="username"
                                required
                                autofocus
                            >
                            <div class="invalid-feedback">
                                Email atau Nomor Identitas wajib diisi.
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label sinau-form-label">
                            Kata Sandi
                        </label>
                        <div class="input-group sinau-input-group has-validation">
                            <span class="input-group-text bg-light text-secondary" aria-hidden="true">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Masukkan kata sandi Anda"
                                autocomplete="current-password"
                                required
                            >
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
                            <div class="invalid-feedback">
                                Kata sandi wajib diisi.
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                value="1"
                                id="remember"
                                name="remember"
                                @checked(old('remember'))
                            >
                            <label class="form-check-label small text-secondary" for="remember">
                                Ingat sesi saya
                            </label>
                        </div>
                        <a href="{{ route('password.request') }}" class="small fw-semibold text-decoration-none" style="color: var(--sinau-primary-accent);">
                            Lupa Password?
                        </a>
                    </div>

                    <div class="d-grid">
                        <button
                            type="submit"
                            id="loginSubmitBtn"
                            class="btn btn-sinau-primary d-inline-flex align-items-center justify-content-center gap-2"
                        >
                            <span
                                id="loginSubmitSpinner"
                                class="spinner-border spinner-border-sm d-none"
                                role="status"
                                aria-hidden="true"
                            ></span>
                            <span id="loginSubmitText">MASUK SISTEM</span>
                        </button>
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
