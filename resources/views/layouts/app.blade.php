<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>
        @yield('title', 'HIS') — {{ config('app.name') }}
    </title>

    {{-- Font Awesome --}}
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
    >

    @vite([
        'resources/css/app.scss',
        'resources/js/app.js'
    ])
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    {{-- HEADER --}}
    <nav class="app-header navbar navbar-expand bg-body shadow-sm">

        <div class="container-fluid">

            <button class="nav-link btn"
                    data-lte-toggle="sidebar">

                <i class="fa-solid fa-bars fs-4"></i>

            </button>

            <div class="ms-auto d-flex align-items-center gap-3">

                {{-- NOTIFICATION --}}
                <div class="dropdown">

                    <button class="btn btn-light position-relative"
                            data-bs-toggle="dropdown">

                        <i class="fa-solid fa-bell"></i>

                        @if(auth()->user()->unreadNotifications()->count())

                            <span
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">

                                {{ auth()->user()->unreadNotifications()->count() }}

                            </span>

                        @endif

                    </button>

                    <div class="dropdown-menu dropdown-menu-end p-2 shadow"
                         style="width:340px">

                        @forelse(
                            auth()->user()
                                ->unreadNotifications()
                                ->limit(5)
                                ->get() as $n
                        )

                            <form
                                method="post"
                                action="{{ route('notifications.read', $n->id) }}"
                            >

                                @csrf

                                <button class="dropdown-item text-wrap">

                                    <strong>
                                        {{ $n->data['title'] ?? 'Notifikasi' }}
                                    </strong>

                                    <small class="d-block text-secondary">
                                        {{ $n->data['message'] ?? '' }}
                                    </small>

                                </button>

                            </form>

                        @empty

                            <div class="p-3 text-secondary">
                                Tidak ada notifikasi baru.
                            </div>

                        @endforelse

                    </div>

                </div>

                {{-- USER --}}
                <span class="fw-semibold">
                    {{ str_replace(' HIS', '', auth()->user()->name) }}
                </span>

                {{-- LOGOUT --}}
                <form method="post"
                      action="{{ route('logout') }}">

                    @csrf

                    <button class="btn btn-outline-danger btn-sm">

                        <i class="fa-solid fa-right-from-bracket me-1"></i>

                        Keluar

                    </button>

                </form>

            </div>

        </div>

    </nav>


    {{-- SIDEBAR --}}
    <aside class="app-sidebar bg-dark shadow"
           data-bs-theme="dark">

        {{-- BRAND --}}
        <div class="sidebar-brand">

            <a href="{{ route('dashboard') }}"
               class="brand-link d-flex align-items-center">

                <img
                    src="data:image/png;base64,{{ base64_encode(file_get_contents(resource_path('views/pages/assets/logo/unmul.png'))) }}"
                    alt="Logo Universitas Mulawarman"
                    class="brand-image"
                    style="
                        width:42px;
                        height:42px;
                        object-fit:contain;
                        margin-left:8px;
                    "
                >

                <span class="brand-text fw-semibold ms-2">
                    UNMUL
                </span>

            </a>

        </div>


        {{-- MENU --}}
        <div class="sidebar-wrapper">

            <nav class="mt-2">

                <ul class="nav sidebar-menu flex-column"
                    data-lte-toggle="treeview">

                    <li class="nav-header">
                        UTAMA
                    </li>

                    @php
                        $menus = [
                            [
                                'dashboard',
                                'fa-solid fa-gauge-high',
                                'Dashboard'
                            ],
                            [
                                'patients.index',
                                'fa-solid fa-users',
                                'Pasien'
                            ],
                            [
                                'doctors.index',
                                'fa-solid fa-user-doctor',
                                'Dokter'
                            ],
                            [
                                'nurses.index',
                                'fa-solid fa-user-nurse',
                                'Perawat'
                            ],
                            [
                                'outpatient-visits.index',
                                'fa-solid fa-stethoscope',
                                'Rawat Jalan'
                            ],
                            [
                                'inpatient-admissions.index',
                                'fa-solid fa-bed-pulse',
                                'Rawat Inap'
                            ],
                            [
                                'buildings.index',
                                'fa-solid fa-building',
                                'Gedung'
                            ],
                            [
                                'floors.index',
                                'fa-solid fa-layer-group',
                                'Lantai'
                            ],
                            [
                                'rooms.index',
                                'fa-solid fa-door-open',
                                'Ruangan'
                            ],
                            [
                                'beds.index',
                                'fa-solid fa-bed',
                                'Bed'
                            ],
                        ];
                    @endphp

                    @foreach($menus as $menu)

                        <li class="nav-item">

                            <a
                                href="{{ route($menu[0]) }}"
                                class="nav-link
                                {{
                                    request()->routeIs(
                                        str_replace('.index', '.*', $menu[0])
                                    )
                                    ? 'active'
                                    : ''
                                }}"
                            >

                                <i
                                    class="nav-icon {{ $menu[1] }}"
                                    style="width:24px;text-align:center">
                                </i>

                                <p>
                                    {{ $menu[2] }}
                                </p>

                            </a>

                        </li>

                    @endforeach


                    @if(auth()->user()->isAdmin())

                        <li class="nav-header">
                            ADMIN
                        </li>


                        {{-- FASILITAS KAMAR --}}
                        <li class="nav-item">

                            <a
                                href="{{ route('facility-catalogs.index') }}"
                                class="nav-link
                                {{
                                    request()->routeIs('facility-catalogs.*')
                                    ? 'active'
                                    : ''
                                }}"
                            >

                                <i
                                    class="nav-icon fa-solid fa-tv"
                                    style="width:24px;text-align:center">
                                </i>

                                <p>
                                    Fasilitas Kamar
                                </p>

                            </a>

                        </li>


                        {{-- MAINTENANCE --}}
                        <li class="nav-item">

                            <a
                                href="{{ route('maintenance-schedules.index') }}"
                                class="nav-link
                                {{
                                    request()->routeIs('maintenance-schedules.*')
                                    ? 'active'
                                    : ''
                                }}"
                            >

                                <i
                                    class="nav-icon fa-solid fa-screwdriver-wrench"
                                    style="width:24px;text-align:center">
                                </i>

                                <p>
                                    Maintenance
                                </p>

                            </a>

                        </li>


                        {{-- AUDIT LOG --}}
                        <li class="nav-item">

                            <a
                                href="{{ route('audit.index') }}"
                                class="nav-link
                                {{
                                    request()->routeIs('audit.*')
                                    ? 'active'
                                    : ''
                                }}"
                            >

                                <i
                                    class="nav-icon fa-solid fa-clock-rotate-left"
                                    style="width:24px;text-align:center">
                                </i>

                                <p>
                                    Audit Log
                                </p>

                            </a>

                        </li>

                    @endif

                </ul>

            </nav>

        </div>

    </aside>


    {{-- CONTENT --}}
    <main class="app-main">

        <div class="app-content-header">

            <div class="container-fluid d-flex justify-content-between align-items-center">

                <div>

                    <h1 class="mb-1">
                        @yield('page-title')
                    </h1>

                    <p class="text-secondary mb-0">
                        @yield('page-description')
                    </p>

                </div>

                <div>
                    @yield('actions')
                </div>

            </div>

        </div>


        <div class="app-content">

            <div class="container-fluid pb-4">

                @if(session('success'))

                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>

                @endif


                @if($errors->any())

                    <div class="alert alert-danger">

                        <ul class="mb-0">

                            @foreach($errors->all() as $error)

                                <li>
                                    {{ $error }}
                                </li>

                            @endforeach

                        </ul>

                    </div>

                @endif

                @yield('content')

            </div>

        </div>

    </main>


    {{-- FOOTER --}}
    <footer class="app-footer">

        &copy; {{ now()->year }}
        Hospital Information System — Universitas Mulawarman

        <span class="float-end">
            Asia/Jakarta
        </span>

    </footer>

</div>

</body>
</html>