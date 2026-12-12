@extends('layouts.app')

@section('title', $canManageSchool ? 'Absensi Mata Pelajaran Hari Ini' : 'Jadwal Mengajar Hari Ini')

@push('styles')
<style>
    .att-page {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .att-header {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 0.75rem 1rem;
        padding-bottom: 0.85rem;
        border-bottom: 1px solid var(--border-subtle);
    }

    .att-heading {
        font-size: clamp(1.3rem, 2.2vw, 1.65rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--ink-900);
        margin: 0 0 0.3rem;
        line-height: 1.2;
    }

    .att-sub {
        font-size: 0.875rem;
        color: var(--ink-600);
        margin: 0;
    }

    .att-filter-form {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: 0.65rem;
    }

    .att-filter-group {
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
    }

    .att-filter-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--ink-700);
    }

    .att-filter-select {
        min-height: 44px;
        min-width: 210px;
        padding: 0.5rem 2.25rem 0.5rem 0.85rem;
        border: 1px solid var(--border-control);
        border-radius: var(--radius-sm);
        background-color: var(--surface-card);
        color: var(--ink-900);
        font-size: 0.875rem;
        font-weight: 500;
    }

    .att-filter-reset {
        min-height: 44px;
        padding: 0.5rem 0.9rem;
        border: 1px solid var(--border-control);
        border-radius: var(--radius-sm);
        background-color: var(--surface-card);
        color: var(--ink-900);
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .att-filter-reset:hover {
        background-color: var(--surface-page);
        border-color: var(--ink-900);
        color: var(--ink-900);
    }

    .att-alert-success {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.9rem 1.1rem;
        border-radius: var(--radius-md);
        background-color: var(--success-soft);
        border: 1px solid #BBF7D0;
        color: var(--success);
        font-size: 0.875rem;
        font-weight: 600;
    }

    .att-alert-body {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
    }

    .att-summary-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.75rem 1.25rem;
        padding: 0.85rem 1.15rem;
        border-radius: var(--radius-md);
        background-color: var(--surface-card);
        border: 1px solid var(--border-subtle);
        font-size: 0.875rem;
        color: var(--ink-600);
    }

    .att-summary-item {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
    }

    .att-summary-item strong {
        color: var(--ink-900);
        font-weight: 700;
    }

    .att-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
        gap: 1rem;
    }

    .att-card {
        background-color: var(--surface-card);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-md);
        padding: 1.25rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        gap: 1.1rem;
    }

    .att-card-top {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }

    .att-time-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.3rem 0.65rem;
        border-radius: var(--radius-sm);
        background-color: var(--primary-soft);
        color: var(--primary-hover);
        border: 1px solid #BFDBFE;
        font-size: 0.8125rem;
        font-weight: 700;
    }

    .att-status-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.28rem 0.6rem;
        border-radius: var(--radius-sm);
        font-size: 0.75rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .att-chip-done {
        background-color: var(--success-soft);
        color: var(--success);
        border: 1px solid #BBF7D0;
    }

    .att-chip-pending {
        background-color: var(--warning-soft);
        color: var(--warning);
        border: 1px solid #FDE68A;
    }

    .att-subject {
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--ink-900);
        margin: 0 0 0.65rem;
        line-height: 1.3;
    }

    .att-meta-list {
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
    }

    .att-meta-row {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.84rem;
        color: var(--ink-600);
    }

    .att-meta-row svg {
        color: var(--ink-700);
    }

    .att-btn-primary,
    .att-btn-secondary {
        width: 100%;
        min-height: 44px;
        padding: 0.55rem 1rem;
        border-radius: var(--radius-sm);
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .att-btn-primary {
        background-color: var(--primary);
        border: 1px solid var(--primary);
        color: #FFFFFF;
    }

    .att-btn-primary:hover {
        background-color: var(--primary-hover);
        border-color: var(--primary-hover);
        color: #FFFFFF;
    }

    .att-btn-secondary {
        background-color: var(--surface-card);
        border: 1px solid var(--border-control);
        color: var(--ink-900);
    }

    .att-btn-secondary:hover {
        background-color: var(--primary-soft);
        border-color: var(--primary);
        color: var(--primary-hover);
    }

    .att-empty {
        background-color: var(--surface-card);
        border: 1px dashed #CBD5E1;
        border-radius: var(--radius-md);
        padding: 2rem 1.5rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    .att-empty-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--ink-900);
        margin: 0 0 0.25rem;
    }

    .att-empty-desc {
        font-size: 0.84rem;
        color: var(--ink-600);
        margin: 0;
        max-width: 56ch;
    }

    @media (max-width: 640px) {
        .att-filter-form,
        .att-filter-group,
        .att-filter-select,
        .att-filter-reset {
            width: 100%;
            min-width: 0;
        }

        .att-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .att-btn-primary,
        .att-btn-secondary {
            transition: none !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $totalSchedules = $schedules->count();
    $filledCount = count($recordedScheduleIds);
    $pendingCount = max(0, $totalSchedules - $filledCount);
    $isSuperAdmin = Auth::user()->hasRole('Super Admin');
@endphp

<div class="att-page">
    <section class="att-header" aria-label="Header absensi mata pelajaran">
        <div>
            <h1 class="att-heading">{{ $canManageSchool ? 'Absensi Mata Pelajaran Hari Ini' : 'Jadwal Mengajar Hari Ini' }}</h1>
            <p class="att-sub">
                {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                /
                @if($isSuperAdmin)
                    Menampilkan seluruh jadwal mata pelajaran aktif hari ini
                @elseif($canManageSchool)
                    Menampilkan seluruh jadwal mata pelajaran sekolah Anda hari ini
                @else
                    Menampilkan jadwal mengajar Anda hari ini
                @endif
            </p>
        </div>

        @if($canManageSchool && $classrooms->isNotEmpty())
            <form action="{{ route('teacher.attendances.index') }}" method="GET" class="att-filter-form">
                <div class="att-filter-group">
                    <label for="classroom_id" class="att-filter-label">Filter Kelas</label>
                    <select id="classroom_id" name="classroom_id" class="att-filter-select" onchange="this.form.submit()">
                        <option value="">Semua Kelas</option>
                        @foreach($classrooms as $classroom)
                            <option value="{{ $classroom->id }}" {{ (string) $selectedClassroomId === (string) $classroom->id ? 'selected' : '' }}>
                                Kelas {{ $classroom->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @if($selectedClassroomId)
                    <a href="{{ route('teacher.attendances.index') }}" class="att-filter-reset">
                        <x-icon name="refresh" :size="16" />
                        <span>Reset</span>
                    </a>
                @endif
            </form>
        @endif
    </section>

    @if(session('success'))
        <div class="att-alert-success" role="status">
            <span class="att-alert-body">
                <x-icon name="check-circle" :size="18" />
                <span>{{ session('success') }}</span>
            </span>
        </div>
    @endif

    @if($totalSchedules > 0)
        <div class="att-summary-bar tabular-nums" aria-label="Ringkasan jadwal hari ini">
            <span class="att-summary-item">
                <x-icon name="calendar" :size="16" />
                <span>Total jadwal: <strong>{{ $totalSchedules }}</strong></span>
            </span>
            <span class="att-summary-item">
                <x-icon name="check-circle" :size="16" />
                <span>Sudah diisi: <strong>{{ $filledCount }}</strong></span>
            </span>
            <span class="att-summary-item">
                <x-icon name="clock" :size="16" />
                <span>Belum diisi: <strong>{{ $pendingCount }}</strong></span>
            </span>
        </div>

        <div class="att-grid">
            @foreach($schedules as $sched)
                @php
                    $isFilled = in_array($sched->id, $recordedScheduleIds, true);
                @endphp
                <article class="att-card">
                    <div>
                        <div class="att-card-top mb-3">
                            <span class="att-time-chip tabular-nums">
                                <x-icon name="clock" :size="14" />
                                <span>{{ substr($sched->start_time, 0, 5) }} - {{ substr($sched->end_time, 0, 5) }}</span>
                            </span>
                            @if($isFilled)
                                <span class="att-status-chip att-chip-done">
                                    <x-icon name="check-circle" :size="13" />
                                    <span>Sudah diisi</span>
                                </span>
                            @else
                                <span class="att-status-chip att-chip-pending">
                                    <x-icon name="clock" :size="13" />
                                    <span>Belum diisi</span>
                                </span>
                            @endif
                        </div>

                        <h2 class="att-subject">{{ $sched->subject->name ?? 'Mata Pelajaran' }}</h2>

                        <div class="att-meta-list">
                            <div class="att-meta-row">
                                <x-icon name="classroom" :size="15" />
                                <span>Kelas {{ $sched->classroom->name ?? '-' }}</span>
                            </div>
                            @if($canManageSchool)
                                <div class="att-meta-row">
                                    <x-icon name="user" :size="15" />
                                    <span>{{ $sched->teacher->name ?? 'Guru belum ditentukan' }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <a href="{{ route('teacher.attendances.show', $sched->id) }}" class="{{ $isFilled ? 'att-btn-secondary' : 'att-btn-primary' }}">
                        <x-icon name="clipboard-check" :size="17" />
                        <span>{{ $isFilled ? 'Perbarui Absensi' : 'Isi Absensi' }}</span>
                    </a>
                </article>
            @endforeach
        </div>
    @else
        <div class="att-empty">
            <div>
                <p class="att-empty-title">
                    @if($selectedClassroomId)
                        Tidak ada jadwal untuk kelas yang dipilih pada hari {{ $hariIni }}
                    @elseif($canManageSchool)
                        Belum ada jadwal mata pelajaran pada hari {{ $hariIni }}
                    @else
                        Anda tidak memiliki jadwal mengajar pada hari {{ $hariIni }}
                    @endif
                </p>
                <p class="att-empty-desc">
                    @if($selectedClassroomId)
                        Ubah filter kelas untuk melihat jadwal mata pelajaran kelas lain di sekolah Anda.
                    @else
                        Jadwal mata pelajaran yang terdaftar untuk hari {{ $hariIni }} akan muncul di halaman ini.
                    @endif
                </p>
            </div>

            @if($selectedClassroomId)
                <a href="{{ route('teacher.attendances.index') }}" class="att-filter-reset">
                    <x-icon name="refresh" :size="16" />
                    <span>Tampilkan Semua Kelas</span>
                </a>
            @endif
        </div>
    @endif
</div>
@endsection
