<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — ABSENSI</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo-arjuna-one.png') }}?v=3">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/logo-arjuna-one.png') }}?v=3">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=3">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-arjuna-one.png') }}?v=3">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --brand-primary: #2563EB;
            --brand-primary-hover: #1D4ED8;
            --brand-primary-active: #1E40AF;
            --ink-900: #0F172A;
            --ink-700: #334155;
            --ink-500: #64748B;
            --ink-400: #94A3B8;
            --border-subtle: #E2E8F0;
            --border-input: #CBD5E1;
            --surface-page: #F8FAFC;
            --surface-card: #FFFFFF;
            --danger-bg: #FEF2F2;
            --danger-border: #FECACA;
            --danger-text: #B91C1C;
            --success-bg: #F0FDF4;
            --success-border: #BBF7D0;
            --success-text: #15803D;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background-color: var(--surface-page);
            color: var(--ink-900);
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1rem;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 440px;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        /* Banner Carousel (Clean, aligned with card width) */
        .banner-stage {
            border-radius: 14px;
            border: 1px solid var(--border-subtle);
            background-color: var(--surface-card);
            overflow: hidden;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .banner-media {
            display: block;
            width: 100%;
            height: auto;
            max-height: 220px;
            object-fit: contain;
            background-color: var(--surface-card);
        }

        .banner-stage .carousel-control-prev,
        .banner-stage .carousel-control-next {
            width: 32px;
            height: 32px;
            top: 50%;
            transform: translateY(-50%);
            background-color: rgba(15, 23, 42, 0.65);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 999px;
            opacity: 0.85;
            transition: opacity 0.15s ease, background-color 0.15s ease;
        }

        .banner-stage .carousel-control-prev { left: 10px; }
        .banner-stage .carousel-control-next { right: 10px; }

        .banner-stage .carousel-control-prev:hover,
        .banner-stage .carousel-control-next:hover {
            opacity: 1;
            background-color: rgba(15, 23, 42, 0.9);
        }

        .banner-stage .carousel-control-prev-icon,
        .banner-stage .carousel-control-next-icon {
            width: 0.9rem;
            height: 0.9rem;
        }

        .banner-stage .carousel-indicators {
            top: 10px;
            right: 10px;
            bottom: auto;
            left: auto;
            margin: 0;
            padding: 4px 7px;
            border-radius: 999px;
            background-color: rgba(15, 23, 42, 0.6);
            gap: 5px;
        }

        .banner-stage .carousel-indicators [data-bs-target] {
            width: 14px;
            height: 4px;
            border: 0;
            border-radius: 999px;
            background-color: rgba(255, 255, 255, 0.45);
            margin: 0;
            padding: 0;
            transition: width 0.2s ease, background-color 0.2s ease;
        }

        .banner-stage .carousel-indicators .active {
            width: 24px;
            background-color: #FFFFFF;
        }

        /* Login Card */
        .auth-card {
            background-color: var(--surface-card);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            padding: 2.25rem 2rem;
            box-shadow:
                0 1px 2px rgba(15, 23, 42, 0.04),
                0 12px 32px -8px rgba(15, 23, 42, 0.06);
        }

        .auth-header {
            margin-bottom: 1.75rem;
        }

        .auth-logo {
            height: 42px;
            width: auto;
            object-fit: contain;
            display: block;
            margin-bottom: 1.15rem;
        }

        .auth-title {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--ink-900);
            line-height: 1.25;
            margin: 0 0 0.35rem;
        }

        .auth-subtitle {
            font-size: 0.875rem;
            line-height: 1.5;
            color: var(--ink-500);
            margin: 0;
        }

        /* Alerts */
        .auth-alert {
            display: flex;
            align-items: flex-start;
            gap: 0.625rem;
            padding: 0.75rem 0.875rem;
            border-radius: 10px;
            font-size: 0.8125rem;
            line-height: 1.45;
            font-weight: 500;
            margin-bottom: 1.25rem;
        }

        .auth-alert i {
            font-size: 1rem;
            margin-top: 1px;
            flex-shrink: 0;
        }

        .auth-alert-danger {
            background-color: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: var(--danger-text);
        }

        .auth-alert-success {
            background-color: var(--success-bg);
            border: 1px solid var(--success-border);
            color: var(--success-text);
        }

        /* Form Fields */
        .field-group {
            margin-bottom: 1.15rem;
        }

        .field-label-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 0.45rem;
        }

        .field-label {
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--ink-700);
            margin: 0;
        }

        .forgot-link {
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--brand-primary);
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .forgot-link:hover {
            color: var(--brand-primary-hover);
            text-decoration: underline;
        }

        .input-shell {
            display: flex;
            align-items: center;
            height: 46px;
            border: 1px solid var(--border-input);
            border-radius: 10px;
            background-color: var(--surface-card);
            padding: 0 0.75rem;
            gap: 0.625rem;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .input-shell:hover {
            border-color: #94A3B8;
        }

        .input-shell:focus-within {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }

        .input-shell.is-invalid {
            border-color: #DC2626;
            background-color: #FFFBFB;
        }

        .input-shell.is-invalid:focus-within {
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.14);
        }

        .input-icon {
            color: var(--ink-400);
            font-size: 1rem;
            flex-shrink: 0;
            transition: color 0.15s ease;
        }

        .input-shell:focus-within .input-icon {
            color: var(--brand-primary);
        }

        .input-control {
            flex: 1;
            min-width: 0;
            height: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            font-family: inherit;
            font-size: 0.9375rem;
            color: var(--ink-900);
            padding: 0;
        }

        .input-control::placeholder {
            color: var(--ink-400);
        }

        .input-control:-webkit-autofill,
        .input-control:-webkit-autofill:hover,
        .input-control:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px var(--surface-card) inset;
            -webkit-text-fill-color: var(--ink-900);
            transition: background-color 5000s ease-in-out 0s;
        }

        .password-toggle-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            margin-right: -0.3rem;
            border: 0;
            border-radius: 7px;
            background: transparent;
            color: var(--ink-500);
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
            flex-shrink: 0;
        }

        .password-toggle-btn:hover {
            background-color: #F1F5F9;
            color: var(--ink-900);
        }

        .password-toggle-btn:focus-visible,
        .forgot-link:focus-visible,
        .auth-footer-links a:focus-visible {
            outline: 2px solid var(--brand-primary);
            outline-offset: 2px;
            border-radius: 4px;
        }

        .field-hint {
            display: none;
            align-items: center;
            gap: 0.35rem;
            margin-top: 0.4rem;
            font-size: 0.75rem;
            font-weight: 500;
            color: #B45309;
        }

        .field-hint.visible {
            display: inline-flex;
        }

        /* Submit Button */
        .btn-auth-submit {
            width: 100%;
            height: 46px;
            margin-top: 0.5rem;
            border: 0;
            border-radius: 10px;
            background-color: var(--brand-primary);
            color: #FFFFFF;
            font-family: inherit;
            font-size: 0.9375rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            cursor: pointer;
            transition: background-color 0.15s ease, transform 0.1s ease, box-shadow 0.15s ease;
        }

        .btn-auth-submit:hover:not(:disabled) {
            background-color: var(--brand-primary-hover);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.22);
        }

        .btn-auth-submit:active:not(:disabled) {
            background-color: var(--brand-primary-active);
            transform: translateY(1px);
        }

        .btn-auth-submit:focus-visible {
            outline: 2px solid var(--brand-primary);
            outline-offset: 2px;
        }

        .btn-auth-submit:disabled {
            opacity: 0.75;
            cursor: not-allowed;
        }

        /* Subtle Footer Links */
        .auth-footer-links {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            font-size: 0.8125rem;
            color: var(--ink-500);
            padding-top: 0.25rem;
        }

        .auth-footer-links a {
            color: var(--ink-500);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.15s ease;
        }

        .auth-footer-links a:hover {
            color: var(--ink-900);
        }

        .auth-footer-dot {
            width: 3px;
            height: 3px;
            border-radius: 999px;
            background-color: #CBD5E1;
        }

        @media (max-width: 480px) {
            .auth-card {
                padding: 1.75rem 1.35rem;
            }
        }
    </style>
</head>
<body>
    @php
        $hasBanners = isset($banners) && $banners->count() > 0;
        $hasMultipleBanners = $hasBanners && $banners->count() > 1;
    @endphp

    <main class="auth-wrapper">
        @if($hasBanners)
            <div id="loginBannerCarousel" class="carousel slide banner-stage" data-bs-ride="carousel" data-bs-interval="5000">
                @if($hasMultipleBanners)
                    <div class="carousel-indicators">
                        @foreach($banners as $index => $banner)
                            <button
                                type="button"
                                data-bs-target="#loginBannerCarousel"
                                data-bs-slide-to="{{ $index }}"
                                class="{{ $index === 0 ? 'active' : '' }}"
                                aria-current="{{ $index === 0 ? 'true' : 'false' }}"
                                aria-label="Slide {{ $index + 1 }}"
                            ></button>
                        @endforeach
                    </div>
                @endif

                <div class="carousel-inner">
                    @foreach($banners as $index => $banner)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            @if($banner->link)
                                <a href="{{ $banner->link }}" target="_blank" rel="noopener noreferrer">
                                    <img
                                        src="{{ asset('storage/' . $banner->image_path) }}"
                                        alt="{{ $banner->title ?? 'Banner Informasi' }}"
                                        class="banner-media"
                                    >
                                </a>
                            @else
                                <img
                                    src="{{ asset('storage/' . $banner->image_path) }}"
                                    alt="{{ $banner->title ?? 'Banner Informasi' }}"
                                    class="banner-media"
                                >
                            @endif
                        </div>
                    @endforeach
                </div>

                @if($hasMultipleBanners)
                    <button class="carousel-control-prev" type="button" data-bs-target="#loginBannerCarousel" data-bs-slide="prev" aria-label="Banner sebelumnya">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#loginBannerCarousel" data-bs-slide="next" aria-label="Banner berikutnya">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </button>
                @endif
            </div>
        @endif

        <section class="auth-card">
            <div class="auth-header">
                <img src="{{ asset('images/logo-arjuna-one.png') }}" alt="Logo Arjuna One" class="auth-logo">
                <h1 class="auth-title">Masuk ke akun Anda</h1>
                <p class="auth-subtitle">Gunakan email dan kata sandi yang terdaftar.</p>
            </div>

            @if(session('status'))
                <div class="auth-alert auth-alert-success" role="status">
                    <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="auth-alert auth-alert-danger" role="alert">
                    <i class="bi bi-exclamation-circle-fill" aria-hidden="true"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('authenticate') }}" method="POST" id="loginForm" novalidate>
                @csrf

                <div class="field-group">
                    <div class="field-label-row">
                        <label for="email" class="field-label">Alamat Email</label>
                    </div>
                    <div class="input-shell @error('email') is-invalid @enderror">
                        <i class="bi bi-envelope input-icon" aria-hidden="true"></i>
                        <input
                            type="email"
                            class="input-control"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            inputmode="email"
                            required
                            autofocus
                            placeholder="nama@sekolah.sch.id"
                        >
                    </div>
                </div>

                <div class="field-group">
                    <div class="field-label-row">
                        <label for="password" class="field-label">Kata Sandi</label>
                        <a href="{{ route('password.request') }}" class="forgot-link">Lupa kata sandi?</a>
                    </div>
                    <div class="input-shell @error('password') is-invalid @enderror">
                        <i class="bi bi-lock input-icon" aria-hidden="true"></i>
                        <input
                            type="password"
                            class="input-control"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            required
                            placeholder="Masukkan kata sandi"
                        >
                        <button
                            class="password-toggle-btn"
                            type="button"
                            id="togglePassword"
                            aria-label="Tampilkan kata sandi"
                            aria-pressed="false"
                        >
                            <i class="bi bi-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="field-hint" id="capsLockHint" role="status" aria-live="polite">
                        <i class="bi bi-capslock-fill" aria-hidden="true"></i>
                        <span>Caps Lock sedang aktif</span>
                    </div>
                </div>

                <button type="submit" class="btn-auth-submit" id="submitBtn">
                    <span id="submitBtnText">Masuk</span>
                    <i class="bi bi-arrow-right" id="submitBtnIcon" aria-hidden="true"></i>
                    <span class="spinner-border spinner-border-sm d-none" id="submitBtnSpinner" role="status" aria-hidden="true"></span>
                </button>
            </form>
        </section>

        <nav class="auth-footer-links" aria-label="Tautan lainnya">
            <a href="{{ route('home') }}">Beranda</a>
            <span class="auth-footer-dot" aria-hidden="true"></span>
            <a href="{{ route('portal.izin.index') }}">Portal Izin Siswa</a>
        </nav>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const capsLockHint = document.getElementById('capsLockHint');
            const loginForm = document.getElementById('loginForm');
            const submitBtn = document.getElementById('submitBtn');
            const submitBtnText = document.getElementById('submitBtnText');
            const submitBtnIcon = document.getElementById('submitBtnIcon');
            const submitBtnSpinner = document.getElementById('submitBtnSpinner');

            if (togglePassword && passwordInput) {
                const toggleIcon = togglePassword.querySelector('i');
                togglePassword.addEventListener('click', function () {
                    const isHidden = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isHidden ? 'text' : 'password');
                    togglePassword.setAttribute('aria-pressed', String(isHidden));
                    togglePassword.setAttribute('aria-label', isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
                    toggleIcon.classList.toggle('bi-eye', !isHidden);
                    toggleIcon.classList.toggle('bi-eye-slash', isHidden);
                });
            }

            if (passwordInput && capsLockHint) {
                const updateCapsLock = function (e) {
                    if (typeof e.getModifierState === 'function') {
                        capsLockHint.classList.toggle('visible', e.getModifierState('CapsLock'));
                    }
                };
                passwordInput.addEventListener('keydown', updateCapsLock);
                passwordInput.addEventListener('keyup', updateCapsLock);
                passwordInput.addEventListener('blur', function () {
                    capsLockHint.classList.remove('visible');
                });
            }

            if (loginForm && submitBtn) {
                loginForm.addEventListener('submit', function (e) {
                    if (!loginForm.checkValidity()) {
                        e.preventDefault();
                        loginForm.reportValidity();
                        return;
                    }
                    submitBtn.disabled = true;
                    submitBtnText.textContent = 'Memproses...';
                    submitBtnIcon.classList.add('d-none');
                    submitBtnSpinner.classList.remove('d-none');
                });

                window.addEventListener('pageshow', function () {
                    submitBtn.disabled = false;
                    submitBtnText.textContent = 'Masuk';
                    submitBtnIcon.classList.remove('d-none');
                    submitBtnSpinner.classList.add('d-none');
                });
            }
        })();
    </script>
</body>
</html>
