@extends('layouts.app')

@section('title', 'Master Kelas')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #111827;">Master Kelas</h4>
            <p class="text-neutral small mb-0">Kelola data kelas dan tugaskan Wali Kelas.</p>
        </div>
        <button class="btn btn-primary btn-sm px-3 fw-medium shadow-sm" data-bs-toggle="modal" data-bs-target="#createModal">Tambah</button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <x-icon name="check-circle" :size="18" class="me-2" /> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @role('Super Admin')
    <div class="card border-0 shadow-sm rounded-3 mb-4 bg-white">
        <div class="card-body p-3">
            <form action="{{ route('admin.classrooms.index') }}" method="GET" class="filter-bar-form">
                <label class="fw-semibold text-primary filter-bar-label">
                    <x-icon name="building" :size="18" class="me-1" /> Filter Sekolah:
                </label>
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

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead style="background-color: #f8fafc;">
                        <tr>
                            <th class="border-0 px-4 py-3 text-neutral fw-semibold text-sm">TINGKAT</th>
                            <th class="border-0 px-4 py-3 text-neutral fw-semibold text-sm">NAMA KELAS</th>
                            <th class="border-0 px-4 py-3 text-neutral fw-semibold text-sm">WALI KELAS</th>
                            <th class="border-0 px-4 py-3 text-neutral fw-semibold text-sm text-end">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($classrooms as $class)
                        <tr>
                            <td class="px-4 py-3">
                                <span class="badge bg-light text-dark border px-2 py-1 fw-bold">Tingkat {{ $class->level }}</span>
                            </td>
                            <td class="px-4 py-3 fw-bold text-dark">
                                {{ $class->name }}
                            </td>
                            <td class="px-4 py-3">
                                @if($class->homeroomTeacher)
                                    <div class="fw-medium text-dark"><x-icon name="id-card" :size="16" class="text-primary me-1" /> {{ $class->homeroomTeacher->name }}</div>
                                @else
                                    <span class="text-danger small"><x-icon name="alert-circle" :size="15" class="me-1" /> Belum ditugaskan</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-end">
                                <div class="d-flex justify-content-end gap-2 flex-nowrap">
                                    <button class="btn btn-sm btn-outline-warning text-dark" data-bs-toggle="modal" data-bs-target="#editModal{{ $class->id }}" title="Edit Kelas">Edit</button>
                                    <form action="{{ route('admin.classrooms.destroy', $class->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data kelas ini?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Kelas">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal Edit Kelas -->
                        <div class="modal fade" id="editModal{{ $class->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header border-bottom-0 pb-0">
                                        <h5 class="modal-title fw-bold text-dark">Edit Kelas</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('admin.classrooms.update', $class->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label text-dark fw-semibold small">Tingkat Kelas</label>
                                                <input type="number" class="form-control" name="level" value="{{ $class->level }}" min="1" max="12" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-dark fw-semibold small">Nama Kelas (Contoh: X MIPA 1)</label>
                                                <input type="text" class="form-control" name="name" value="{{ $class->name }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label text-dark fw-semibold small">Wali Kelas (Opsional)</label>
                                                <select class="form-select" name="teacher_id">
                                                    <option value="">-- Kosongkan --</option>
                                                    @foreach($teachers as $teacher)
                                                        <option value="{{ $teacher->id }}" {{ $class->teacher_id == $teacher->id ? 'selected' : '' }}>{{ $teacher->name }}</option>
                                                    @endforeach
                                                </select>
                                                <div class="form-text small">Pilih guru yang bertugas mengelola kelas ini.</div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top-0 pt-0">
                                            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-warning fw-bold text-dark px-4">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-5 text-center">
                                <div class="text-neutral mb-3"><x-icon name="classroom" :size="40" class="opacity-50" /></div>
                                <h6 class="fw-bold text-dark">Belum Ada Data Kelas</h6>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Kelas -->
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark">Tambah Kelas Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.classrooms.store') }}" method="POST">
                @csrf
                <input type="hidden" name="school_id" value="{{ $selectedSchoolId }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold small">Tingkat Kelas</label>
                        <input type="number" class="form-control" name="level" placeholder="Contoh: 10" min="1" max="12" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold small">Nama Kelas Lengkap</label>
                        <input type="text" class="form-control" name="name" placeholder="Contoh: X MIPA 1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-semibold small">Wali Kelas (Opsional)</label>
                        <select class="form-select" name="teacher_id">
                            <option value="">-- Kosongkan --</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                            @endforeach
                        </select>
                        <div class="form-text small">Pilih guru yang bertugas mengelola kelas ini.</div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection