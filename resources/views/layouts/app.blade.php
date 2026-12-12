<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | Arjuna One Absensi</title>

    @php
        $siteFavicon = (Auth::check() && Auth::user()->school && Auth::user()->school->logo)
            ? asset('storage/' . Auth::user()->school->logo)
            : asset('images/logo-arjuna-one.png');
        $brandName = (Auth::check() && Auth::user()->school)
            ? Auth::user()->school->name
            : 'Arjuna One';
        $userRoleName = Auth::user()->roles->pluck('name')->first() ?? 'Pengguna';
        $isWaliKelasNav = isset($isWaliKelas)
            ? $isWaliKelas
            : \App\Models\Classroom::where('teacher_id', Auth::id())->exists();
        $canSeeAdminMaster = Auth::user()->hasAnyRole(['Super Admin', 'Admin Sekolah', 'Kepala Sekolah', 'Guru BK']);
        $canSeeSchoolOps = Auth::user()->hasAnyRole(['Super Admin', 'Admin Sekolah', 'Petugas Piket', 'Kepala Sekolah', 'Guru BK']);
        $canSeeReports = Auth::user()->hasAnyRole(['Super Admin', 'Admin Sekolah', 'Petugas Piket', 'Kepala Sekolah', 'Guru BK', 'Guru']);
        $canSeeDailyOps = Auth::user()->hasAnyRole(['Super Admin', 'Admin Sekolah', 'Petugas Piket', 'Kepala Sekolah', 'Guru BK', 'Guru']);
    @endphp

    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ $siteFavicon }}?v=3">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ $siteFavicon }}?v=3">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=3">
    <link rel="apple-touch-icon" href="{{ $siteFavicon }}?v=3">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary: #2563EB;
            --primary-hover: #1D4ED8;
            --primary-soft: #EFF6FF;
            --success: #15803D;
            --success-soft: #F0FDF4;
            --warning: #92400E;
            --warning-soft: #FFFBEB;
            --danger: #B91C1C;
            --danger-soft: #FEF2F2;
            --ink-900: #0F172A;
            --ink-700: #334155;
            --ink-600: #475569;
            --surface-page: #F5F7FA;
            --surface-card: #FFFFFF;
            --border-subtle: #E2E8F0;
            --border-control: #64748B;
            --sidebar-width: 256px;
            --sidebar-collapsed-width: 76px;
            --topbar-height: 64px;
            --radius-sm: 6px;
            --radius-md: 10px;
            --radius-lg: 14px;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--surface-page);
            color: var(--ink-900);
            margin: 0;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* Base interaction affordances (R-39) */
        a[href],
        button:not(:disabled),
        summary,
        select:not(:disabled),
        label[for],
        input[type="checkbox"]:not(:disabled),
        input[type="radio"]:not(:disabled),
        [role="button"]:not([aria-disabled="true"]) {
            cursor: pointer;
        }

        button:disabled,
        input:disabled,
        select:disabled,
        textarea:disabled,
        [aria-disabled="true"] {
            cursor: not-allowed;
        }

        a:focus-visible,
        button:focus-visible,
        input:focus-visible,
        select:focus-visible,
        textarea:focus-visible,
        [tabindex]:focus-visible {
            outline: 2px solid var(--primary);
            outline-offset: 2px;
        }

        .text-neutral {
            color: var(--ink-600) !important;
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        /* Skip Link (R-32) */
        .skip-link {
            position: fixed;
            top: -100px;
            left: 1rem;
            z-index: 2000;
            background-color: var(--ink-900);
            color: #FFFFFF;
            padding: 0.65rem 1rem;
            border-radius: var(--radius-sm);
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
        }

        .skip-link:focus {
            top: 0.75rem;
            color: #FFFFFF;
        }

        /* =========================================
           SIDEBAR NAVIGATION SHELL
        ========================================= */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            height: 100dvh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: var(--surface-card);
            border-right: 1px solid var(--border-subtle);
            z-index: 1045;
            display: flex;
            flex-direction: column;
            transition: width 0.2s ease, transform 0.2s ease;
        }

        .sidebar-brand {
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0 1rem;
            border-bottom: 1px solid var(--border-subtle);
            flex-shrink: 0;
        }

        .sidebar-brand-link {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            min-width: 0;
            text-decoration: none;
            color: var(--ink-900);
        }

        .sidebar-brand-logo {
            width: 36px;
            height: 36px;
            object-fit: contain;
            flex-shrink: 0;
            border-radius: var(--radius-sm);
        }

        .sidebar-brand-text {
            min-width: 0;
        }

        .sidebar-brand-name {
            font-size: 0.9375rem;
            font-weight: 700;
            color: var(--ink-900);
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-brand-sub {
            font-size: 0.75rem;
            color: var(--ink-600);
            font-weight: 500;
            line-height: 1.2;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-close-btn {
            display: none;
            width: 44px;
            height: 44px;
            align-items: center;
            justify-content: center;
            border: 1px solid var(--border-subtle);
            border-radius: var(--radius-sm);
            background-color: var(--surface-card);
            color: var(--ink-700);
            flex-shrink: 0;
        }

        .sidebar-close-btn:hover {
            background-color: var(--surface-page);
            color: var(--ink-900);
        }

        .sidebar-scroll {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 0.75rem 0.65rem 1rem;
        }

        .sidebar-scroll::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background-color: #CBD5E1;
            border-radius: 999px;
        }

        .nav-group {
            margin-bottom: 1rem;
        }

        .nav-group:last-child {
            margin-bottom: 0;
        }

        .nav-group-label {
            font-size: 0.7rem;
            font-weight: 700;
            color: var(--ink-600);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 0.35rem 0.75rem;
            margin: 0 0 0.25rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-nav {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .sidebar-link {
            position: relative;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-height: 44px;
            padding: 0.55rem 0.75rem;
            border-radius: var(--radius-sm);
            color: var(--ink-700);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .sidebar-link i {
            font-size: 1.05rem;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
            color: var(--ink-600);
            transition: color 0.15s ease;
        }

        .sidebar-link:hover {
            background-color: var(--surface-page);
            color: var(--ink-900);
        }

        .sidebar-link:hover i {
            color: var(--ink-900);
        }

        .sidebar-link:active {
            background-color: #E2E8F0;
        }

        .sidebar-link.active {
            background-color: var(--primary-soft);
            color: var(--primary-hover);
            font-weight: 700;
        }

        .sidebar-link.active i {
            color: var(--primary-hover);
        }

        .sidebar-link.active::before {
            content: "";
            position: absolute;
            left: 0;
            top: 8px;
            bottom: 8px;
            width: 3px;
            border-radius: 0 3px 3px 0;
            background-color: var(--primary);
        }

        .nav-text {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Sidebar Profile Footer */
        .sidebar-profile {
            padding: 0.85rem 1rem;
            border-top: 1px solid var(--border-subtle);
            background-color: var(--surface-card);
            flex-shrink: 0;
        }

        .sidebar-profile-inner {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-width: 0;
        }

        .profile-avatar {
            width: 38px;
            height: 38px;
            border-radius: var(--radius-sm);
            background-color: var(--primary-soft);
            color: var(--primary-hover);
            border: 1px solid #BFDBFE;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9375rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .profile-meta {
            min-width: 0;
            flex: 1;
        }

        .profile-name {
            font-size: 0.875rem;
            font-weight: 700;
            color: var(--ink-900);
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .profile-role {
            font-size: 0.75rem;
            color: var(--ink-600);
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Collapsed Desktop Rail */
        @media (min-width: 992px) {
            #sidebar.collapsed {
                width: var(--sidebar-collapsed-width);
            }

            #sidebar.collapsed .sidebar-brand {
                justify-content: center;
                padding: 0 0.5rem;
            }

            #sidebar.collapsed .sidebar-brand-text,
            #sidebar.collapsed .nav-group-label,
            #sidebar.collapsed .nav-text,
            #sidebar.collapsed .profile-meta {
                display: none;
            }

            #sidebar.collapsed .nav-group {
                padding-bottom: 0.5rem;
                margin-bottom: 0.5rem;
                border-bottom: 1px solid var(--border-subtle);
            }

            #sidebar.collapsed .nav-group:last-child {
                border-bottom: 0;
                margin-bottom: 0;
                padding-bottom: 0;
            }

            #sidebar.collapsed .sidebar-link {
                justify-content: center;
                padding: 0.55rem 0;
            }

            #sidebar.collapsed .sidebar-profile {
                padding: 0.75rem 0;
            }

            #sidebar.collapsed .sidebar-profile-inner {
                justify-content: center;
            }
        }

        /* =========================================
           MAIN CONTENT WRAPPER & TOPBAR
        ========================================= */
        #content-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.2s ease;
        }

        #content-wrapper.expanded {
            margin-left: var(--sidebar-collapsed-width);
        }

        #topbar {
            height: var(--topbar-height);
            background-color: var(--surface-card);
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-width: 0;
        }

        #sidebarToggle {
            min-width: 44px;
            height: 44px;
            padding: 0 0.65rem;
            border-radius: var(--radius-sm);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            background-color: transparent;
            border: 1px solid var(--border-subtle);
            color: var(--ink-700);
            font-size: 0.875rem;
            font-weight: 600;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        #sidebarToggle i {
            font-size: 1.2rem;
            line-height: 1;
        }

        #sidebarToggle:hover {
            background-color: var(--surface-page);
            border-color: var(--border-control);
            color: var(--ink-900);
        }

        #sidebarToggle:active {
            background-color: #E2E8F0;
        }

        .toggle-label-mobile {
            display: none;
        }

        .topbar-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--ink-900);
            margin: 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-shrink: 0;
        }

        .topbar-clock {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--ink-700);
            padding: 0.4rem 0.7rem;
            border-radius: var(--radius-sm);
            background-color: var(--surface-page);
            border: 1px solid var(--border-subtle);
        }

        .topbar-clock i {
            color: var(--primary);
        }

        .btn-logout {
            min-height: 40px;
            padding: 0.45rem 0.9rem;
            border-radius: var(--radius-sm);
            border: 1px solid #FCA5A5;
            background-color: var(--surface-card);
            color: var(--danger);
            font-size: 0.8125rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .btn-logout:hover {
            background-color: var(--danger-soft);
            border-color: var(--danger);
        }

        .btn-logout:active {
            background-color: #FEE2E2;
        }

        .main-content {
            padding: 1.75rem 1.75rem 2.5rem;
            flex: 1;
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background-color: rgba(15, 23, 42, 0.45);
            z-index: 1040;
        }

        .sidebar-overlay.show {
            display: block;
        }

        /* =========================================
           TABLET & MOBILE BREAKPOINTS (R-03)
        ========================================= */
        @media (max-width: 991.98px) {
            #sidebar {
                width: min(290px, 86vw);
                transform: translateX(-100%);
                box-shadow: none;
            }

            #sidebar.show {
                transform: translateX(0);
                box-shadow: 0 12px 32px rgba(15, 23, 42, 0.2);
            }

            .sidebar-close-btn {
                display: inline-flex;
            }

            #content-wrapper,
            #content-wrapper.expanded {
                margin-left: 0;
            }

            #topbar {
                padding: 0 1rem;
            }

            .toggle-label-mobile {
                display: inline;
            }

            .main-content {
                padding: 1.25rem 1rem 2rem;
            }

            .btn-logout {
                min-height: 44px;
            }
        }

        @media (max-width: 575.98px) {
            .topbar-clock,
            .topbar-title {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #sidebar,
            #content-wrapper,
            .sidebar-link,
            #sidebarToggle,
            .btn-logout {
                transition: none !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    <a href="#main-content" class="skip-link">Lewati ke konten utama</a>

    <div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>

    <nav id="sidebar" aria-label="Navigasi utama">
        <div class="sidebar-brand">
            @php
                $schoolLogo = Auth::user()->school && Auth::user()->school->logo
                    ? asset('storage/' . Auth::user()->school->logo)
                    : asset('images/logo-arjuna-one.png');
            @endphp
            <a href="{{ route('dashboard') }}" class="sidebar-brand-link" title="{{ $brandName }}">
                <img src="{{ $schoolLogo }}" alt="Logo {{ $brandName }}" width="36" height="36" class="sidebar-brand-logo">
                <div class="sidebar-brand-text">
                    <div class="sidebar-brand-name">{{ $brandName }}</div>
                    <div class="sidebar-brand-sub">Sistem Absensi</div>
                </div>
            </a>
            <button type="button" class="sidebar-close-btn" id="sidebarCloseBtn" aria-label="Tutup menu navigasi">
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>
        </div>

        <div class="sidebar-scroll">
            <div class="nav-group">
                <div class="nav-group-label">Utama</div>
                <ul class="sidebar-nav">
                    <li>
                        <a href="{{ route('dashboard') }}"
                           class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                           @if(request()->routeIs('dashboard')) aria-current="page" @endif
                           aria-label="Dashboard"
                           title="Dashboard">
                            <i class="bi bi-grid-1x2" aria-hidden="true"></i>
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </li>
                </ul>
            </div>

            @if($canSeeDailyOps)
                <div class="nav-group">
                    <div class="nav-group-label">Operasional Harian</div>
                    <ul class="sidebar-nav">
                        @if($canSeeSchoolOps)
                            <li>
                                <a href="{{ route('admin.attendances.gate') }}"
                                   class="sidebar-link {{ request()->routeIs('admin.attendances.*') ? 'active' : '' }}"
                                   @if(request()->routeIs('admin.attendances.*')) aria-current="page" @endif
                                   aria-label="Scan Gerbang"
                                   title="Scan Gerbang">
                                    <i class="bi bi-qr-code-scan" aria-hidden="true"></i>
                                    <span class="nav-text">Scan Gerbang</span>
                                </a>
                            </li>
                        @endif

                        @hasanyrole('Super Admin|Guru')
                            <li>
                                <a href="{{ route('teacher.attendances.index') }}"
                                   class="sidebar-link {{ request()->routeIs('teacher.attendances.*') ? 'active' : '' }}"
                                   @if(request()->routeIs('teacher.attendances.*')) aria-current="page" @endif
                                   aria-label="Jadwal Mengajar"
                                   title="Jadwal Mengajar">
                                    <i class="bi bi-clipboard-check" aria-hidden="true"></i>
                                    <span class="nav-text">Jadwal Mengajar</span>
                                </a>
                            </li>

                            @if(Auth::user()->hasRole('Super Admin') || $isWaliKelasNav)
                                <li>
                                    <a href="{{ route('teacher.permissions.index') }}"
                                       class="sidebar-link {{ request()->routeIs('teacher.permissions.*') ? 'active' : '' }}"
                                       @if(request()->routeIs('teacher.permissions.*')) aria-current="page" @endif
                                       aria-label="Validasi Izin Siswa"
                                       title="Validasi Izin Siswa">
                                        <i class="bi bi-envelope-paper" aria-hidden="true"></i>
                                        <span class="nav-text">Validasi Izin Siswa</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('teacher.exits.index') }}"
                                       class="sidebar-link {{ request()->routeIs('teacher.exits.*') ? 'active' : '' }}"
                                       @if(request()->routeIs('teacher.exits.*')) aria-current="page" @endif
                                       aria-label="Izin Keluar"
                                       title="Izin Keluar">
                                        <i class="bi bi-door-open" aria-hidden="true"></i>
                                        <span class="nav-text">Izin Keluar</span>
                                    </a>
                                </li>
                            @endif
                        @endhasanyrole

                        @hasanyrole('Super Admin|Guru BK|Kepala Sekolah')
                            <li>
                                <a href="{{ route('bk.dashboard') }}"
                                   class="sidebar-link {{ request()->routeIs('bk.*') ? 'active' : '' }}"
                                   @if(request()->routeIs('bk.*')) aria-current="page" @endif
                                   aria-label="Evaluasi dan Surat SP"
                                   title="Evaluasi & Surat SP">
                                    <i class="bi bi-shield-exclamation" aria-hidden="true"></i>
                                    <span class="nav-text">Evaluasi &amp; Surat SP</span>
                                </a>
                            </li>
                        @endhasanyrole
                    </ul>
                </div>
            @endif

            @if($canSeeReports)
                <div class="nav-group">
                    <div class="nav-group-label">Laporan</div>
                    <ul class="sidebar-nav">
                        <li>
                            <a href="{{ route('admin.analytics.index') }}"
                               class="sidebar-link {{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}"
                               @if(request()->routeIs('admin.analytics.*')) aria-current="page" @endif
                               aria-label="Analitik Data"
                               title="Analitik Data">
                                <i class="bi bi-bar-chart-line" aria-hidden="true"></i>
                                <span class="nav-text">Analitik Data</span>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.reports.index') }}"
                               class="sidebar-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"
                               @if(request()->routeIs('admin.reports.*')) aria-current="page" @endif
                               aria-label="Export Laporan"
                               title="Export Laporan">
                                <i class="bi bi-file-earmark-spreadsheet" aria-hidden="true"></i>
                                <span class="nav-text">Export Laporan</span>
                            </a>
                        </li>
                    </ul>
                </div>
            @endif

            @if($canSeeAdminMaster || $canSeeSchoolOps)
                <div class="nav-group">
                    <div class="nav-group-label">Data &amp; Pengaturan</div>
                    <ul class="sidebar-nav">
                        @if($canSeeAdminMaster)
                            <li>
                                <a href="{{ route('schools.index') }}"
                                   class="sidebar-link {{ request()->routeIs('schools.*') ? 'active' : '' }}"
                                   @if(request()->routeIs('schools.*')) aria-current="page" @endif
                                   aria-label="Profil Sekolah"
                                   title="Profil Sekolah">
                                    <i class="bi bi-buildings" aria-hidden="true"></i>
                                    <span class="nav-text">Profil Sekolah</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('users.index') }}"
                                   class="sidebar-link {{ request()->routeIs('users.*') ? 'active' : '' }}"
                                   @if(request()->routeIs('users.*')) aria-current="page" @endif
                                   aria-label="Data Pengguna"
                                   title="Data Pengguna">
                                    <i class="bi bi-people" aria-hidden="true"></i>
                                    <span class="nav-text">Data Pengguna</span>
                                </a>
                            </li>
                        @endif

                        @role('Super Admin')
                            <li>
                                <a href="{{ route('banners.index') }}"
                                   class="sidebar-link {{ request()->routeIs('banners.*') ? 'active' : '' }}"
                                   @if(request()->routeIs('banners.*')) aria-current="page" @endif
                                   aria-label="Manajemen Iklan"
                                   title="Manajemen Iklan">
                                    <i class="bi bi-image" aria-hidden="true"></i>
                                    <span class="nav-text">Manajemen Iklan</span>
                                </a>
                            </li>
                        @endrole

                        @if($canSeeSchoolOps)
                            <li>
                                <a href="{{ route('admin.students.index') }}"
                                   class="sidebar-link {{ request()->routeIs('admin.students.*') ? 'active' : '' }}"
                                   @if(request()->routeIs('admin.students.*')) aria-current="page" @endif
                                   aria-label="Data Siswa"
                                   title="Data Siswa">
                                    <i class="bi bi-person-vcard" aria-hidden="true"></i>
                                    <span class="nav-text">Data Siswa</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.schedules.index') }}"
                                   class="sidebar-link {{ request()->routeIs('admin.schedules.*') ? 'active' : '' }}"
                                   @if(request()->routeIs('admin.schedules.*')) aria-current="page" @endif
                                   aria-label="Jadwal Pelajaran"
                                   title="Jadwal Pelajaran">
                                    <i class="bi bi-calendar-week" aria-hidden="true"></i>
                                    <span class="nav-text">Jadwal Pelajaran</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.classrooms.index') }}"
                                   class="sidebar-link {{ request()->routeIs('admin.classrooms.*') ? 'active' : '' }}"
                                   @if(request()->routeIs('admin.classrooms.*')) aria-current="page" @endif
                                   aria-label="Master Kelas"
                                   title="Master Kelas">
                                    <i class="bi bi-door-closed" aria-hidden="true"></i>
                                    <span class="nav-text">Master Kelas</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.subjects.index') }}"
                                   class="sidebar-link {{ request()->routeIs('admin.subjects.*') ? 'active' : '' }}"
                                   @if(request()->routeIs('admin.subjects.*')) aria-current="page" @endif
                                   aria-label="Master Mapel"
                                   title="Master Mapel">
                                    <i class="bi bi-book" aria-hidden="true"></i>
                                    <span class="nav-text">Master Mapel</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.settings.index') }}"
                                   class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"
                                   @if(request()->routeIs('admin.settings.*')) aria-current="page" @endif
                                   aria-label="Pengaturan Sekolah"
                                   title="Pengaturan Sekolah">
                                    <i class="bi bi-sliders" aria-hidden="true"></i>
                                    <span class="nav-text">Pengaturan Sekolah</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            @endif
        </div>

        <div class="sidebar-profile" id="sidebarProfile">
            <div class="sidebar-profile-inner">
                <div class="profile-avatar" aria-hidden="true">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="profile-meta">
                    <div class="profile-name">{{ Auth::user()->name }}</div>
                    <div class="profile-role">{{ $userRoleName }}</div>
                </div>
            </div>
        </div>
    </nav>

    <div id="content-wrapper">
        <header id="topbar">
            <div class="topbar-left">
                <button
                    type="button"
                    id="sidebarToggle"
                    aria-controls="sidebar"
                    aria-expanded="true"
                    aria-label="Buka atau tutup menu navigasi"
                    title="Buka atau tutup menu navigasi"
                >
                    <i class="bi bi-list" aria-hidden="true"></i>
                    <span class="toggle-label-mobile">Menu</span>
                </button>
                <div class="topbar-title">@yield('title')</div>
            </div>

            <div class="topbar-right">
                <div class="topbar-clock tabular-nums" aria-label="Waktu Indonesia Tengah">
                    <i class="bi bi-clock" aria-hidden="true"></i>
                    <span id="topbarWitaClock">{{ \Carbon\Carbon::now()->format('H:i:s') }} WITA</span>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </header>

        <main id="main-content" class="main-content" tabindex="-1">
            @yield('content')
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        (function () {
            const sidebar = document.getElementById('sidebar');
            const wrapper = document.getElementById('content-wrapper');
            const overlay = document.getElementById('sidebarOverlay');
            const toggleBtn = document.getElementById('sidebarToggle');
            const closeBtn = document.getElementById('sidebarCloseBtn');
            const desktopQuery = window.matchMedia('(min-width: 992px)');

            function syncAriaState() {
                if (!toggleBtn || !sidebar) return;
                if (desktopQuery.matches) {
                    toggleBtn.setAttribute('aria-expanded', String(!sidebar.classList.contains('collapsed')));
                } else {
                    toggleBtn.setAttribute('aria-expanded', String(sidebar.classList.contains('show')));
                }
            }

            function closeMobileDrawer(returnFocus) {
                if (!sidebar || !overlay) return;
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
                document.body.style.overflow = '';
                syncAriaState();
                if (returnFocus && toggleBtn) {
                    toggleBtn.focus();
                }
            }

            function openMobileDrawer() {
                if (!sidebar || !overlay) return;
                sidebar.classList.add('show');
                overlay.classList.add('show');
                document.body.style.overflow = 'hidden';
                syncAriaState();
                if (closeBtn) {
                    closeBtn.focus();
                }
            }

            if (desktopQuery.matches && localStorage.getItem('sidebarState') === 'collapsed') {
                sidebar.classList.add('collapsed');
                wrapper.classList.add('expanded');
            }
            syncAriaState();

            if (toggleBtn) {
                toggleBtn.addEventListener('click', function () {
                    if (desktopQuery.matches) {
                        sidebar.classList.toggle('collapsed');
                        wrapper.classList.toggle('expanded');
                        localStorage.setItem(
                            'sidebarState',
                            sidebar.classList.contains('collapsed') ? 'collapsed' : 'expanded'
                        );
                        syncAriaState();
                    } else if (sidebar.classList.contains('show')) {
                        closeMobileDrawer(true);
                    } else {
                        openMobileDrawer();
                    }
                });
            }

            if (closeBtn) {
                closeBtn.addEventListener('click', function () {
                    closeMobileDrawer(true);
                });
            }

            if (overlay) {
                overlay.addEventListener('click', function () {
                    closeMobileDrawer(true);
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !desktopQuery.matches && sidebar && sidebar.classList.contains('show')) {
                    closeMobileDrawer(true);
                }
            });

            desktopQuery.addEventListener('change', function (e) {
                if (e.matches) {
                    closeMobileDrawer(false);
                }
                syncAriaState();
            });

            function updateWitaClock() {
                const el = document.getElementById('topbarWitaClock');
                if (!el) return;
                try {
                    const now = new Date();
                    const timeStr = now.toLocaleTimeString('id-ID', {
                        timeZone: 'Asia/Makassar',
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit',
                        hour12: false
                    });
                    el.textContent = timeStr.replace(/\./g, ':') + ' WITA';
                } catch (e) {}
            }

            updateWitaClock();
            setInterval(updateWitaClock, 1000);
        })();
    </script>

    @yield('scripts')
</body>
</html>
