@extends('layouts.app')

@section('title', 'Pengaturan Sekolah')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #111827;">Pengaturan Sistem Sekolah</h4>
            <p class="text-neutral small mb-0">Atur jam operasional gerbang, roster, dan notifikasi WhatsApp.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @role('Super Admin')
    <div class="card border-0 shadow-sm rounded-3 mb-4 bg-light">
        <div class="card-body p-3">
            <form action="{{ route('admin.settings.index') }}" method="GET" class="filter-bar-form">
                <label class="fw-semibold text-primary filter-bar-label"><x-icon name="building" :size="18" class="me-1" /> Filter Sekolah:</label>
                <select name="school_id" class="form-select border-primary filter-bar-control" onchange="this.form.submit()">
                    <option value="">-- Pilih Sekolah --</option>
                    @foreach($schools as $school)
                        <option value="{{ $school->id }}" {{ ($selectedSchoolId == $school->id) ? 'selected' : '' }}>
                            {{ $school->npsn }} - {{ $school->name }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>
    @endrole

    @if($setting)
    <div class="card border-0 shadow-sm rounded-4 max-w-3xl">
        <div class="card-body p-4 p-md-5">
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="school_id" value="{{ $selectedSchoolId }}">

                <h6 class="fw-bold text-dark mb-3 border-bottom pb-2"><x-icon name="clock" :size="18" class="me-1" /> Jam Operasional Absensi Gerbang</h6>
                <div class="row mb-4">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="form-label text-neutral small fw-semibold">Jam Masuk (Buka Gerbang)</label>
                        <input type="time" class="form-control" name="time_in" value="{{ $setting->time_in }}" required>
                        <div class="form-text small">Waktu pertama kali bel masuk.</div>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <label class="form-label text-neutral small fw-semibold">Batas Terlambat</label>
                        <input type="time" class="form-control border-warning" name="time_late" value="{{ $setting->time_late }}" required>
                        <div class="form-text small text-warning">Lewat jam ini = Terlambat.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-neutral small fw-semibold">Jam Pulang</label>
                        <input type="time" class="form-control" name="time_out" value="{{ $setting->time_out }}" required>
                        <div class="form-text small">Waktu pemindaian pulang.</div>
                    </div>
                </div>

                <h6 class="fw-bold text-dark mb-3 border-bottom pb-2 mt-5"><x-icon name="calendar" :size="18" class="me-1" /> Konfigurasi Roster / Jadwal Pelajaran</h6>
                <div class="row g-3 mb-4">
                    <div class="col-12 col-sm-6 col-lg-3">
                        <label class="form-label text-neutral small fw-semibold">Jumlah Hari Sekolah</label>
                        <select class="form-select" name="school_days" required>
                            <option value="5" {{ ($setting->school_days ?? 6) == 5 ? 'selected' : '' }}>5 Hari (Senin - Jumat)</option>
                            <option value="6" {{ ($setting->school_days ?? 6) == 6 ? 'selected' : '' }}>6 Hari (Senin - Sabtu)</option>
                        </select>
                        <div class="form-text small">Jadwal 5 atau 6 hari.</div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <label class="form-label text-neutral small fw-semibold">Durasi 1 Jam Mapel</label>
                        <div class="input-group">
                            <input type="number" class="form-control" name="lesson_duration" value="{{ $setting->lesson_duration }}" min="15" max="120" required>
                            <span class="input-group-text bg-light">Menit</span>
                        </div>
                        <div class="form-text small">Contoh: 45 Menit.</div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <label class="form-label text-neutral small fw-semibold">Istirahat Setelah Jam-</label>
                        <select class="form-select" name="break_after_lesson" required>
                            @for($i = 1; $i <= 8; $i++)
                                <option value="{{ $i }}" {{ $setting->break_after_lesson == $i ? 'selected' : '' }}>Jam Ke-{{ $i }}</option>
                            @endfor
                        </select>
                        <div class="form-text small">Contoh: Setelah jam 4.</div>
                    </div>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <label class="form-label text-neutral small fw-semibold">Durasi Istirahat</label>
                        <div class="input-group">
                            <input type="number" class="form-control" name="break_duration" value="{{ $setting->break_duration }}" min="5" max="60" required>
                            <span class="input-group-text bg-light">Menit</span>
                        </div>
                        <div class="form-text small">Contoh: 30 Menit.</div>
                    </div>
                </div>

                <h6 class="fw-bold text-dark mb-3 border-bottom pb-2 mt-5"><x-icon name="phone" :size="18" class="me-1" /> Notifikasi WhatsApp (Fonnte)</h6>
                <div class="mb-3">
                    <div class="form-check form-switch fs-5">
                        <input class="form-check-input" type="checkbox" role="switch" id="notify_in" name="notify_in" value="1" {{ $setting->notify_in ? 'checked' : '' }}>
                        <label class="form-check-label fs-6 ms-2 text-dark" for="notify_in">Kirim Notifikasi Absen Masuk</label>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="form-check form-switch fs-5">
                        <input class="form-check-input" type="checkbox" role="switch" id="notify_out" name="notify_out" value="1" {{ $setting->notify_out ? 'checked' : '' }}>
                        <label class="form-check-label fs-6 ms-2 text-dark" for="notify_out">Kirim Notifikasi Absen Pulang</label>
                    </div>
                </div>

                <h6 class="fw-bold text-dark mb-3 border-bottom pb-2 mt-5"><x-icon name="mail" :size="18" class="me-1" /> Notifikasi Email</h6>
                <div class="mb-3">
                    <div class="form-check form-switch fs-5">
                        <input class="form-check-input" type="checkbox" role="switch" id="notify_in_email" name="notify_in_email" value="1" {{ $setting->notify_in_email ? 'checked' : '' }}>
                        <label class="form-check-label fs-6 ms-2 text-dark" for="notify_in_email">Kirim Notifikasi Absen Masuk (Email)</label>
                    </div>
                </div>
                <div class="mb-4">
                    <div class="form-check form-switch fs-5">
                        <input class="form-check-input" type="checkbox" role="switch" id="notify_out_email" name="notify_out_email" value="1" {{ $setting->notify_out_email ? 'checked' : '' }}>
                        <label class="form-check-label fs-6 ms-2 text-dark" for="notify_out_email">Kirim Notifikasi Absen Pulang (Email)</label>
                    </div>
                </div>
                <div class="mb-4 mt-3">
                    <label class="form-label text-neutral small fw-semibold">Token API Fonnte</label>
                    <input type="text" class="form-control" name="fonnte_token" value="{{ $setting->fonnte_token }}" placeholder="Masukkan token Fonnte di sini...">
                    <div class="form-text small">Dapatkan token dari <a href="https://fonnte.com/" target="_blank">fonnte.com</a>. Jika kosong, sistem tidak bisa mengirim WA.</div>
                </div>

                <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                    <button type="submit" class="btn btn-primary px-5 fw-medium">Simpan</button>
                </div>
            </form>
        </div>
    </div>
    @else
    <div class="alert alert-info border-0 shadow-sm">Silakan pilih sekolah terlebih dahulu.</div>
    @endif
</div>
@endsection