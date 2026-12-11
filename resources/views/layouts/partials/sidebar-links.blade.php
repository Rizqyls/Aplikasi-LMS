@php
    $dashboardRoute = auth()->user()->dashboardRoute();

    /*
     * Menu per role. Kunci "active" berisi pola nama rute yang membuat menu
     * tersebut menyala, termasuk sub-halaman/aksi turunannya. Kunci opsional
     * "activeIcon" dipakai sebagai ikon versi terisi saat menu aktif.
     */
    $roleMenus = match ($role) {
        'tendik' => [
            [
                'route' => 'tendik.users.index',
                'active' => ['tendik.users.*'],
                'icon' => 'bi-people',
                'activeIcon' => 'bi-people-fill',
                'label' => 'Manajemen Pengguna',
            ],
            [
                'route' => 'tendik.logs.index',
                'active' => ['tendik.logs.*'],
                'icon' => 'bi-journal-text',
                'label' => 'Log Aktivitas',
            ],
        ],
        'dosen' => [
            [
                'route' => 'dosen.classrooms.index',
                'active' => ['dosen.classrooms.*', 'dosen.materials.*', 'dosen.announcements.*', 'dosen.reports.*'],
                'icon' => 'bi-easel2',
                'activeIcon' => 'bi-easel2-fill',
                'label' => 'Kelas Saya',
            ],
            [
                'route' => 'dosen.assignments.index',
                'active' => ['dosen.assignments.*', 'dosen.submissions.*'],
                'icon' => 'bi-clipboard-check',
                'activeIcon' => 'bi-clipboard-check-fill',
                'label' => 'Tugas & Penilaian',
            ],
        ],
        default => [
            [
                'route' => 'mahasiswa.classrooms.index',
                'active' => ['mahasiswa.classrooms.*'],
                'icon' => 'bi-easel2',
                'activeIcon' => 'bi-easel2-fill',
                'label' => 'Kelas Saya',
            ],
            [
                'route' => 'mahasiswa.assignments.index',
                'active' => ['mahasiswa.assignments.*'],
                'icon' => 'bi-journal-check',
                'label' => 'Tugas',
            ],
            [
                'route' => 'mahasiswa.grades.index',
                'active' => ['mahasiswa.grades.*'],
                'icon' => 'bi-award',
                'activeIcon' => 'bi-award-fill',
                'label' => 'Nilai',
            ],
        ],
    };

    $menuSections = [
        [
            'title' => 'Menu Utama',
            'items' => array_merge([
                [
                    'route' => $dashboardRoute,
                    'active' => [$dashboardRoute],
                    'icon' => 'bi-house-door',
                    'activeIcon' => 'bi-house-door-fill',
                    'label' => 'Beranda',
                ],
            ], $roleMenus),
        ],
        [
            'title' => 'Akun',
            'items' => [
                [
                    'route' => 'profile.edit',
                    'active' => ['profile.*'],
                    'icon' => 'bi-person-circle',
                    'label' => 'Profil Saya',
                ],
            ],
        ],
    ];
@endphp

@foreach ($menuSections as $section)
    <div @class(['sinau-nav-section', 'mb-0' => $loop->last])>
        <p class="sinau-nav-heading">{{ $section['title'] }}</p>
        <ul class="nav flex-column gap-1">
            @foreach ($section['items'] as $item)
                @php
                    $isActive = request()->routeIs(...$item['active']);
                @endphp
                <li class="nav-item">
                    <a href="{{ route($item['route']) }}"
                        @class(['nav-link', 'active' => $isActive])
                        @if ($isActive) aria-current="page" @endif>
                        <i class="bi {{ $isActive ? ($item['activeIcon'] ?? $item['icon']) : $item['icon'] }}" aria-hidden="true"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
@endforeach
