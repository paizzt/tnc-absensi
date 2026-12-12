@extends('layouts.app')

@section('title', 'Tambah Pengguna Baru')

@section('content')
<div class="container-fluid p-0">
    <div class="card border-0 shadow-sm rounded-4 bg-white mx-auto" style="max-width: 800px;">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="fw-bold text-dark mb-0"><x-icon name="user-plus" :size="20" class="text-primary me-2" />Tambah Akun Pengguna</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <input type="hidden" name="school_id" value="{{ $schoolId }}">

                <div class="row mb-3">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="form-label text-dark fw-semibold small">Nama Lengkap</label>
                        <input type="text" class="form-control" name="name" required placeholder="Gelar & Nama Lengkap">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-dark fw-semibold small">Alamat Email (Login Utama)</label>
                        <input type="email" class="form-control" name="email" required placeholder="user@sekolah.com">
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="form-label text-dark fw-semibold small">Kata Sandi</label>
                        <input type="password" class="form-control" name="password" required minlength="8" placeholder="Minimal 8 karakter">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-dark fw-semibold small">Peran (Role)</label>
                        <select class="form-select border-primary" name="role" id="roleSelect" required>
                            <option value="">-- Pilih Peran Pengguna --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div id="guruSettings" class="d-none bg-light p-3 rounded-3 border mb-4">
                    <h6 class="fw-bold text-primary mb-3"><x-icon name="sliders" :size="18" class="me-1" />Penugasan Akademik (Opsional)</h6>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label class="form-label text-dark fw-semibold small">Wali Kelas di Kelas:</label>
                            <select class="form-select" name="classroom_id">
                                <option value="">-- Bukan Wali Kelas --</option>
                                @foreach($classrooms as $class)
                                    <option value="{{ $class->id }}">{{ $class->level }} - {{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-dark fw-semibold small">Mengajar Mata Pelajaran:</label>
                            <select class="form-select" name="subject_ids[]" multiple style="height: 120px;">
                                @foreach($subjects as $subject)
                                    <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                                @endforeach
                            </select>
                            <div class="form-text small">Tahan tombol CTRL (Windows) atau CMD (Mac) untuk memilih lebih dari satu mapel.</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-end gap-2 border-top pt-3">
                    <a href="{{ route('users.index') }}" class="btn btn-light border px-4">Batal</a>
                    <button type="submit" class="btn btn-primary fw-bold px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#roleSelect').on('change', function() {
            if ($(this).val() === 'Guru') {
                $('#guruSettings').removeClass('d-none');
            } else {
                $('#guruSettings').addClass('d-none');
                $('select[name="classroom_id"]').val('');
                $('select[name="subject_ids[]"]').val([]);
            }
        });
    });
</script>
@endsection