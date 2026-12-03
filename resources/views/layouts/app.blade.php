<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — LMS Sinau UNJANI</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/sinau-auth.css') }}" rel="stylesheet">
</head>

<body class="sinau-app-body">
    <div class="d-flex">
        <!-- Sidebar Desktop -->
        <aside class="sinau-sidebar d-none d-lg-flex flex-column p-3 flex-shrink-0">
            <div class="d-flex align-items-center gap-2 px-2 py-2 mb-3 border-bottom border-light border-opacity-25">
                <i class="bi bi-mortarboard-fill fs-4" aria-hidden="true"></i>
                <div>
                    <div class="fw-bold lh-sm">LMS SINAU</div>
                    <small class="text-white-50">UNJANI</small>
                </div>
            </div>

            <nav aria-label="Navigasi Utama" class="flex-grow-1">
                <ul class="nav flex-column gap-1">
                    <li class="nav-item">
                        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="nav-link active">
                            <i class="bi bi-house-door" aria-hidden="true"></i>
                            <span>Beranda</span>
                        </a>
                    </li>
                    @yield('sidebar-menu')
                </ul>
            </nav>

            <div class="pt-3 border-top border-light border-opacity-25">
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
            <header class="sinau-app-header px-3 px-lg-4 py-3 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <button
                        class="btn btn-outline-secondary btn-sm d-lg-none"
                        type="button"
                        data-bs-toggle="offcanvas"
                        data-bs-target="#mobileSidebar"
                        aria-controls="mobileSidebar"
                        aria-label="Buka menu navigasi">
                        <i class="bi bi-list fs-5" aria-hidden="true"></i>
                    </button>
                    <div>
                        <span class="fw-semibold text-dark">@yield('page-title', 'Dashboard')</span>
                        <span class="badge text-bg-primary ms-2 text-uppercase">{{ auth()->user()->role }}</span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <div class="text-end d-none sm:d-block d-sm-block">
                        <div class="small fw-semibold text-dark">{{ auth()->user()->name }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">{{ auth()->user()->email }}</div>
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
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Sidebar Mobile Offcanvas -->
    <div class="offcanvas offcanvas-start sinau-sidebar text-white" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
        <div class="offcanvas-header border-bottom border-light border-opacity-25">
            <h2 class="offcanvas-title fs-5 fw-bold" id="mobileSidebarLabel">LMS SINAU &ndash; UNJANI</h2>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <ul class="nav flex-column gap-1 flex-grow-1">
                <li class="nav-item">
                    <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="nav-link active">
                        <i class="bi bi-house-door" aria-hidden="true"></i>
                        <span>Beranda</span>
                    </a>
                </li>
                @yield('sidebar-menu')
            </ul>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2">
                    <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                    <span>Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </div>
    <footer class="sinau-footer text-center pb-4 px-3">
        &copy; {{ date('Y') }} LMS Sinau &ndash; Universitas Jenderal Achmad Yani (UNJANI)
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>