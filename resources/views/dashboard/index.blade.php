@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
<style>
    .dash-page {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    /* Page Header */
    .dash-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem 1rem;
        padding-bottom: 0.85rem;
        border-bottom: 1px solid var(--border-subtle);
    }

    .dash-heading {
        font-size: clamp(1.3rem, 2vw, 1.6rem);
        font-weight: 800;
        letter-spacing: -0.025em;
        color: var(--ink-900);
        line-height: 1.2;
        margin: 0 0 0.2rem;
    }

    .dash-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.45rem 0.65rem;
        font-size: 0.875rem;
        color: var(--ink-600);
    }

    .dash-meta-sep {
        color: #94A3B8;
    }

    .dash-actions {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.65rem;
    }

    .btn-dash-primary {
        min-height: 44px;
        padding: 0.55rem 1.15rem;
        border-radius: var(--radius-sm);
        border: 1px solid var(--primary);
        background-color: var(--primary);
        color: #FFFFFF;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .btn-dash-primary:hover {
        background-color: var(--primary-hover);
        border-color: var(--primary-hover);
        color: #FFFFFF;
    }

    .btn-dash-primary:active {
        background-color: #1E40AF;
        color: #FFFFFF;
    }

    .btn-dash-secondary {
        min-height: 44px;
        padding: 0.55rem 0.95rem;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border-control);
        background-color: var(--surface-card);
        color: var(--ink-900);
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .btn-dash-secondary:hover:not(:disabled) {
        background-color: var(--surface-page);
        border-color: var(--ink-900);
        color: var(--ink-900);
    }

    .btn-dash-secondary:active:not(:disabled) {
        background-color: #E2E8F0;
    }

    .btn-dash-secondary:disabled {
        opacity: 0.65;
    }

    /* Shared Surface Panel */
    .dash-panel {
        background-color: var(--surface-card);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-md);
        padding: 1.15rem 1.25rem;
    }

    .panel-head {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        justify-content: space-between;
        gap: 0.4rem 1rem;
        margin-bottom: 0.85rem;
    }

    .panel-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--ink-900);
        margin: 0;
        line-height: 1.3;
    }

    .panel-sub {
        font-size: 0.8125rem;
        color: var(--ink-600);
        margin: 0.2rem 0 0;
    }

    .panel-link {
        font-size: 0.8125rem;
        font-weight: 600;
        color: var(--primary);
        text-decoration: none;
        min-height: 32px;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }

    .panel-link:hover {
        color: var(--primary-hover);
        text-decoration: underline;
    }

    /* Error Banner */
    .dash-error-box {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem 1.25rem;
        border-radius: var(--radius-md);
        background-color: var(--danger-soft);
        border: 1px solid #FECACA;
        color: var(--danger);
    }

    .dash-error-text {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        font-size: 0.875rem;
        font-weight: 500;
    }

    .dash-error-text i {
        font-size: 1.1rem;
        margin-top: 1px;
        flex-shrink: 0;
    }

    /* Band 1: Asymmetric Overview (3 breakpoints: desktop -> tablet -> mobile) */
    .overview-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.65fr) minmax(290px, 1fr);
        gap: 1rem;
        align-items: stretch;
    }

    /* Focal Attendance Progress Block */
    .attendance-focal {
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        justify-content: space-between;
        gap: 0.4rem 1rem;
        margin-bottom: 0.7rem;
    }

    .attendance-rate {
        font-size: clamp(1.85rem, 3vw, 2.4rem);
        font-weight: 800;
        letter-spacing: -0.03em;
        line-height: 1.05;
        color: var(--ink-900);
    }

    .attendance-ratio {
        font-size: 0.9375rem;
        color: var(--ink-600);
        font-weight: 500;
    }

    .attendance-ratio strong {
        color: var(--ink-900);
        font-weight: 700;
    }

    .progress-track {
        width: 100%;
        height: 12px;
        border-radius: 6px;
        background-color: #E2E8F0;
        overflow: hidden;
        display: flex;
        gap: 2px;
        margin-bottom: 0.9rem;
    }

    .progress-seg {
        height: 100%;
        min-width: 4px;
    }

    .seg-hadir { background-color: #15803D; }
    .seg-terlambat { background-color: #B45309; }
    .seg-izin { background-color: #2563EB; }
    .seg-tidak-hadir { background-color: #B91C1C; }

    .breakdown-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        border-top: 1px solid var(--border-subtle);
        padding-top: 0.8rem;
        gap: 0.75rem;
    }

    .breakdown-cell {
        min-width: 0;
    }

    .breakdown-label {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.8125rem;
        color: var(--ink-600);
        font-weight: 500;
        margin-bottom: 0.2rem;
    }

    .legend-swatch {
        width: 10px;
        height: 10px;
        border-radius: 2px;
        flex-shrink: 0;
    }

    .swatch-hadir { background-color: #15803D; }
    .swatch-terlambat { background-color: #B45309; }
    .swatch-izin { background-color: #2563EB; }
    .swatch-belum { background-color: #94A3B8; }

    .breakdown-value {
        font-size: 1.375rem;
        font-weight: 800;
        color: var(--ink-900);
        line-height: 1.2;
    }

    .breakdown-extra {
        margin-top: 0.75rem;
        padding-top: 0.65rem;
        border-top: 1px solid var(--border-subtle);
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
        font-size: 0.8125rem;
        color: var(--ink-600);
    }

    /* Companion Queue Panel */
    .queue-panel {
        display: flex;
        flex-direction: column;
    }

    .queue-list {
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
        flex: 1;
    }

    .queue-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        min-height: 52px;
        padding: 0.65rem 0.9rem;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border-subtle);
        background-color: var(--surface-page);
        text-decoration: none;
        color: inherit;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    a.queue-row:hover {
        background-color: var(--primary-soft);
        border-color: var(--primary);
    }

    a.queue-row:active {
        background-color: #DBEAFE;
    }

    .queue-info {
        min-width: 0;
    }

    .queue-title {
        font-size: 0.875rem;
        font-weight: 700;
        color: var(--ink-900);
        line-height: 1.3;
    }

    .queue-desc {
        font-size: 0.78rem;
        color: var(--ink-600);
        margin-top: 2px;
        line-height: 1.35;
    }

    .queue-metric {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-shrink: 0;
    }

    .queue-count {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--ink-900);
    }

    .queue-count-alert {
        color: var(--warning);
    }

    /* Band 2: Daily Activity + Action Shortcuts */
    .workspace-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.45fr) minmax(290px, 0.85fr);
        gap: 1rem;
        align-items: start;
    }

    .activity-stack {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        min-width: 0;
    }

    /* Responsive Clean Table */
    .table-scroll {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .dash-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.875rem;
    }

    .dash-table th {
        text-align: left;
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--ink-600);
        padding: 0.65rem 0.75rem;
        border-bottom: 1px solid var(--border-subtle);
        white-space: nowrap;
    }

    .dash-table td {
        padding: 0.65rem 0.75rem;
        border-bottom: 1px solid var(--border-subtle);
        color: var(--ink-900);
        vertical-align: middle;
    }

    .dash-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .student-name {
        font-weight: 600;
        color: var(--ink-900);
        line-height: 1.3;
    }

    .student-sub {
        font-size: 0.78rem;
        color: var(--ink-600);
    }

    /* Semantic Status Chip (Icon + Text, WCAG AA verified) */
    .status-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.25rem 0.6rem;
        border-radius: var(--radius-sm);
        font-size: 0.75rem;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }

    .chip-hadir {
        background-color: var(--success-soft);
        color: var(--success);
        border: 1px solid #BBF7D0;
    }

    .chip-terlambat {
        background-color: var(--warning-soft);
        color: var(--warning);
        border: 1px solid #FDE68A;
    }

    .chip-izin {
        background-color: var(--primary-soft);
        color: var(--primary-hover);
        border: 1px solid #BFDBFE;
    }

    .chip-alpha {
        background-color: var(--danger-soft);
        color: var(--danger);
        border: 1px solid #FECACA;
    }

    /* Schedule List */
    .schedule-list {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .schedule-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
        padding: 0.7rem 0.9rem;
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-sm);
        background-color: var(--surface-card);
    }

    .schedule-left {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        min-width: 0;
    }

    .schedule-time {
        font-size: 0.8125rem;
        font-weight: 700;
        color: var(--primary-hover);
        background-color: var(--primary-soft);
        padding: 0.35rem 0.6rem;
        border-radius: var(--radius-sm);
        white-space: nowrap;
    }

    .schedule-title {
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--ink-900);
        line-height: 1.3;
    }

    .schedule-meta {
        font-size: 0.78rem;
        color: var(--ink-600);
    }

    .schedule-right {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        flex-shrink: 0;
    }

    .btn-inline-action {
        min-height: 36px;
        padding: 0.35rem 0.75rem;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border-control);
        background-color: var(--surface-card);
        color: var(--ink-900);
        font-size: 0.8125rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .btn-inline-action:hover {
        background-color: var(--primary-soft);
        border-color: var(--primary);
        color: var(--primary-hover);
    }

    /* Empty State (Honest Cause + Next Action, R-27) */
    .empty-state {
        padding: 1.5rem 1rem;
        text-align: left;
        border-radius: var(--radius-sm);
        background-color: var(--surface-page);
        border: 1px dashed #CBD5E1;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    .empty-state-title {
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--ink-900);
        margin: 0 0 0.25rem;
    }

    .empty-state-desc {
        font-size: 0.8125rem;
        color: var(--ink-600);
        margin: 0;
        max-width: 52ch;
    }

    /* Compact Shortcut List (Replaces Copy-Paste Centered Card Grid) */
    .shortcut-list {
        display: flex;
        flex-direction: column;
        gap: 0.45rem;
    }

    .shortcut-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        min-height: 48px;
        padding: 0.5rem 0.75rem;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border-subtle);
        background-color: var(--surface-card);
        text-decoration: none;
        color: inherit;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .shortcut-item:hover {
        background-color: var(--surface-page);
        border-color: var(--border-control);
    }

    .shortcut-item:active {
        background-color: #E2E8F0;
    }

    .shortcut-icon {
        width: 38px;
        height: 38px;
        border-radius: var(--radius-sm);
        background-color: var(--surface-page);
        border: 1px solid var(--border-subtle);
        color: var(--ink-700);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        flex-shrink: 0;
    }

    .shortcut-item:hover .shortcut-icon {
        background-color: var(--primary-soft);
        border-color: #BFDBFE;
        color: var(--primary-hover);
    }

    .shortcut-body {
        min-width: 0;
        flex: 1;
    }

    .shortcut-title {
        font-size: 0.875rem;
        font-weight: 700;
        color: var(--ink-900);
        line-height: 1.25;
    }

    .shortcut-desc {
        font-size: 0.78rem;
        color: var(--ink-600);
        line-height: 1.3;
        margin-top: 2px;
    }

    .shortcut-chevron {
        color: var(--ink-600);
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    /* =========================================
       RESPONSIVE BREAKPOINTS (Tablet & Mobile)
    ========================================= */
    @media (max-width: 1120px) {
        .overview-grid {
            grid-template-columns: 1fr;
        }

        .queue-list {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        }

        .workspace-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 680px) {
        .dash-panel {
            padding: 1rem;
        }

        .dash-actions {
            width: 100%;
        }

        .btn-dash-primary,
        .btn-dash-secondary {
            flex: 1;
        }

        .breakdown-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .queue-list {
            grid-template-columns: 1fr;
        }

        .schedule-row {
            align-items: flex-start;
        }

        .schedule-right {
            width: 100%;
            justify-content: space-between;
        }

        .btn-inline-action {
            min-height: 44px;
            padding: 0.5rem 0.9rem;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .btn-dash-primary,
        .btn-dash-secondary,
        .queue-row,
        .shortcut-item,
        .btn-inline-action {
            transition: none !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $user = Auth::user();
    $roleLabel = $user->roles->pluck('name')->first() ?? 'Pengguna';
    $canScanGate = $user->hasAnyRole(['Super Admin', 'Admin Sekolah', 'Petugas Piket', 'Kepala Sekolah', 'Guru BK']);
    $canTeach = $user->hasAnyRole(['Super Admin', 'Guru']);
    $canClassAttend = $user->hasAnyRole(['Super Admin', 'Guru', 'Guru BK']);
    $canValidatePermissions = $isSuperAdmin || ($user->hasRole('Guru') && $isWaliKelas);
    $canManageExits = $isSuperAdmin || ($user->hasRole('Guru') && $isWaliKelas);
    $canOpenBk = $user->hasAnyRole(['Super Admin', 'Guru BK', 'Kepala Sekolah']);
    $canManageMaster = $user->hasAnyRole(['Super Admin', 'Admin Sekolah', 'Kepala Sekolah', 'Guru BK']);

    if ($user->hasAnyRole(['Super Admin', 'Admin Sekolah', 'Petugas Piket'])) {
        $primaryAction = [
            'route' => route('admin.attendances.gate'),
            'label' => 'Buka Scanner Gerbang',
            'icon' => 'camera',
        ];
    } elseif ($user->hasRole('Guru')) {
        $primaryAction = [
            'route' => route('teacher.attendances.index'),
            'label' => 'Isi Absensi Kelas',
            'icon' => 'clipboard-check',
        ];
    } elseif ($canOpenBk) {
        $primaryAction = [
            'route' => route('bk.dashboard'),
            'label' => 'Buka Evaluasi BK',
            'icon' => 'shield-alert',
        ];
    } else {
        $primaryAction = null;
    }

    $hadirPct = $totalStudents > 0 ? round(($gateSummary['hadir'] / $totalStudents) * 100, 2) : 0;
    $terlambatPct = $totalStudents > 0 ? round(($gateSummary['terlambat'] / $totalStudents) * 100, 2) : 0;
    $izinPct = $totalStudents > 0 ? round(($gateSummary['izin_sakit'] / $totalStudents) * 100, 2) : 0;
    $tidakHadirPct = $totalStudents > 0 ? round(($gateSummary['tidak_hadir'] / $totalStudents) * 100, 2) : 0;
@endphp

<div class="dash-page">
    <!-- Top Operational Header -->
    <section class="dash-header" aria-label="Ringkasan akun dan tanggal">
        <div>
            <h1 class="dash-heading">{{ $greeting }}, {{ $user->name }}</h1>
            <div class="dash-meta">
                <span>{{ $scopeLabel }}</span>
                <span class="dash-meta-sep" aria-hidden="true">/</span>
                <span>{{ $roleLabel }}</span>
                <span class="dash-meta-sep" aria-hidden="true">/</span>
                <span>{{ $now->translatedFormat('l, d F Y') }}</span>
            </div>
        </div>

        <div class="dash-actions">
            <button type="button" class="btn-dash-secondary" id="refreshDashboardBtn">
                <x-icon name="refresh" :size="17" id="refreshDashboardIcon" />
                <span class="spinner-border spinner-border-sm d-none" id="refreshDashboardSpinner" role="status" aria-hidden="true"></span>
                <span id="refreshDashboardText">Muat ulang</span>
            </button>
            @if($primaryAction)
                <a href="{{ $primaryAction['route'] }}" class="btn-dash-primary">
                    <x-icon :name="$primaryAction['icon']" :size="18" />
                    <span>{{ $primaryAction['label'] }}</span>
                </a>
            @endif
        </div>
    </section>

    @if($statsError)
        <div class="dash-error-box" role="alert">
            <div class="dash-error-text">
                <x-icon name="alert-circle" :size="18" />
                <span>{{ $statsError }}</span>
            </div>
            <a href="{{ route('dashboard') }}" class="btn-dash-secondary">Coba muat ulang</a>
        </div>
    @endif

    <!-- Band 1: Attendance Progress Focal Point + Actionable Queue -->
    <section class="overview-grid" aria-label="Ringkasan kehadiran hari ini">
        <div class="dash-panel">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title">Kehadiran Gerbang Hari Ini</h2>
                    <p class="panel-sub">Cakupan data: {{ $scopeLabel }}</p>
                </div>
                <a href="{{ route('admin.analytics.index') }}" class="panel-link">
                    <span>Lihat analitik</span>
                    <x-icon name="chevron-right" :size="15" />
                </a>
            </div>

            @if($totalStudents === 0)
                <div class="empty-state">
                    <div>
                        <p class="empty-state-title">Belum ada data siswa aktif</p>
                        <p class="empty-state-desc">
                            Tambahkan data siswa aktif agar rekap kehadiran gerbang harian dapat dihitung.
                        </p>
                    </div>
                    @if($canScanGate)
                        <a href="{{ route('admin.students.index') }}" class="btn-dash-secondary">Kelola Data Siswa</a>
                    @endif
                </div>
            @else
                <div class="attendance-focal">
                    <div class="attendance-rate tabular-nums">
                        {{ number_format($gateSummary['attendance_rate'] ?? 0, 1, ',', '.') }}%
                    </div>
                    <div class="attendance-ratio tabular-nums">
                        <strong>{{ number_format($gateSummary['present_total'], 0, ',', '.') }}</strong>
                        dari
                        <strong>{{ number_format($totalStudents, 0, ',', '.') }}</strong>
                        siswa aktif tercatat masuk
                    </div>
                </div>

                <div class="progress-track" role="img" aria-label="Proporsi kehadiran hari ini: {{ $gateSummary['hadir'] }} hadir tepat waktu, {{ $gateSummary['terlambat'] }} terlambat, {{ $gateSummary['izin_sakit'] }} izin atau sakit, {{ $gateSummary['unrecorded'] }} belum tercatat">
                    @if($hadirPct > 0)
                        <div class="progress-seg seg-hadir" style="width: {{ $hadirPct }}%;"></div>
                    @endif
                    @if($terlambatPct > 0)
                        <div class="progress-seg seg-terlambat" style="width: {{ $terlambatPct }}%;"></div>
                    @endif
                    @if($izinPct > 0)
                        <div class="progress-seg seg-izin" style="width: {{ $izinPct }}%;"></div>
                    @endif
                    @if($tidakHadirPct > 0)
                        <div class="progress-seg seg-tidak-hadir" style="width: {{ $tidakHadirPct }}%;"></div>
                    @endif
                </div>

                <div class="breakdown-grid">
                    <div class="breakdown-cell">
                        <div class="breakdown-label">
                            <span class="legend-swatch swatch-hadir" aria-hidden="true"></span>
                            <span>Hadir</span>
                        </div>
                        <div class="breakdown-value tabular-nums">{{ number_format($gateSummary['hadir'], 0, ',', '.') }}</div>
                    </div>
                    <div class="breakdown-cell">
                        <div class="breakdown-label">
                            <span class="legend-swatch swatch-terlambat" aria-hidden="true"></span>
                            <span>Terlambat</span>
                        </div>
                        <div class="breakdown-value tabular-nums">{{ number_format($gateSummary['terlambat'], 0, ',', '.') }}</div>
                    </div>
                    <div class="breakdown-cell">
                        <div class="breakdown-label">
                            <span class="legend-swatch swatch-izin" aria-hidden="true"></span>
                            <span>Izin &amp; Sakit</span>
                        </div>
                        <div class="breakdown-value tabular-nums">{{ number_format($gateSummary['izin_sakit'], 0, ',', '.') }}</div>
                    </div>
                    <div class="breakdown-cell">
                        <div class="breakdown-label">
                            <span class="legend-swatch swatch-belum" aria-hidden="true"></span>
                            <span>Belum Tercatat</span>
                        </div>
                        <div class="breakdown-value tabular-nums">{{ number_format($gateSummary['unrecorded'], 0, ',', '.') }}</div>
                    </div>
                </div>

                @if($gateSummary['recorded'] === 0)
                    <div class="breakdown-extra">
                        <span>Belum ada pemindaian kartu gerbang untuk tanggal {{ $now->translatedFormat('d F Y') }}.</span>
                        @if($canScanGate)
                            <a href="{{ route('admin.attendances.gate') }}" class="panel-link">Mulai pemindaian</a>
                        @endif
                    </div>
                @elseif($gateSummary['tidak_hadir'] > 0)
                    <div class="breakdown-extra">
                        <span>Tercatat <strong>{{ number_format($gateSummary['tidak_hadir'], 0, ',', '.') }}</strong> siswa berstatus alpha atau bolos hari ini.</span>
                        @if($canOpenBk)
                            <a href="{{ route('bk.dashboard') }}" class="panel-link">Tinjau di BK</a>
                        @endif
                    </div>
                @endif
            @endif
        </div>

        <div class="dash-panel queue-panel">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title">Perlu Perhatian</h2>
                    <p class="panel-sub">Antrean aktif hari ini</p>
                </div>
            </div>

            <div class="queue-list">
                @if($canValidatePermissions)
                    <a href="{{ route('teacher.permissions.index') }}" class="queue-row">
                        <div class="queue-info">
                            <div class="queue-title">Validasi Izin Siswa</div>
                            <div class="queue-desc">
                                {{ $pendingPermissionsCount > 0 ? 'Menunggu persetujuan wali kelas' : 'Tidak ada pengajuan tertunda' }}
                            </div>
                        </div>
                        <div class="queue-metric">
                            <span class="queue-count tabular-nums {{ $pendingPermissionsCount > 0 ? 'queue-count-alert' : '' }}">
                                {{ number_format($pendingPermissionsCount, 0, ',', '.') }}
                            </span>
                            <x-icon name="chevron-right" :size="16" class="shortcut-chevron" />
                        </div>
                    </a>
                @else
                    <div class="queue-row">
                        <div class="queue-info">
                            <div class="queue-title">Pengajuan Izin Menunggu</div>
                            <div class="queue-desc">
                                {{ $pendingPermissionsCount > 0 ? 'Diproses oleh wali kelas terkait' : 'Tidak ada pengajuan tertunda' }}
                            </div>
                        </div>
                        <div class="queue-metric">
                            <span class="queue-count tabular-nums">{{ number_format($pendingPermissionsCount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endif

                @if($canManageExits)
                    <a href="{{ route('teacher.exits.index') }}" class="queue-row">
                        <div class="queue-info">
                            <div class="queue-title">Izin Keluar Sementara</div>
                            <div class="queue-desc">
                                {{ $activeExitsCount > 0 ? 'Siswa tercatat belum kembali ke sekolah' : 'Tidak ada siswa di luar jam belajar' }}
                            </div>
                        </div>
                        <div class="queue-metric">
                            <span class="queue-count tabular-nums {{ $activeExitsCount > 0 ? 'queue-count-alert' : '' }}">
                                {{ number_format($activeExitsCount, 0, ',', '.') }}
                            </span>
                            <x-icon name="chevron-right" :size="16" class="shortcut-chevron" />
                        </div>
                    </a>
                @else
                    <div class="queue-row">
                        <div class="queue-info">
                            <div class="queue-title">Izin Keluar Aktif</div>
                            <div class="queue-desc">
                                {{ $activeExitsCount > 0 ? 'Siswa tercatat sedang di luar sekolah' : 'Tidak ada siswa di luar jam belajar' }}
                            </div>
                        </div>
                        <div class="queue-metric">
                            <span class="queue-count tabular-nums">{{ number_format($activeExitsCount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endif

                @if($isSuperAdmin)
                    <a href="{{ route('schools.index') }}" class="queue-row">
                        <div class="queue-info">
                            <div class="queue-title">Sekolah Terdaftar</div>
                            <div class="queue-desc">Kelola profil dan data seluruh sekolah</div>
                        </div>
                        <div class="queue-metric">
                            <span class="queue-count tabular-nums">{{ number_format($schoolCount, 0, ',', '.') }}</span>
                            <x-icon name="chevron-right" :size="16" class="shortcut-chevron" />
                        </div>
                    </a>
                @else
                    <a href="{{ route('admin.reports.index') }}" class="queue-row">
                        <div class="queue-info">
                            <div class="queue-title">Export Laporan</div>
                            <div class="queue-desc">Unduh rekap absensi PDF atau Excel</div>
                        </div>
                        <div class="queue-metric">
                            <x-icon name="chevron-right" :size="16" class="shortcut-chevron" />
                        </div>
                    </a>
                @endif
            </div>
        </div>
    </section>

    <!-- Band 2: Today's Activity & Classes + Compact Role Shortcuts -->
    <section class="workspace-grid" aria-label="Aktivitas harian dan pintasan menu">
        <div class="activity-stack">
            @if($canClassAttend)
                <div class="dash-panel">
                    <div class="panel-head">
                        <div>
                            <h2 class="panel-title">
                                {{ $canManageSchoolSchedules ? 'Jadwal Mata Pelajaran Hari Ini' : 'Jadwal Mengajar Hari Ini' }} ({{ $todayDayName }})
                            </h2>
                            <p class="panel-sub">
                                {{ $canManageSchoolSchedules ? 'Seluruh sesi mata pelajaran di sekolah Anda untuk hari ini' : 'Daftar sesi kelas yang dijadwalkan untuk hari ini' }}
                            </p>
                        </div>
                        <a href="{{ route('teacher.attendances.index') }}" class="panel-link">
                            <span>Semua jadwal</span>
                            <x-icon name="chevron-right" :size="15" />
                        </a>
                    </div>

                    @if($todaySchedules->isEmpty())
                        <div class="empty-state">
                            <div>
                                <p class="empty-state-title">
                                    {{ $canManageSchoolSchedules ? 'Tidak ada jadwal pelajaran pada hari ' . $todayDayName : 'Tidak ada jadwal mengajar pada hari ' . $todayDayName }}
                                </p>
                                <p class="empty-state-desc">
                                    Jadwal yang terdaftar pada hari aktif akan otomatis tampil di sini untuk pengisian absensi mata pelajaran.
                                </p>
                            </div>
                            <a href="{{ route('teacher.attendances.index') }}" class="btn-inline-action">
                                {{ $canManageSchoolSchedules ? 'Buka Absensi Mapel' : 'Cek Jadwal Mengajar' }}
                            </a>
                        </div>
                    @else
                        <div class="schedule-list">
                            @foreach($todaySchedules as $schedule)
                                @php
                                    $isFilled = in_array($schedule->id, $recordedScheduleIds, true);
                                @endphp
                                <div class="schedule-row">
                                    <div class="schedule-left">
                                        <span class="schedule-time tabular-nums">
                                            {{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}
                                        </span>
                                        <div>
                                            <div class="schedule-title">{{ $schedule->subject->name ?? 'Mata Pelajaran' }}</div>
                                            <div class="schedule-meta">
                                                Kelas {{ $schedule->classroom->name ?? '-' }}
                                                @if($canManageSchoolSchedules && $schedule->teacher)
                                                    / {{ $schedule->teacher->name }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="schedule-right">
                                        @if($isFilled)
                                            <span class="status-chip chip-hadir">
                                                <x-icon name="check-circle" :size="14" />
                                                <span>Sudah diisi</span>
                                            </span>
                                        @else
                                            <span class="status-chip chip-terlambat">
                                                <x-icon name="clock" :size="14" />
                                                <span>Belum diisi</span>
                                            </span>
                                        @endif
                                        <a href="{{ route('teacher.attendances.show', $schedule) }}" class="btn-inline-action">
                                            {{ $isFilled ? 'Lihat' : 'Isi Absensi' }}
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            @if($canScanGate)
                <div class="dash-panel">
                    <div class="panel-head">
                        <div>
                            <h2 class="panel-title">Pemindaian Gerbang Terbaru</h2>
                            <p class="panel-sub">Aktivitas masuk dan pulang siswa hari ini</p>
                        </div>
                        <a href="{{ route('admin.attendances.gate') }}" class="panel-link">
                            <span>Buka scanner</span>
                            <x-icon name="chevron-right" :size="15" />
                        </a>
                    </div>

                    @if($recentScans->isEmpty())
                        <div class="empty-state">
                            <div>
                                <p class="empty-state-title">Belum ada pemindaian hari ini</p>
                                <p class="empty-state-desc">
                                    Data siswa yang memindai QR Code di gerbang akan langsung tercatat di daftar ini.
                                </p>
                            </div>
                            <a href="{{ route('admin.attendances.gate') }}" class="btn-inline-action">Buka Scanner Gerbang</a>
                        </div>
                    @else
                        <div class="table-scroll">
                            <table class="dash-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Siswa</th>
                                        <th scope="col">Masuk</th>
                                        <th scope="col">Pulang</th>
                                        <th scope="col">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentScans as $scan)
                                        @php
                                            $status = $scan->status;
                                            if ($status === 'Hadir') {
                                                $chipClass = 'chip-hadir';
                                                $chipIcon = 'check-circle';
                                            } elseif ($status === 'Terlambat') {
                                                $chipClass = 'chip-terlambat';
                                                $chipIcon = 'clock';
                                            } elseif ($status === \App\Models\GateAttendance::STATUS_NO_CHECKOUT) {
                                                $chipClass = 'chip-terlambat';
                                                $chipIcon = 'alert-circle';
                                            } elseif (in_array($status, ['Izin', 'Sakit'], true)) {
                                                $chipClass = 'chip-izin';
                                                $chipIcon = 'info-circle';
                                            } else {
                                                $chipClass = 'chip-alpha';
                                                $chipIcon = 'x-circle';
                                            }
                                        @endphp
                                        <tr>
                                            <td>
                                                <div class="student-name">{{ $scan->student->name ?? 'Siswa terhapus' }}</div>
                                                <div class="student-sub">
                                                    {{ $scan->student && $scan->student->classroom ? $scan->student->classroom->name : 'Tanpa kelas' }}
                                                </div>
                                            </td>
                                            <td class="tabular-nums">{{ $scan->scan_in ? substr($scan->scan_in, 0, 5) : '-' }}</td>
                                            <td class="tabular-nums">{{ $scan->scan_out ? substr($scan->scan_out, 0, 5) : '-' }}</td>
                                            <td>
                                                <span class="status-chip {{ $chipClass }}">
                                                    <x-icon :name="$chipIcon" :size="14" />
                                                    <span>{{ $status }}</span>
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <aside class="dash-panel" aria-label="Pintasan menu cepat">
            <div class="panel-head">
                <div>
                    <h2 class="panel-title">Akses Cepat</h2>
                    <p class="panel-sub">Menu yang tersedia untuk peran {{ $roleLabel }}</p>
                </div>
            </div>

            <div class="shortcut-list">
                @if($canClassAttend)
                    <a href="{{ route('teacher.attendances.index') }}" class="shortcut-item">
                        <span class="shortcut-icon"><x-icon name="clipboard-check" :size="20" /></span>
                        <span class="shortcut-body">
                            <span class="shortcut-title d-block">{{ $canManageSchoolSchedules ? 'Absensi Mata Pelajaran' : 'Jadwal Mengajar' }}</span>
                            <span class="shortcut-desc d-block">{{ $canManageSchoolSchedules ? 'Input kehadiran siswa per mapel di sekolah Anda' : 'Isi kehadiran siswa untuk jadwal hari ini' }}</span>
                        </span>
                        <x-icon name="chevron-right" :size="16" class="shortcut-chevron" />
                    </a>
                @endif

                @if($canScanGate)
                    <a href="{{ route('admin.students.index') }}" class="shortcut-item">
                        <span class="shortcut-icon"><x-icon name="id-card" :size="20" /></span>
                        <span class="shortcut-body">
                            <span class="shortcut-title d-block">Data Siswa &amp; Barcode</span>
                            <span class="shortcut-desc d-block">Kelola siswa, impor data, dan kartu QR</span>
                        </span>
                        <x-icon name="chevron-right" :size="16" class="shortcut-chevron" />
                    </a>
                    <a href="{{ route('admin.schedules.index') }}" class="shortcut-item">
                        <span class="shortcut-icon"><x-icon name="calendar" :size="20" /></span>
                        <span class="shortcut-body">
                            <span class="shortcut-title d-block">Jadwal Pelajaran</span>
                            <span class="shortcut-desc d-block">Atur roster kelas dan guru pengampu</span>
                        </span>
                        <x-icon name="chevron-right" :size="16" class="shortcut-chevron" />
                    </a>
                @endif

                @if($canManageMaster)
                    <a href="{{ route('schools.index') }}" class="shortcut-item">
                        <span class="shortcut-icon"><x-icon name="building" :size="20" /></span>
                        <span class="shortcut-body">
                            <span class="shortcut-title d-block">Profil Sekolah</span>
                            <span class="shortcut-desc d-block">Identitas, logo, dan informasi sekolah</span>
                        </span>
                        <x-icon name="chevron-right" :size="16" class="shortcut-chevron" />
                    </a>
                    <a href="{{ route('users.index') }}" class="shortcut-item">
                        <span class="shortcut-icon"><x-icon name="users" :size="20" /></span>
                        <span class="shortcut-body">
                            <span class="shortcut-title d-block">Data Pengguna</span>
                            <span class="shortcut-desc d-block">Kelola akun guru, piket, BK, dan admin</span>
                        </span>
                        <x-icon name="chevron-right" :size="16" class="shortcut-chevron" />
                    </a>
                @endif

                @if($isSuperAdmin)
                    <a href="{{ route('banners.index') }}" class="shortcut-item">
                        <span class="shortcut-icon"><x-icon name="image" :size="20" /></span>
                        <span class="shortcut-body">
                            <span class="shortcut-title d-block">Manajemen Iklan</span>
                            <span class="shortcut-desc d-block">Atur banner informasi halaman login</span>
                        </span>
                        <x-icon name="chevron-right" :size="16" class="shortcut-chevron" />
                    </a>
                @endif

                @if($canOpenBk)
                    <a href="{{ route('bk.dashboard') }}" class="shortcut-item">
                        <span class="shortcut-icon"><x-icon name="shield-alert" :size="20" /></span>
                        <span class="shortcut-body">
                            <span class="shortcut-title d-block">Evaluasi &amp; Surat SP</span>
                            <span class="shortcut-desc d-block">Pantau pelanggaran kehadiran dan tindak lanjut</span>
                        </span>
                        <x-icon name="chevron-right" :size="16" class="shortcut-chevron" />
                    </a>
                @endif

                <a href="{{ route('admin.reports.index') }}" class="shortcut-item">
                    <span class="shortcut-icon"><x-icon name="spreadsheet" :size="20" /></span>
                    <span class="shortcut-body">
                        <span class="shortcut-title d-block">Export Laporan</span>
                        <span class="shortcut-desc d-block">Cetak PDF, unduh Excel, atau kirim email</span>
                    </span>
                    <x-icon name="chevron-right" :size="16" class="shortcut-chevron" />
                </a>

                @if($canScanGate)
                    <a href="{{ route('admin.settings.index') }}" class="shortcut-item">
                        <span class="shortcut-icon"><x-icon name="sliders" :size="20" /></span>
                        <span class="shortcut-body">
                            <span class="shortcut-title d-block">Pengaturan Sekolah</span>
                            <span class="shortcut-desc d-block">Jam masuk, hari aktif, dan notifikasi</span>
                        </span>
                        <x-icon name="chevron-right" :size="16" class="shortcut-chevron" />
                    </a>
                @endif
            </div>
        </aside>
    </section>
</div>
@endsection

@section('scripts')
<script>
    (function () {
        const refreshBtn = document.getElementById('refreshDashboardBtn');
        const refreshIcon = document.getElementById('refreshDashboardIcon');
        const refreshSpinner = document.getElementById('refreshDashboardSpinner');
        const refreshText = document.getElementById('refreshDashboardText');

        if (refreshBtn) {
            refreshBtn.addEventListener('click', function () {
                refreshBtn.disabled = true;
                if (refreshIcon) refreshIcon.classList.add('d-none');
                if (refreshSpinner) refreshSpinner.classList.remove('d-none');
                if (refreshText) refreshText.textContent = 'Memuat...';
                window.location.reload();
            });
        }
    })();
</script>
@endsection
