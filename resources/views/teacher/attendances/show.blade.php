@extends('layouts.app')

@section('title', 'Input Absensi Mata Pelajaran')

@push('styles')
<style>
    .presensi-page {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .presensi-header {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        justify-content: space-between;
        gap: 0.75rem 1rem;
        padding-bottom: 0.85rem;
        border-bottom: 1px solid var(--border-subtle);
    }

    .presensi-heading {
        font-size: clamp(1.25rem, 2.1vw, 1.6rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        color: var(--ink-900);
        margin: 0 0 0.45rem;
        line-height: 1.2;
    }

    .presensi-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.45rem 0.9rem;
        font-size: 0.875rem;
        color: var(--ink-600);
    }

    .presensi-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .presensi-meta-item svg {
        color: var(--ink-700);
    }

    .btn-back {
        min-height: 44px;
        padding: 0.5rem 1rem;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border-control);
        background-color: var(--surface-card);
        color: var(--ink-900);
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .btn-back:hover {
        background-color: var(--surface-page);
        border-color: var(--ink-900);
        color: var(--ink-900);
    }

    .presensi-error {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        padding: 0.95rem 1.15rem;
        border-radius: var(--radius-md);
        background-color: var(--danger-soft);
        border: 1px solid #FECACA;
        color: var(--danger);
        font-size: 0.875rem;
        font-weight: 500;
    }

    .presensi-card {
        background-color: var(--surface-card);
        border: 1px solid var(--border-subtle);
        border-radius: var(--radius-md);
        overflow: hidden;
    }

    .presensi-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid var(--border-subtle);
        background-color: #F8FAFC;
    }

    .presensi-count {
        font-size: 0.875rem;
        color: var(--ink-600);
        font-weight: 500;
    }

    .presensi-count strong {
        color: var(--ink-900);
        font-weight: 700;
    }

    .btn-mark-all {
        min-height: 40px;
        padding: 0.4rem 0.85rem;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border-control);
        background-color: var(--surface-card);
        color: var(--ink-900);
        font-size: 0.8125rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    .btn-mark-all:hover {
        background-color: var(--success-soft);
        border-color: var(--success);
        color: var(--success);
    }

    .presensi-table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .presensi-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.875rem;
    }

    .presensi-table th {
        text-align: left;
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--ink-600);
        padding: 0.8rem 1rem;
        border-bottom: 1px solid var(--border-subtle);
        background-color: var(--surface-card);
        white-space: nowrap;
    }

    .presensi-table td {
        padding: 0.85rem 1rem;
        border-bottom: 1px solid var(--border-subtle);
        vertical-align: middle;
    }

    .presensi-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .student-cell-name {
        font-weight: 700;
        color: var(--ink-900);
        line-height: 1.3;
    }

    .student-cell-meta {
        font-size: 0.78rem;
        color: var(--ink-600);
        margin-top: 2px;
    }

    .leave-note {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        margin-top: 0.3rem;
        padding: 0.2rem 0.5rem;
        border-radius: 6px;
        background-color: var(--primary-soft);
        color: var(--primary-hover);
        border: 1px solid #BFDBFE;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .status-radio-group {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .status-option {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        min-height: 44px;
        padding: 0.45rem 0.85rem;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border-subtle);
        background-color: var(--surface-card);
        color: var(--ink-700);
        font-size: 0.84rem;
        font-weight: 600;
        cursor: pointer;
        user-select: none;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    .status-option:has(input:focus-visible) {
        outline: 2px solid var(--primary);
        outline-offset: 2px;
    }

    .status-option:hover {
        background-color: var(--surface-page);
        border-color: var(--border-control);
    }

    .status-option input[type="radio"] {
        width: 16px;
        height: 16px;
        margin: 0;
        accent-color: var(--primary);
        flex-shrink: 0;
    }

    .status-option:has(input[value="Hadir"]:checked) {
        background-color: var(--success-soft);
        border-color: var(--success);
        color: var(--success);
    }

    .status-option:has(input[value="Hadir"]:checked) input {
        accent-color: var(--success);
    }

    .status-option:has(input[value="Sakit"]:checked) {
        background-color: var(--primary-soft);
        border-color: var(--primary);
        color: var(--primary-hover);
    }

    .status-option:has(input[value="Sakit"]:checked) input {
        accent-color: var(--primary);
    }

    .status-option:has(input[value="Izin"]:checked) {
        background-color: var(--warning-soft);
        border-color: var(--warning);
        color: var(--warning);
    }

    .status-option:has(input[value="Izin"]:checked) input {
        accent-color: var(--warning);
    }

    .status-option:has(input[value="Alpha"]:checked) {
        background-color: var(--danger-soft);
        border-color: var(--danger);
        color: var(--danger);
    }

    .status-option:has(input[value="Alpha"]:checked) input {
        accent-color: var(--danger);
    }

    .presensi-footer {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.85rem;
        padding: 1.1rem 1.25rem;
        border-top: 1px solid var(--border-subtle);
        background-color: var(--surface-card);
    }

    .presensi-footer-note {
        font-size: 0.8125rem;
        color: var(--ink-600);
    }

    .btn-save-attendance {
        min-height: 44px;
        padding: 0.6rem 1.5rem;
        border-radius: var(--radius-sm);
        border: 1px solid var(--primary);
        background-color: var(--primary);
        color: #FFFFFF;
        font-size: 0.875rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .btn-save-attendance:hover:not(:disabled) {
        background-color: var(--primary-hover);
        border-color: var(--primary-hover);
        color: #FFFFFF;
    }

    .btn-save-attendance:disabled {
        opacity: 0.7;
    }

    .presensi-empty {
        padding: 2rem 1.5rem;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    .presensi-empty-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: var(--ink-900);
        margin: 0 0 0.25rem;
    }

    .presensi-empty-desc {
        font-size: 0.84rem;
        color: var(--ink-600);
        margin: 0;
    }

    @media (max-width: 720px) {
        .presensi-table thead {
            display: none;
        }

        .presensi-table,
        .presensi-table tbody,
        .presensi-table tr,
        .presensi-table td {
            display: block;
            width: 100%;
        }

        .presensi-table tr {
            padding: 1rem;
            border-bottom: 1px solid var(--border-subtle);
        }

        .presensi-table td {
            padding: 0;
            border: 0;
        }

        .presensi-table td:first-child {
            margin-bottom: 0.75rem;
        }

        .status-radio-group {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .status-option {
            justify-content: center;
        }

        .btn-save-attendance,
        .btn-back {
            width: 100%;
            justify-content: center;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .btn-back,
        .status-option,
        .btn-save-attendance {
            transition: none !important;
        }
    }
</style>
@endpush

@section('content')
<div class="presensi-page">
    <section class="presensi-header" aria-label="Informasi jadwal mata pelajaran">
        <div>
            <h1 class="presensi-heading">{{ $schedule->subject->name ?? 'Form Presensi Siswa' }}</h1>
            <div class="presensi-meta">
                <span class="presensi-meta-item">
                    <x-icon name="classroom" :size="16" />
                    <span>Kelas {{ $schedule->classroom->name ?? '-' }}</span>
                </span>
                <span class="presensi-meta-item tabular-nums">
                    <x-icon name="clock" :size="16" />
                    <span>{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</span>
                </span>
                <span class="presensi-meta-item">
                    <x-icon name="user" :size="16" />
                    <span>Pengampu: {{ $schedule->teacher->name ?? '-' }}</span>
                </span>
            </div>
        </div>

        <a href="{{ route('teacher.attendances.index') }}" class="btn-back">
            <x-icon name="arrow-left" :size="17" />
            <span>Kembali ke Daftar Jadwal</span>
        </a>
    </section>

    @if($errors->any())
        <div class="presensi-error" role="alert">
            <x-icon name="alert-circle" :size="18" />
            <div>
                <strong>Data presensi belum valid.</strong>
                <div>{{ $errors->first() }}</div>
            </div>
        </div>
    @endif

    <div class="presensi-card">
        @if($students->isEmpty())
            <div class="presensi-empty">
                <div>
                    <p class="presensi-empty-title">Belum ada siswa aktif di kelas {{ $schedule->classroom->name ?? 'ini' }}</p>
                    <p class="presensi-empty-desc">
                        Tambahkan siswa aktif ke kelas ini terlebih dahulu agar absensi mata pelajaran dapat dicatat.
                    </p>
                </div>
                <a href="{{ route('teacher.attendances.index') }}" class="btn-back">
                    <x-icon name="arrow-left" :size="17" />
                    <span>Kembali</span>
                </a>
            </div>
        @else
            <form action="{{ route('teacher.attendances.store', $schedule->id) }}" method="POST" id="classAttendanceForm">
                @csrf

                <div class="presensi-toolbar">
                    <div class="presensi-count tabular-nums">
                        Total siswa aktif: <strong>{{ $students->count() }}</strong>
                        / Tanggal: <strong>{{ \Carbon\Carbon::today()->translatedFormat('d F Y') }}</strong>
                    </div>
                    <button type="button" class="btn-mark-all" id="markAllPresentBtn">
                        <x-icon name="check-all" :size="16" />
                        <span>Tandai Semua Hadir</span>
                    </button>
                </div>

                <div class="presensi-table-wrap">
                    <table class="presensi-table">
                        <thead>
                            <tr>
                                <th scope="col">Siswa</th>
                                <th scope="col">Status Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $index => $student)
                                @php
                                    $existingRecord = $records[$student->id] ?? null;
                                    $approvedLeave = $leaves[$student->id] ?? null;
                                    $currentStatus = old(
                                        'attendance.' . $student->id,
                                        $existingRecord ? $existingRecord->status : ($approvedLeave ? $approvedLeave->type : 'Hadir')
                                    );
                                @endphp
                                <tr>
                                    <td>
                                        <div class="student-cell-name">{{ $index + 1 }}. {{ $student->name }}</div>
                                        @if($student->nis)
                                            <div class="student-cell-meta tabular-nums">NIS {{ $student->nis }}</div>
                                        @endif
                                        @if($approvedLeave)
                                            <span class="leave-note">
                                                <x-icon name="info-circle" :size="13" />
                                                <span>Izin disetujui: {{ $approvedLeave->type }}</span>
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="status-radio-group" role="radiogroup" aria-label="Status kehadiran {{ $student->name }}">
                                            @foreach(['Hadir', 'Sakit', 'Izin', 'Alpha'] as $statusOption)
                                                <label class="status-option">
                                                    <input
                                                        type="radio"
                                                        name="attendance[{{ $student->id }}]"
                                                        value="{{ $statusOption }}"
                                                        {{ $currentStatus === $statusOption ? 'checked' : '' }}
                                                    >
                                                    <span>{{ $statusOption }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="presensi-footer">
                    <span class="presensi-footer-note">
                        Pastikan status kehadiran setiap siswa sudah sesuai sebelum menyimpan.
                    </span>
                    <button type="submit" class="btn-save-attendance" id="saveAttendanceBtn">
                        <x-icon name="check-circle" :size="18" id="saveAttendanceIcon" />
                        <span class="spinner-border spinner-border-sm d-none" id="saveAttendanceSpinner" role="status" aria-hidden="true"></span>
                        <span id="saveAttendanceText">Simpan Absensi</span>
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    (function () {
        const markAllBtn = document.getElementById('markAllPresentBtn');
        if (markAllBtn) {
            markAllBtn.addEventListener('click', function () {
                document.querySelectorAll('#classAttendanceForm input[type="radio"][value="Hadir"]').forEach(function (radio) {
                    radio.checked = true;
                });
            });
        }

        const form = document.getElementById('classAttendanceForm');
        const submitBtn = document.getElementById('saveAttendanceBtn');
        const icon = document.getElementById('saveAttendanceIcon');
        const spinner = document.getElementById('saveAttendanceSpinner');
        const text = document.getElementById('saveAttendanceText');

        if (form && submitBtn) {
            form.addEventListener('submit', function () {
                submitBtn.disabled = true;
                if (icon) icon.classList.add('d-none');
                if (spinner) spinner.classList.remove('d-none');
                if (text) text.textContent = 'Menyimpan...';
            });
        }
    })();
</script>
@endsection
