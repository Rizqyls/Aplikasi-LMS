<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Sinau UNBUD</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/sinau-auth.css') }}" rel="stylesheet">
</head>
<body class="sinau-app-body">
    @php
        $authUser = auth()->user();
        $role = $authUser->role;
    @endphp

    <div class="d-flex">
        <!-- Sidebar Desktop -->
        <aside class="sinau-sidebar d-none d-lg-flex flex-column p-3 flex-shrink-0">
            <div class="d-flex align-items-center gap-2 px-2 py-2 mb-3 border-bottom border-light border-opacity-25">
                <i class="bi bi-mortarboard-fill fs-4" aria-hidden="true"></i>
                <div>
                    <div class="fw-bold lh-sm">Sinau</div>
                    <small class="text-white-50">UNBUD</small>
                </div>
            </div>

            <nav aria-label="Navigasi Utama" class="flex-grow-1">
                @include('layouts.partials.sidebar-links', ['role' => $role])
            </nav>

            <div class="pt-3 border-top border-light border-opacity-25">
                <div class="px-2 mb-2 small text-white-50">
                    <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>
                    TA 2026/2027 Ganjil
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2 btn-sm py-2">
                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                        <span>Keluar (Logout)</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-grow-1 d-flex flex-column min-vh-100">
            <header class="sinau-app-header px-3 px-lg-4 py-3 d-flex justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <button
                        class="btn btn-outline-secondary btn-sm d-lg-none"
                        type="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#mobileSidebar"
                        aria-controls="mobileSidebar"
                        aria-label="Buka menu navigasi"
                    >
                        <i class="bi bi-list fs-5" aria-hidden="true"></i>
                    </button>
                    <div>
                        <span class="fw-semibold text-dark">@yield('page-title', 'Dashboard')</span>
                        <span class="badge text-bg-primary ms-2 text-uppercase">{{ $role }}</span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <div class="text-end d-none d-sm-block">
                        <div class="small fw-semibold text-dark">{{ $authUser->name }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">{{ $authUser->identity_number }} &bull; {{ $authUser->email }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm d-inline-flex align-items-center gap-1" id="headerLogoutBtn">
                            <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                            <span>Logout</span>
                        </button>
                    </form>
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

    <!--- Sidebar Mobile Offcanvas --->
    <div class="offcanvas offcanvas-start sinau-sidebar text-white" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
        <div class="offcanvas-header border-bottom border-light border-opacity-25">
            <h2 class="offcanvas-title fs-5 fw-bold" id="mobileSidebarLabel">SINAU &ndash; UNBUD</h2>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <div class="flex-grow-1">
                @include('layouts.partials.sidebar-links', ['role' => $role])
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                    <span>Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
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
    <footer class="sinau-footer text-center pb-4 px-3">
        &copy; {{ date('Y') }} Sinau &ndash; Universitas Budiman (UNBUD). 
    </footer>
</body>
</html>
