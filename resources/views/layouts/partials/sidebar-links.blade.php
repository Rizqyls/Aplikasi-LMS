<ul class="nav flex-column gap-1">
    <li class="nav-item">
        <a href="{{ route(auth()->user()->dashboardRoute()) }}" class="nav-link {{ request()->routeIs('*.dashboard') ? 'active' : '' }}">
            <i class="bi bi-house-door" aria-hidden="true"></i>
            <span>Beranda</span>
        </a>
    </li>

    @if ($role === 'tendik')
        <li class="nav-item">
            <a href="{{ route('tendik.users.index') }}" class="nav-link {{ request()->routeIs('tendik.users.*') ? 'active' : '' }}">
                <i class="bi bi-people" aria-hidden="true"></i>
                <span>Manajemen Pengguna</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('tendik.logs.index') }}" class="nav-link {{ request()->routeIs('tendik.logs.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text" aria-hidden="true"></i>
                <span>Log Aktivitas</span>
            </a>
        </li>
    @elseif ($role === 'dosen')
        <li class="nav-item">
            <a href="{{ route('dosen.classrooms.index') }}" class="nav-link {{ request()->routeIs('dosen.classrooms.*') ? 'active' : '' }}">
                <i class="bi bi-easel2" aria-hidden="true"></i>
                <span>Kelas Saya</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('dosen.assignments.index') }}" class="nav-link {{ request()->routeIs('dosen.assignments.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-check" aria-hidden="true"></i>
                <span>Tugas &amp; Penilaian</span>
            </a>
        </li>
    @else
        <li class="nav-item">
            <a href="{{ route('mahasiswa.classrooms.index') }}" class="nav-link {{ request()->routeIs('mahasiswa.classrooms.*') ? 'active' : '' }}">
                <i class="bi bi-easel2" aria-hidden="true"></i>
                <span>Kelas Saya</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('mahasiswa.assignments.index') }}" class="nav-link {{ request()->routeIs('mahasiswa.assignments.*') ? 'active' : '' }}">
                <i class="bi bi-journal-check" aria-hidden="true"></i>
                <span>Tugas</span>
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('mahasiswa.grades.index') }}" class="nav-link {{ request()->routeIs('mahasiswa.grades.*') ? 'active' : '' }}">
                <i class="bi bi-award" aria-hidden="true"></i>
                <span>Nilai</span>
            </a>
        </li>
    @endif

    <li class="nav-item">
        <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
            <i class="bi bi-person-circle" aria-hidden="true"></i>
            <span>Profil Saya</span>
        </a>
    </li>
</ul>
