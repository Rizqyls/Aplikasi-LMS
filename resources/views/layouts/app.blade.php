<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/favicon.png') }}">
    <title>@yield('title', 'Dashboard') — LMS Sinau UNBUD</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/sinau-auth.css') }}" rel="stylesheet">
    <style>
        /* ===== Sidebar LMS Sinau UNBUD (desktop: statis/sticky, mobile: offcanvas) ===== */
        .sinau-sidebar {
            --sinau-sidebar-width: 264px;
            --sinau-sidebar-accent: #93c5fd;
            --sinau-sidebar-divider: rgba(255, 255, 255, 0.14);
            --bs-offcanvas-width: var(--sinau-sidebar-width);
            --bs-offcanvas-bg: var(--sinau-primary);
            --bs-offcanvas-color: #ffffff;
            width: var(--sinau-sidebar-width);
            min-height: 0;
            color: #ffffff;
            background-color: var(--sinau-primary);
            background-image: linear-gradient(180deg, #1e3a8a 0%, #1b357f 55%, #172e6e 100%);
        }

        .sinau-sidebar-inner {
            display: flex;
            flex-direction: column;
            width: 100%;
            height: 100%;
            padding: 1rem 0.875rem;
        }

        /* Header / brand */
        .sinau-sidebar-brand {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            padding: 0.25rem 0.375rem 1rem;
            margin-bottom: 1.25rem;
            border-bottom: 1px solid var(--sinau-sidebar-divider);
        }

        .sinau-brand-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-width: 0;
            color: #ffffff;
            text-decoration: none;
        }

        .sinau-brand-link:hover,
        .sinau-brand-link:focus-visible {
            color: #ffffff;
        }

        .sinau-brand-logo {
            display: inline-flex;
            flex: 0 0 44px;
            width: 44px;
            height: 44px;
            padding: 2px;
            border-radius: 50%;
            background-color: #ffffff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
        }

        .sinau-brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
        }

        .sinau-brand-text {
            display: flex;
            flex-direction: column;
            min-width: 0;
            line-height: 1.2;
        }

        .sinau-brand-title {
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            white-space: nowrap;
        }

        .sinau-brand-subtitle {
            margin-top: 0.125rem;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.14em;
            color: rgba(255, 255, 255, 0.65);
        }

        /* Navigasi */
        .sinau-sidebar-nav {
            flex: 1 1 auto;
            min-height: 0;
            margin: 0 -0.25rem;
            padding: 0 0.25rem;
            overflow-y: auto;
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.25) transparent;
        }

        .sinau-nav-section {
            margin-bottom: 1.25rem;
        }

        .sinau-nav-heading {
            margin: 0 0 0.5rem;
            padding: 0 0.9rem;
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.5);
        }

        .sinau-sidebar .nav-link {
            position: relative;
            min-height: 2.75rem;
            padding: 0.6rem 0.9rem;
            transition: background-color 0.15s ease-in-out, color 0.15s ease-in-out;
        }

        .sinau-sidebar .nav-link i {
            flex-shrink: 0;
            width: 1.25rem;
            font-size: 1.1rem;
            text-align: center;
        }

        .sinau-sidebar .nav-link span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .sinau-sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }

        .sinau-sidebar .nav-link:focus-visible {
            outline: 2px solid var(--sinau-sidebar-accent);
            outline-offset: -2px;
            box-shadow: none;
        }

        .sinau-sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.18);
            color: #ffffff;
            font-weight: 600;
        }

        .sinau-sidebar .nav-link.active::before {
            content: "";
            position: absolute;
            top: 0.55rem;
            bottom: 0.55rem;
            left: 0;
            width: 4px;
            border-radius: 0 4px 4px 0;
            background-color: var(--sinau-sidebar-accent);
        }

        /* Footer sidebar: tahun akademik + logout */
        .sinau-sidebar-footer {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--sinau-sidebar-divider);
        }

        .sinau-academic-year {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.6rem 0.75rem;
            border-radius: 0.5rem;
            background-color: rgba(255, 255, 255, 0.08);
            line-height: 1.25;
        }

        .sinau-academic-year i {
            font-size: 1.1rem;
            color: var(--sinau-sidebar-accent);
        }

        .sinau-academic-year small {
            display: block;
            font-size: 0.66rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.6);
        }

        .sinau-academic-year strong {
            font-size: 0.85rem;
            font-weight: 600;
        }

        .sinau-logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            width: 100%;
            padding: 0.6rem 0.9rem;
            font-size: 0.9rem;
            font-weight: 600;
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 0.5rem;
            transition: background-color 0.15s ease-in-out, color 0.15s ease-in-out, border-color 0.15s ease-in-out;
        }

        .sinau-logout-btn:hover,
        .sinau-logout-btn:focus-visible,
        .sinau-logout-btn:active {
            color: var(--sinau-primary) !important;
            background-color: #ffffff !important;
            border-color: #ffffff !important;
        }

        /* Header aplikasi */
        .sinau-app-main {
            min-width: 0;
        }

        .sinau-menu-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            padding: 0;
            color: var(--sinau-primary);
            border: 1px solid var(--sinau-border);
            border-radius: 0.5rem;
            background-color: #ffffff;
        }

        .sinau-menu-toggle:hover,
        .sinau-menu-toggle:focus-visible {
            color: #ffffff;
            background-color: var(--sinau-primary);
            border-color: var(--sinau-primary);
        }

        /* Shell aplikasi: clip (bukan hidden) agar position: sticky sidebar tetap bekerja */
        .sinau-app-shell {
            display: flex;
            min-height: 100vh;
            overflow-x: clip;
        }

        /*
         * Isi sidebar SELALU vertikal. Bootstrap (>= lg) memberi
         * ".offcanvas-lg .offcanvas-body { display:flex; flex-grow:0; padding:0 }"
         * tanpa flex-direction (default: row) -> isi jadi menyamping. Ditimpa di sini.
         */
        .sinau-sidebar.offcanvas-lg .offcanvas-body.sinau-sidebar-inner {
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
            width: 100%;
            height: 100%;
            min-height: 0;
            padding: 1rem 0.875rem;
            overflow: hidden;
        }

        .sinau-sidebar .sinau-sidebar-brand,
        .sinau-sidebar .sinau-sidebar-footer {
            flex: 0 0 auto;
        }

        .sinau-sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            color: rgba(255, 255, 255, 0.82);
            border-radius: 0.5rem;
        }

        /* Desktop (>= lg): sidebar tampil permanen, menempel saat scroll, dan bisa dibuka/tutup */
        @media (min-width: 992px) {
            .sinau-sidebar.offcanvas-lg {
                position: sticky !important;
                top: 0;
                z-index: 1030;
                display: flex;
                flex-direction: column;
                flex: 0 0 var(--sinau-sidebar-width);
                width: var(--sinau-sidebar-width) !important;
                height: 100vh !important;
                height: 100dvh !important;
                visibility: visible !important;
                transform: none !important;
                background-color: var(--sinau-primary) !important;
                transition: margin-left 0.25s ease, visibility 0.25s ease;
            }

            /* Ditutup: sidebar bergeser keluar penuh, konten utama (flex-grow-1) melebar */
            .sinau-sidebar.offcanvas-lg.is-collapsed {
                margin-left: calc(-1 * var(--sinau-sidebar-width));
                visibility: hidden !important;
            }

            /*
             * Gradasi putih kecil (±260px) HANYA di pojok kiri atas, HANYA saat sidebar ditutup,
             * agar pita pojok kiri atas bg.jpeg tidak menimpa judul. Bagian lain bg.jpeg
             * (watermark UNBUD & pita kanan bawah) tidak tersentuh sama sekali.
             */
            .sinau-app-main {
                position: relative;
            }

            .sinau-app-main > * {
                position: relative;
                z-index: 1;
            }

            .sinau-app-main::before {
                content: "";
                position: absolute;
                top: 0;
                left: 0;
                z-index: 0;
                width: 260px;
                height: 260px;
                pointer-events: none;
                background: radial-gradient(circle at top left,
                        rgba(255, 255, 255, 0.95) 0%,
                        rgba(255, 255, 255, 0.8) 40%,
                        rgba(255, 255, 255, 0) 72%);
                opacity: 0;
                transition: opacity 0.25s ease;
            }

            .sinau-sidebar.offcanvas-lg.is-collapsed + .sinau-app-main::before {
                opacity: 1;
            }
        }

        /* Mobile/tablet (< lg): sidebar menjadi offcanvas via tombol garis tiga */
        @media (max-width: 991.98px) {
            .sinau-sidebar.offcanvas-lg {
                max-width: 85vw;
                border-right: 0;
                box-shadow: 0 0 40px rgba(15, 23, 42, 0.35);
            }
        }
    </style>
</head>

<body class="sinau-app-body">
    @php
    $authUser = auth()->user();
    $role = $authUser->role;
    $studentClasses = $role === 'mahasiswa'
        ? $authUser->enrolledClassrooms()->get(['classrooms.class_code', 'classrooms.name'])
        : collect();
    @endphp

    <div class="sinau-app-shell">
        <!-- Sidebar: satu markup untuk desktop (sticky, bisa dibuka/tutup) & mobile (offcanvas < lg) -->
        <aside class="sinau-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="appSidebar" aria-labelledby="appSidebarLabel">
            <div class="offcanvas-body sinau-sidebar-inner">
                <!-- 1. Header logo UNBUD -->
                <div class="sinau-sidebar-brand">
                    <a href="{{ route($authUser->dashboardRoute()) }}" class="sinau-brand-link">
                        <span class="sinau-brand-logo">
                            <img src="{{ asset('images/favicon.png') }}" alt="Logo Universitas Budiman" width="40" height="40">
                        </span>
                        <span class="sinau-brand-text">
                            <span class="sinau-brand-title" id="appSidebarLabel">LMS SINAU</span>
                            <span class="sinau-brand-subtitle">UNBUD</span>
                        </span>
                    </a>
                    <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#appSidebar" aria-label="Tutup menu navigasi"></button>
                </div>

                <!-- 2. Daftar menu navigasi (flex-grow, scroll bila penuh) -->
                <nav aria-label="Navigasi Utama" class="sinau-sidebar-nav flex-grow-1">
                    @include('layouts.partials.sidebar-links', ['role' => $role])
                </nav>

                <!-- 3. Tahun Akademik & 4. Logout -->
                <div class="sinau-sidebar-footer">
                    <div class="sinau-academic-year">
                        <i class="bi bi-calendar3" aria-hidden="true"></i>
                        <div>
                            <small>Tahun Akademik</small>
                            <strong>2026/2027 Ganjil</strong>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn sinau-logout-btn" id="sidebarLogoutBtn">
                            <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                            <span>Keluar (Logout)</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="sinau-app-main flex-grow-1 d-flex flex-column min-vh-100">
            <header class="sinau-app-header px-3 px-lg-4 py-3 d-flex justify-content-between align-items-center gap-2 flex-wrap">
                <div class="d-flex align-items-center gap-2">
                    <button
                        class="btn sinau-menu-toggle d-lg-none flex-shrink-0"
                        type="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#appSidebar"
                        aria-controls="appSidebar"
                        aria-label="Buka menu navigasi">
                        <i class="bi bi-list fs-4" aria-hidden="true"></i>
                    </button>
                    <button
                        id="sidebarToggleBtn"
                        class="btn btn-outline-secondary btn-sm d-none d-lg-inline-flex align-items-center justify-content-center"
                        type="button"
                        aria-expanded="true"
                        aria-controls="appSidebar"
                        title="Tutup sidebar navigasi"
                        aria-label="Buka atau tutup sidebar navigasi">
                        <i class="bi bi-layout-sidebar-inset fs-6" aria-hidden="true"></i>
                    </button>
                    <div>
                        <span class="fw-semibold text-dark">@yield('page-title', 'Dashboard')</span>
                        <span class="badge text-bg-primary text-uppercase">{{ $role }}</span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 ms-auto">
                    <div class="text-end">
                        <div class="small fw-semibold text-dark">
                            {{ $authUser->name }}
                            <span class="badge text-bg-light border text-dark ms-1">
                                {{ $role === 'mahasiswa' ? 'NIM' : ($role === 'dosen' ? 'NIDN' : 'NIP') }}: {{ $authUser->identity_number }}
                            </span>
                        </div>
                        <div class="text-muted" style="font-size: 0.75rem;">
                            {{ $authUser->email }}
                            @if ($role === 'mahasiswa')
                                &bull;
                                @if ($studentClasses->isNotEmpty())
                                    <span class="text-primary fw-medium">
                                        Kelas: {{ $studentClasses->pluck('class_code')->implode(', ') }}
                                    </span>
                                @else
                                    <span class="text-secondary">Belum ada kelas</span>
                                @endif
                            @endif
                        </div>
                    </div>
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px;" aria-hidden="true">
                        <i class="bi bi-person-fill fs-5"></i>
                    </div>
                </div>
            </header>

            <main class="p-3 p-lg-4 flex-grow-1">
                @hasSection('breadcrumbs')
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb small mb-0">
                        <li class="breadcrumb-item"><a href="{{ route($authUser->dashboardRoute()) }}">Beranda</a></li>
                        @yield('breadcrumbs')
                    </ol>
                </nav>
                @endif

                @if ($errors->any())
                <div class="alert sinau-alert-danger alert-dismissible fade show mb-3" role="alert">
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-exclamation-triangle-fill mt-1 flex-shrink-0" aria-hidden="true"></i>
                        <div class="small">
                            @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
                @endif

                @yield('content')
            </main>

            <footer class="sinau-footer text-center pb-4 px-3">
                &copy; {{ date('Y') }} LMS Sinau &ndash; Universitas Budiman (UNBUD).
            </footer>
        </div>
    </div>

    <!-- Toast Notification Container (PRD 3.2 & SDD 6.1) -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1080;">
        @if (session('success'))
        <div class="toast align-items-center text-white border-0 show" style="background-color: #10B981;" role="status" aria-live="polite" data-bs-autohide="true" data-bs-delay="4500">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
            </div>
        </div>
        @endif

        @if (session('error'))
        <div class="toast align-items-center text-white border-0 show" style="background-color: #EF4444;" role="alert" aria-live="assertive" data-bs-autohide="true" data-bs-delay="5500">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2">
                    <i class="bi bi-x-circle-fill" aria-hidden="true"></i>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
            </div>
        </div>
        @endif

        @if (session('warning'))
        <div class="toast align-items-center text-dark border-0 show" style="background-color: #F59E0B;" role="status" aria-live="polite" data-bs-autohide="true" data-bs-delay="5000">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2 fw-medium">
                    <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
                    <span>{{ session('warning') }}</span>
                </div>
                <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
            </div>
        </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="{{ asset('js/sinau-auth.js') }}"></script>
    <script>
        document.querySelectorAll('.toast').forEach((el) => {
            new bootstrap.Toast(el).show();
        });

        // Buka/tutup sidebar khusus desktop (>= lg). Mobile tetap memakai offcanvas Bootstrap.
        (() => {
            const sidebar = document.getElementById('appSidebar');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const storageKey = 'sinau_sidebar_collapsed';
            if (!sidebar || !toggleBtn) return;

            const applyState = (collapsed) => {
                sidebar.classList.toggle('is-collapsed', collapsed);
                toggleBtn.setAttribute('aria-expanded', String(!collapsed));
                toggleBtn.setAttribute('title', collapsed ? 'Buka sidebar navigasi' : 'Tutup sidebar navigasi');
            };

            try {
                applyState(localStorage.getItem(storageKey) === 'true');
            } catch (e) {
                applyState(false);
            }

            toggleBtn.addEventListener('click', () => {
                const next = !sidebar.classList.contains('is-collapsed');
                applyState(next);
                try {
                    localStorage.setItem(storageKey, String(next));
                } catch (e) {
                    // localStorage tidak tersedia: abaikan
                }
            });
        })();
    </script>
</body>

</html>