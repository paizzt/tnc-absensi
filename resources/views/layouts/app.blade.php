<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | Arjuna One Absensi</title>

    @php
        $user = Auth::user();
        $siteFavicon = ($user && $user->school && $user->school->logo)
            ? asset('storage/' . $user->school->logo)
            : asset('images/logo-arjuna-one.png');
        $brandName = ($user && $user->school)
            ? $user->school->name
            : 'Arjuna One';
        $userRoleName = $user ? ($user->roles->pluck('name')->first() ?? 'Pengguna') : 'Pengguna';
        $isSuperAdminNav = $user ? $user->hasRole('Super Admin') : false;
        $isWaliKelasNav = isset($isWaliKelas)
            ? $isWaliKelas
            : ($user ? \App\Models\Classroom::where('teacher_id', $user->id)->exists() : false);
        $canSeeAdminMaster = $user ? $user->hasAnyRole(['Super Admin', 'Admin Sekolah', 'Kepala Sekolah', 'Guru BK']) : false;
        $canSeeSchoolOps = $user ? $user->hasAnyRole(['Super Admin', 'Admin Sekolah', 'Petugas Piket', 'Kepala Sekolah', 'Guru BK']) : false;
        $canSeeReports = $user ? $user->hasAnyRole(['Super Admin', 'Admin Sekolah', 'Petugas Piket', 'Kepala Sekolah', 'Guru BK', 'Guru']) : false;
        $canTeachNav = $user ? $user->hasAnyRole(['Super Admin', 'Guru']) : false;
        $canSeePermissionsNav = $isSuperAdminNav || ($canTeachNav && $isWaliKelasNav);
        $canSeeBkNav = $user ? $user->hasAnyRole(['Super Admin', 'Guru BK', 'Kepala Sekolah']) : false;

        $absensiItems = [];
        if ($canSeeSchoolOps) {
            $absensiItems[] = [
                'label' => 'Scan Gerbang',
                'route' => route('admin.attendances.gate'),
                'active' => request()->routeIs('admin.attendances.*'),
            ];
        }
        if ($canTeachNav) {
            $absensiItems[] = [
                'label' => 'Jadwal Mengajar',
                'route' => route('teacher.attendances.index'),
                'active' => request()->routeIs('teacher.attendances.*'),
            ];
        }

        $pengajuanItems = [];
        if ($canSeePermissionsNav) {
            $pengajuanItems[] = [
                'label' => 'Validasi Izin Siswa',
                'route' => route('teacher.permissions.index'),
                'active' => request()->routeIs('teacher.permissions.*'),
            ];
            $pengajuanItems[] = [
                'label' => 'Izin Keluar',
                'route' => route('teacher.exits.index'),
                'active' => request()->routeIs('teacher.exits.*'),
            ];
        }
        if ($canSeeBkNav) {
            $pengajuanItems[] = [
                'label' => 'Evaluasi & Surat SP',
                'route' => route('bk.dashboard'),
                'active' => request()->routeIs('bk.*'),
            ];
        }

        $laporanItems = [];
        if ($canSeeReports) {
            $laporanItems[] = [
                'label' => 'Analitik Data',
                'route' => route('admin.analytics.index'),
                'active' => request()->routeIs('admin.analytics.*'),
            ];
            $laporanItems[] = [
                'label' => 'Export Laporan',
                'route' => route('admin.reports.index'),
                'active' => request()->routeIs('admin.reports.*'),
            ];
        }

        $akademikItems = [];
        if ($canSeeSchoolOps) {
            $akademikItems[] = [
                'label' => 'Data Siswa',
                'route' => route('admin.students.index'),
                'active' => request()->routeIs('admin.students.*'),
            ];
            $akademikItems[] = [
                'label' => 'Jadwal Pelajaran',
                'route' => route('admin.schedules.index'),
                'active' => request()->routeIs('admin.schedules.*'),
            ];
            $akademikItems[] = [
                'label' => 'Master Kelas',
                'route' => route('admin.classrooms.index'),
                'active' => request()->routeIs('admin.classrooms.*'),
            ];
            $akademikItems[] = [
                'label' => 'Master Mapel',
                'route' => route('admin.subjects.index'),
                'active' => request()->routeIs('admin.subjects.*'),
            ];
        }

        $manajemenItems = [];
        if ($canSeeAdminMaster) {
            $manajemenItems[] = [
                'label' => 'Profil Sekolah',
                'route' => route('schools.index'),
                'active' => request()->routeIs('schools.*'),
            ];
            $manajemenItems[] = [
                'label' => 'Data Pengguna',
                'route' => route('users.index'),
                'active' => request()->routeIs('users.*'),
            ];
        }
        if ($isSuperAdminNav) {
            $manajemenItems[] = [
                'label' => 'Manajemen Iklan',
                'route' => route('banners.index'),
                'active' => request()->routeIs('banners.*'),
            ];
        }
        if ($canSeeSchoolOps) {
            $manajemenItems[] = [
                'label' => 'Pengaturan Sekolah',
                'route' => route('admin.settings.index'),
                'active' => request()->routeIs('admin.settings.*'),
            ];
        }

        $sidebarGroups = array_values(array_filter([
            [
                'id' => 'absensi',
                'label' => 'Absensi',
                'icon' => 'camera',
                'items' => $absensiItems,
                'active' => collect($absensiItems)->contains('active', true),
            ],
            [
                'id' => 'pengajuan',
                'label' => 'Pengajuan',
                'icon' => 'document',
                'items' => $pengajuanItems,
                'active' => collect($pengajuanItems)->contains('active', true),
            ],
            [
                'id' => 'laporan',
                'label' => 'Laporan',
                'icon' => 'chart',
                'items' => $laporanItems,
                'active' => collect($laporanItems)->contains('active', true),
            ],
            [
                'id' => 'akademik',
                'label' => 'Akademik',
                'icon' => 'institution',
                'items' => $akademikItems,
                'active' => collect($akademikItems)->contains('active', true),
            ],
            [
                'id' => 'manajemen',
                'label' => 'Manajemen',
                'icon' => 'database',
                'items' => $manajemenItems,
                'active' => collect($manajemenItems)->contains('active', true),
            ],
        ], fn ($group) => count($group['items']) > 0));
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
            --sidebar-width: 268px;
            --sidebar-collapsed-width: 80px;
            --topbar-height: 64px;
            --radius-sm: 8px;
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
            padding: 0 1.25rem;
            border-bottom: 1px solid var(--border-subtle);
            flex-shrink: 0;
        }

        .sidebar-brand-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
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
            padding: 1rem 0.9rem 1.25rem;
        }

        .sidebar-scroll::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background-color: #CBD5E1;
            border-radius: 999px;
        }

        .sidebar-nav {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .sidebar-item {
            display: flex;
            flex-direction: column;
        }

        .sidebar-link,
        .sidebar-group-btn {
            width: 100%;
            min-height: 50px;
            padding: 0.7rem 1rem;
            border: 0;
            border-radius: var(--radius-lg);
            background-color: transparent;
            color: var(--ink-700);
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            font-family: inherit;
            font-size: 0.9375rem;
            font-weight: 500;
            text-align: left;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .sidebar-item-lead {
            display: flex;
            align-items: center;
            gap: 0.95rem;
            min-width: 0;
        }

        .nav-svg-icon {
            width: 22px;
            height: 22px;
            flex-shrink: 0;
            color: var(--ink-600);
            transition: color 0.15s ease;
        }

        .nav-chevron {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
            color: #64748B;
            transition: transform 0.2s ease, color 0.15s ease;
        }

        .sidebar-group-btn[aria-expanded="true"] .nav-chevron {
            transform: rotate(180deg);
        }

        .sidebar-link:hover,
        .sidebar-group-btn:hover {
            background-color: #F1F5F9;
            color: var(--ink-900);
        }

        .sidebar-link:hover .nav-svg-icon,
        .sidebar-group-btn:hover .nav-svg-icon,
        .sidebar-group-btn:hover .nav-chevron {
            color: var(--ink-900);
        }

        .sidebar-link:active,
        .sidebar-group-btn:active {
            background-color: #E2E8F0;
        }

        /* Solid Royal Blue Active State (Matches Reference) */
        .sidebar-link.active,
        .sidebar-group-btn.active {
            background-color: var(--primary);
            color: #FFFFFF;
            font-weight: 700;
        }

        .sidebar-link.active:hover,
        .sidebar-group-btn.active:hover {
            background-color: var(--primary-hover);
            color: #FFFFFF;
        }

        .sidebar-link.active .nav-svg-icon,
        .sidebar-group-btn.active .nav-svg-icon,
        .sidebar-group-btn.active .nav-chevron {
            color: #FFFFFF;
        }

        .nav-text {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Collapsible Submenu */
        .sidebar-submenu {
            list-style: none;
            margin: 0.25rem 0 0.35rem 1.65rem;
            padding: 0.15rem 0 0.15rem 0.9rem;
            border-left: 1.5px solid #E2E8F0;
            display: none;
            flex-direction: column;
            gap: 2px;
        }

        .sidebar-submenu.open {
            display: flex;
        }

        .sidebar-sublink {
            display: flex;
            align-items: center;
            min-height: 44px;
            padding: 0.45rem 0.85rem;
            border-radius: var(--radius-md);
            color: var(--ink-600);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .sidebar-sublink:hover {
            background-color: #F1F5F9;
            color: var(--ink-900);
        }

        .sidebar-sublink:active {
            background-color: #E2E8F0;
        }

        .sidebar-sublink.active {
            background-color: var(--primary-soft);
            color: var(--primary-hover);
            font-weight: 700;
        }

        /* Sidebar Profile Footer */
        .sidebar-profile {
            padding: 0.85rem 1rem;
            border-top: 1px solid var(--border-subtle);
            background-color: #F8FAFC;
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
            border-radius: var(--radius-md);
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
            #sidebar.collapsed .nav-text,
            #sidebar.collapsed .nav-chevron,
            #sidebar.collapsed .sidebar-submenu,
            #sidebar.collapsed .profile-meta {
                display: none !important;
            }

            #sidebar.collapsed .sidebar-scroll {
                padding: 0.9rem 0.65rem 1rem;
            }

            #sidebar.collapsed .sidebar-link,
            #sidebar.collapsed .sidebar-group-btn {
                justify-content: center;
                padding: 0.7rem 0;
            }

            #sidebar.collapsed .sidebar-item-lead {
                justify-content: center;
                gap: 0;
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
                width: min(296px, 86vw);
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
            .sidebar-group-btn,
            .sidebar-sublink,
            .nav-chevron,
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
                $schoolLogo = $user && $user->school && $user->school->logo
                    ? asset('storage/' . $user->school->logo)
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
            <ul class="sidebar-nav">
                <!-- Dashboard -->
                <li class="sidebar-item">
                    <a href="{{ route('dashboard') }}"
                       class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                       @if(request()->routeIs('dashboard')) aria-current="page" @endif
                       aria-label="Dashboard"
                       title="Dashboard">
                        <span class="sidebar-item-lead">
                            <svg class="nav-svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3.5" y="3.5" width="7" height="7" rx="1.75"/>
                                <rect x="13.5" y="3.5" width="7" height="7" rx="1.75"/>
                                <rect x="3.5" y="13.5" width="7" height="7" rx="1.75"/>
                                <rect x="13.5" y="13.5" width="7" height="7" rx="1.75"/>
                            </svg>
                            <span class="nav-text">Dashboard</span>
                        </span>
                    </a>
                </li>

                @foreach($sidebarGroups as $group)
                    <li class="sidebar-item">
                        @if(count($group['items']) === 1)
                            @php $singleItem = $group['items'][0]; @endphp
                            <a href="{{ $singleItem['route'] }}"
                               class="sidebar-link {{ $singleItem['active'] ? 'active' : '' }}"
                               @if($singleItem['active']) aria-current="page" @endif
                               aria-label="{{ $singleItem['label'] }}"
                               title="{{ $singleItem['label'] }}">
                                <span class="sidebar-item-lead">
                                    @if($group['icon'] === 'camera')
                                        <svg class="nav-svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 8.5A2.5 2.5 0 0 1 6.5 6h1.3a1.5 1.5 0 0 0 1.25-.67l.65-.98A1.5 1.5 0 0 1 10.95 3.7h2.1a1.5 1.5 0 0 1 1.25.65l.65.98a1.5 1.5 0 0 0 1.25.67h1.3A2.5 2.5 0 0 1 20 8.5v8.5a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 17V8.5Z"/>
                                            <circle cx="12" cy="12.5" r="3.25"/>
                                        </svg>
                                    @elseif($group['icon'] === 'document')
                                        <svg class="nav-svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M14 3.5H7.5A2.5 2.5 0 0 0 5 6v12a2.5 2.5 0 0 0 2.5 2.5h9A2.5 2.5 0 0 0 19 18V8.5L14 3.5Z"/>
                                            <path d="M14 3.5V8.5h5"/>
                                            <path d="M9 12.5h6"/>
                                            <path d="M9 16h4"/>
                                        </svg>
                                    @elseif($group['icon'] === 'chart')
                                        <svg class="nav-svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="4" y="4" width="16" height="16" rx="2.5"/>
                                            <path d="M8.5 15.5v-3.5"/>
                                            <path d="M12 15.5v-7"/>
                                            <path d="M15.5 15.5v-5"/>
                                        </svg>
                                    @elseif($group['icon'] === 'institution')
                                        <svg class="nav-svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3.5 9.5 12 4l8.5 5.5H3.5Z"/>
                                            <path d="M6 10v7.5"/>
                                            <path d="M10 10v7.5"/>
                                            <path d="M14 10v7.5"/>
                                            <path d="M18 10v7.5"/>
                                            <path d="M3.5 19.5h17"/>
                                        </svg>
                                    @else
                                        <svg class="nav-svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <ellipse cx="12" cy="6" rx="7.5" ry="2.75"/>
                                            <path d="M4.5 6v6c0 1.52 3.36 2.75 7.5 2.75s7.5-1.23 7.5-2.75V6"/>
                                            <path d="M4.5 12v6c0 1.52 3.36 2.75 7.5 2.75s7.5-1.23 7.5-2.75v-6"/>
                                        </svg>
                                    @endif
                                    <span class="nav-text">{{ $singleItem['label'] }}</span>
                                </span>
                            </a>
                        @else
                            <button
                                type="button"
                                class="sidebar-group-btn {{ $group['active'] ? 'active' : '' }}"
                                data-submenu-toggle="submenu-{{ $group['id'] }}"
                                aria-controls="submenu-{{ $group['id'] }}"
                                aria-expanded="{{ $group['active'] ? 'true' : 'false' }}"
                                aria-label="Menu {{ $group['label'] }}"
                                title="{{ $group['label'] }}"
                            >
                                <span class="sidebar-item-lead">
                                    @if($group['icon'] === 'camera')
                                        <svg class="nav-svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M4 8.5A2.5 2.5 0 0 1 6.5 6h1.3a1.5 1.5 0 0 0 1.25-.67l.65-.98A1.5 1.5 0 0 1 10.95 3.7h2.1a1.5 1.5 0 0 1 1.25.65l.65.98a1.5 1.5 0 0 0 1.25.67h1.3A2.5 2.5 0 0 1 20 8.5v8.5a2.5 2.5 0 0 1-2.5 2.5h-11A2.5 2.5 0 0 1 4 17V8.5Z"/>
                                            <circle cx="12" cy="12.5" r="3.25"/>
                                        </svg>
                                    @elseif($group['icon'] === 'document')
                                        <svg class="nav-svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M14 3.5H7.5A2.5 2.5 0 0 0 5 6v12a2.5 2.5 0 0 0 2.5 2.5h9A2.5 2.5 0 0 0 19 18V8.5L14 3.5Z"/>
                                            <path d="M14 3.5V8.5h5"/>
                                            <path d="M9 12.5h6"/>
                                            <path d="M9 16h4"/>
                                        </svg>
                                    @elseif($group['icon'] === 'chart')
                                        <svg class="nav-svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="4" y="4" width="16" height="16" rx="2.5"/>
                                            <path d="M8.5 15.5v-3.5"/>
                                            <path d="M12 15.5v-7"/>
                                            <path d="M15.5 15.5v-5"/>
                                        </svg>
                                    @elseif($group['icon'] === 'institution')
                                        <svg class="nav-svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3.5 9.5 12 4l8.5 5.5H3.5Z"/>
                                            <path d="M6 10v7.5"/>
                                            <path d="M10 10v7.5"/>
                                            <path d="M14 10v7.5"/>
                                            <path d="M18 10v7.5"/>
                                            <path d="M3.5 19.5h17"/>
                                        </svg>
                                    @else
                                        <svg class="nav-svg-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <ellipse cx="12" cy="6" rx="7.5" ry="2.75"/>
                                            <path d="M4.5 6v6c0 1.52 3.36 2.75 7.5 2.75s7.5-1.23 7.5-2.75V6"/>
                                            <path d="M4.5 12v6c0 1.52 3.36 2.75 7.5 2.75s7.5-1.23 7.5-2.75v-6"/>
                                        </svg>
                                    @endif
                                    <span class="nav-text">{{ $group['label'] }}</span>
                                </span>
                                <svg class="nav-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m6 9 6 6 6-6"/>
                                </svg>
                            </button>

                            <ul class="sidebar-submenu {{ $group['active'] ? 'open' : '' }}" id="submenu-{{ $group['id'] }}">
                                @foreach($group['items'] as $item)
                                    <li>
                                        <a href="{{ $item['route'] }}"
                                           class="sidebar-sublink {{ $item['active'] ? 'active' : '' }}"
                                           @if($item['active']) aria-current="page" @endif>
                                            {{ $item['label'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="sidebar-profile" id="sidebarProfile">
            <div class="sidebar-profile-inner">
                <div class="profile-avatar" aria-hidden="true">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="profile-meta">
                    <div class="profile-name">{{ $user->name }}</div>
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

            // Accordion dropdown toggles
            document.querySelectorAll('[data-submenu-toggle]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const targetId = btn.getAttribute('data-submenu-toggle');
                    const submenu = document.getElementById(targetId);
                    if (!submenu) return;

                    // If desktop rail is collapsed, expand rail first and open clicked group
                    if (desktopQuery.matches && sidebar && sidebar.classList.contains('collapsed')) {
                        sidebar.classList.remove('collapsed');
                        if (wrapper) wrapper.classList.remove('expanded');
                        localStorage.setItem('sidebarState', 'expanded');
                        syncAriaState();
                        submenu.classList.add('open');
                        btn.setAttribute('aria-expanded', 'true');
                        return;
                    }

                    const isOpen = submenu.classList.toggle('open');
                    btn.setAttribute('aria-expanded', String(isOpen));
                });
            });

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
