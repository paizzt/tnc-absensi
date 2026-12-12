<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Sandi - ABSENSI Enterprise</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo-arjuna-one.png') }}?v=3">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/logo-arjuna-one.png') }}?v=3">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=3">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-arjuna-one.png') }}?v=3">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f3f4f6; 
            min-height: 100vh; 
            display: flex; 
            flex-direction: column; 
            align-items: center; 
            justify-content: center; 
            padding: 16px; 
            margin: 0;
            overflow-x: hidden;
        }
        .login-card { 
            border: 1px solid #e2e8f0; 
            border-radius: 12px; 
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.08); 
            width: 100%; 
            max-width: 400px; 
            padding: 2rem 1.75rem; 
            background: #fff; 
        }
        .form-control, .btn { min-height: 44px; }
        .btn-primary { background-color: #2563EB; border-color: #2563EB; font-weight: 500; }
        .btn-primary:hover { background-color: #1d4ed8; border-color: #1d4ed8; }
        .form-control:focus { border-color: #2563EB; box-shadow: 0 0 0 0.25rem rgba(37, 99, 235, 0.25); }
        .text-neutral { color: #475569; }
        @media (max-width: 480px) {
            .login-card { padding: 1.5rem 1.25rem; }
        }
    </style>
</head>
<body>
    
    <div class="login-card">
        <div class="text-center mb-4">
            <h3 class="fw-bold" style="color: #2563EB;">Kata Sandi Baru</h3>
            <p class="text-neutral small">Silakan buat kata sandi baru untuk akun Anda.</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger" style="background-color: #fef2f2; border-color: #fecaca; color: #DC2626;">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
                <label for="email" class="form-label text-neutral small fw-semibold">Alamat Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ $email ?? old('email') }}" required readonly>
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label text-neutral small fw-semibold">Kata Sandi Baru</label>
                <div class="input-group">
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePassword" aria-label="Tampilkan kata sandi">
                        <x-icon name="eye" :size="18" class="icon-eye" />
                        <x-icon name="eye-off" :size="18" class="icon-eye-off d-none" />
                    </button>
                </div>
            </div>
            
            <div class="mb-4">
                <label for="password-confirm" class="form-label text-neutral small fw-semibold">Konfirmasi Kata Sandi Baru</label>
                <div class="input-group">
                    <input type="password" class="form-control" id="password-confirm" name="password_confirmation" required>
                    <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirm" aria-label="Tampilkan konfirmasi kata sandi">
                        <x-icon name="eye" :size="18" class="icon-eye" />
                        <x-icon name="eye-off" :size="18" class="icon-eye-off d-none" />
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 py-2 mb-3">Simpan</button>
        </form>
    </div>
    
    <script>
        const setupToggle = (toggleId, inputId) => {
            const toggle = document.querySelector(toggleId);
            const input = document.querySelector(inputId);
            const iconEye = toggle.querySelector('.icon-eye');
            const iconEyeOff = toggle.querySelector('.icon-eye-off');

            toggle.addEventListener('click', function () {
                const isHidden = input.getAttribute('type') === 'password';
                input.setAttribute('type', isHidden ? 'text' : 'password');
                if (iconEye) iconEye.classList.toggle('d-none', isHidden);
                if (iconEyeOff) iconEyeOff.classList.toggle('d-none', !isHidden);
            });
        };

        setupToggle('#togglePassword', '#password');
        setupToggle('#togglePasswordConfirm', '#password-confirm');
    </script>
</body>
</html>
