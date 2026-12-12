@extends('layouts.app')

@section('title', 'Edit Pengguna')

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1" style="color: #111827;">Edit Akun Pengguna</h4>
            <p class="text-neutral small mb-0">Perbarui informasi, hak akses, atau status akun pengguna.</p>
        </div>
        <a href="{{ route('users.index') }}" class="btn btn-light btn-sm px-3 border">Kembali</a>
    </div>

    <div class="card border-0 shadow-sm rounded-3 max-w-3xl">
        <div class="card-body p-4 p-md-5">
            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="form-label text-neutral small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $user->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-neutral small fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', $user->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="form-label text-neutral small fw-semibold">Kata Sandi Baru</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Kosongkan jika tidak ingin mengubah sandi">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-neutral small fw-semibold">Hak Akses (Role) <span class="text-danger">*</span></label>
                        <select class="form-select @error('role') is-invalid @enderror" name="role" required>
                            @php $currentRole = $user->roles->pluck('name')->first(); @endphp
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" {{ (old('role') ?? $currentRole) == $role->name ? 'selected' : '' }}>{{ $role->name }}</option>
                            @endforeach
                        </select>
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="row mb-5">
                    <div class="col-md-8 mb-3 mb-md-0">
                        <label class="form-label text-neutral small fw-semibold">Tugaskan ke Sekolah</label>
                        <select class="form-select @error('school_id') is-invalid @enderror" name="school_id">
                            <option value="">-- Hanya untuk Super Admin (Biarkan Kosong) --</option>
                            @foreach($schools as $school)
                                <option value="{{ $school->id }}" {{ (old('school_id') ?? $user->school_id) == $school->id ? 'selected' : '' }}>{{ $school->npsn }} - {{ $school->name }}</option>
                            @endforeach
                        </select>
                        @error('school_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-neutral small fw-semibold">Status Akun <span class="text-danger">*</span></label>
                        <select class="form-select @error('is_active') is-invalid @enderror" name="is_active" required>
                            <option value="1" {{ (old('is_active') ?? $user->is_active) == 1 ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ (old('is_active') ?? $user->is_active) == 0 ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection