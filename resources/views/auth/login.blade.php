<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Arjuna One Absensi</title>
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
            --brand-primary-soft: #EFF6FF;
            --ink-900: #0F172A;
            --ink-700: #334155;
            --ink-500: #64748B;
            --ink-400: #94A3B8;
            --border-subtle: #E2E8F0;
            --border-input: #CBD5E1;
            --surface-white: #FFFFFF;
            --surface-muted: #F8FAFC;
            --showcase-bg: #0B1220;
            --showcase-surface: #111B2E;
            --showcase-border: rgba(255, 255, 255, 0.10);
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
            background-color: var(--surface-white);
            color: var(--ink-900);
            margin: 0;
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* =========================================
           SPLIT LAYOUT SHELL
        ========================================= */
        .auth-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1.18fr) minmax(420px, 0.82fr);
        }

        /* =========================================
           LEFT SHOWCASE PANEL (DESKTOP)
        ========================================= */
        .auth-showcase {
            position: relative;
            background-color: var(--showcase-bg);
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            color: #F8FAFC;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 2.5rem 3.25rem;
            border-right: 1px solid #1E293B;
            overflow: hidden;
        }

        .showcase-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .brand-lockup {
            display: inline-flex;
            align-items: center;
            gap: 0.875rem;
            text-decoration: none;
            color: #FFFFFF;
        }

        .brand-logo-tile {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background-color: #FFFFFF;
            padding: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.25);
        }

        .brand-logo-tile img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .brand-name {
            font-size: 1rem;
            font-weight: 700;
            letter-spacing: -0.015em;
            line-height: 1.2;
            color: #FFFFFF;
        }

        .brand-sub {
            font-size: 0.75rem;
            color: #94A3B8;
            font-weight: 500;
            margin-top: 2px;
        }

        .showcase-home-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.8125rem;
            font-weight: 500;
            color: #CBD5E1;
            text-decoration: none;
            padding: 0.45rem 0.85rem;
            border-radius: 8px;
            border: 1px solid var(--showcase-border);
            background-color: rgba(255, 255, 255, 0.03);
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .showcase-home-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.2);
            color: #FFFFFF;
        }

        .showcase-body {
            width: 100%;
            max-width: 660px;
            margin: auto 0;
            padding: 2rem 0;
        }

        .showcase-headline {
            font-size: clamp(1.65rem, 2.3vw, 2.2rem);
            font-weight: 700;
            line-height: 1.22;
            letter-spacing: -0.03em;
            color: #FFFFFF;
            margin: 0 0 0.75rem;
        }

        .showcase-lead {
            font-size: 0.9375rem;
            line-height: 1.6;
            color: #94A3B8;
            max-width: 52ch;
            margin: 0 0 1.75rem;
        }

        /* Banner Stage */
        .banner-stage {
            border-radius: 14px;
            border: 1px solid var(--showcase-border);
            background-color: var(--showcase-surface);
            overflow: hidden;
            margin-bottom: 1.75rem;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.35);
        }

        .banner-stage .carousel-item {
            background-color: var(--showcase-surface);
        }

        .banner-link-wrap {
            display: block;
            position: relative;
            text-decoration: none;
            color: inherit;
        }

        .banner-media {
            display: block;
            width: 100%;
            height: auto;
            max-height: 330px;
            object-fit: contain;
            background-color: var(--showcase-surface);
        }

        .banner-meta-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.65rem 1rem;
            background-color: rgba(15, 23, 42, 0.92);
            border-top: 1px solid var(--showcase-border);
            font-size: 0.8125rem;
            color: #E2E8F0;
        }

        .banner-meta-title {
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .banner-meta-cta {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            color: #60A5FA;
            font-weight: 600;
            font-size: 0.75rem;
            flex-shrink: 0;
        }

        .banner-stage .carousel-control-prev,
        .banner-stage .carousel-control-next {
            width: 36px;
            height: 36px;
            top: 50%;
            transform: translateY(-50%);
            background-color: rgba(15, 23, 42, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 999px;
            opacity: 0.85;
            transition: opacity 0.15s ease, background-color 0.15s ease;
        }

        .banner-stage .carousel-control-prev { left: 12px; }
        .banner-stage .carousel-control-next { right: 12px; }

        .banner-stage .carousel-control-prev:hover,
        .banner-stage .carousel-control-next:hover {
            opacity: 1;
            background-color: rgba(15, 23, 42, 0.95);
        }

        .banner-stage .carousel-control-prev-icon,
        .banner-stage .carousel-control-next-icon {
            width: 1rem;
            height: 1rem;
        }

        .banner-stage .carousel-indicators {
            top: 12px;
            right: 12px;
            bottom: auto;
            left: auto;
            margin: 0;
            padding: 5px 8px;
            border-radius: 999px;
            background-color: rgba(15, 23, 42, 0.65);
            border: 1px solid rgba(255, 255, 255, 0.14);
            gap: 6px;
        }

        .banner-stage .carousel-indicators [data-bs-target] {
            width: 16px;
            height: 4px;
            border: 0;
            border-radius: 999px;
            background-color: rgba(255, 255, 255, 0.42);
            margin: 0;
            padding: 0;
            transition: width 0.2s ease, background-color 0.2s ease;
        }

        .banner-stage .carousel-indicators .active {
            width: 26px;
            background-color: #FFFFFF;
        }

        /* Editorial Capability Strip (No Cookie-Cutter Cards) */
        .capability-list {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1.25rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--showcase-border);
        }

        .capability-item {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .capability-head {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            font-size: 0.8125rem;
            font-weight: 600;
            color: #F1F5F9;
        }

        .capability-head i {
            color: #60A5FA;
            font-size: 0.95rem;
        }

        .capability-desc {
            font-size: 0.75rem;
            line-height: 1.5;
            color: #94A3B8;
            margin: 0;
        }

        .showcase-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            font-size: 0.75rem;
            color: #64748B;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
        }

        .showcase-footer a {
            color: #94A3B8;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.15s ease;
        }

        .showcase-footer a:hover {
            color: #FFFFFF;
        }

        /* =========================================
           RIGHT FORM PANEL
        ========================================= */
        .auth-main {
            background-color: var(--surface-white);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2.5rem 2rem;
            position: relative;
        }

        .mobile-topbar {
            display: none;
        }

        .mobile-banner-wrap {
            display: none;
        }

        .auth-form-container {
            width: 100%;
            max-width: 392px;
        }

        .auth-kicker {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--brand-primary);
            margin-bottom: 0.5rem;
        }

        .auth-title {
            font-size: 1.625rem;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--ink-900);
            line-height: 1.25;
            margin: 0 0 0.5rem;
        }

        .auth-subtitle {
            font-size: 0.875rem;
            line-height: 1.55;
            color: var(--ink-500);
            margin: 0 0 1.75rem;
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
            background-color: var(--surface-white);
            padding: 0 0.75rem;
            gap: 0.625rem;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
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
            -webkit-box-shadow: 0 0 0 1000px var(--surface-white) inset;
            -webkit-text-fill-color: var(--ink-900);
            transition: background-color 5000s ease-in-out 0s;
        }

        .showcase-home-link:focus-visible,
        .mobile-home-link:focus-visible,
        .forgot-link:focus-visible,
        .portal-callout:focus-visible {
            outline: 2px solid var(--brand-primary);
            outline-offset: 2px;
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

        .password-toggle-btn:focus-visible {
            outline: 2px solid var(--brand-primary);
            outline-offset: 1px;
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

        /* Primary Submit Button */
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
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.24);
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

        /* Bottom Portal Helper */
        .auth-divider {
            height: 1px;
            background-color: var(--border-subtle);
            margin: 1.75rem 0 1.25rem;
        }

        .portal-callout {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.875rem 1rem;
            border-radius: 10px;
            background-color: var(--surface-muted);
            border: 1px solid var(--border-subtle);
            text-decoration: none;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .portal-callout:hover {
            border-color: #CBD5E1;
            background-color: #F1F5F9;
        }

        .portal-callout-title {
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--ink-900);
            display: block;
        }

        .portal-callout-desc {
            font-size: 0.75rem;
            color: var(--ink-500);
            display: block;
            margin-top: 2px;
        }

        .portal-callout-arrow {
            color: var(--brand-primary);
            font-size: 1rem;
            flex-shrink: 0;
            transition: transform 0.15s ease;
        }

        .portal-callout:hover .portal-callout-arrow {
            transform: translateX(2px);
        }

        .mobile-copyright {
            display: none;
        }

        /* =========================================
           RESPONSIVE (TABLET & MOBILE)
        ========================================= */
        @media (max-width: 991.98px) {
            body {
                background-color: var(--surface-muted);
            }

            .auth-shell {
                grid-template-columns: 1fr;
                min-height: 100vh;
            }

            .auth-showcase {
                display: none;
            }

            .auth-main {
                background-color: var(--surface-muted);
                justify-content: flex-start;
                padding: 1.25rem 1rem 2rem;
            }

            .mobile-topbar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                width: 100%;
                max-width: 480px;
                margin-bottom: 1.25rem;
            }

            .mobile-brand {
                display: inline-flex;
                align-items: center;
                gap: 0.65rem;
                text-decoration: none;
                color: var(--ink-900);
            }

            .mobile-brand img {
                width: 36px;
                height: 36px;
                object-fit: contain;
            }

            .mobile-brand-name {
                font-size: 0.9375rem;
                font-weight: 700;
                letter-spacing: -0.015em;
                color: var(--ink-900);
                line-height: 1.15;
            }

            .mobile-brand-sub {
                font-size: 0.7rem;
                color: var(--ink-500);
                font-weight: 500;
            }

            .mobile-home-link {
                display: inline-flex;
                align-items: center;
                gap: 0.35rem;
                font-size: 0.8125rem;
                font-weight: 600;
                color: var(--ink-700);
                text-decoration: none;
                padding: 0.4rem 0.75rem;
                border-radius: 8px;
                background-color: var(--surface-white);
                border: 1px solid var(--border-subtle);
            }

            .mobile-banner-wrap {
                display: block;
                width: 100%;
                max-width: 480px;
                margin-bottom: 1.25rem;
            }

            .mobile-banner-wrap .banner-stage {
                margin-bottom: 0;
                border-color: var(--border-subtle);
                box-shadow: 0 4px 14px rgba(15, 23, 42, 0.08);
            }

            .auth-form-container {
                max-width: 480px;
                background-color: var(--surface-white);
                border: 1px solid var(--border-subtle);
                border-radius: 16px;
                padding: 1.75rem 1.5rem;
                box-shadow: 0 4px 16px rgba(15, 23, 42, 0.04);
            }

            .auth-title {
                font-size: 1.45rem;
            }

            .mobile-copyright {
                display: block;
                margin-top: 1.5rem;
                font-size: 0.75rem;
                color: var(--ink-500);
                text-align: center;
            }
        }
    </style>
</head>
<body>
    @php
        $hasBanners = isset($banners) && $banners->count() > 0;
        $hasMultipleBanners = $hasBanners && $banners->count() > 1;
    @endphp

    <div class="auth-shell">
        <!-- LEFT PANEL: Brand Context & School/Promo Banner (Desktop) -->
        <aside class="auth-showcase">
            <div class="showcase-top">
                <a href="{{ route('home') }}" class="brand-lockup">
                    <span class="brand-logo-tile">
                        <img src="{{ asset('images/logo-arjuna-one.png') }}" alt="Logo Arjuna One">
                    </span>
                    <div>
                        <div class="brand-name">Arjuna One</div>
                        <div class="brand-sub">Sistem Absensi Sekolah</div>
                    </div>
                </a>

                <a href="{{ route('home') }}" class="showcase-home-link">
                    <i class="bi bi-arrow-left"></i>
                    <span>Beranda</span>
                </a>
            </div>

            <div class="showcase-body">
                @if($hasBanners)
                    <div id="loginBannerCarouselDesktop" class="carousel slide banner-stage" data-bs-ride="carousel" data-bs-interval="6000">
                        @if($hasMultipleBanners)
                            <div class="carousel-indicators">
                                @foreach($banners as $index => $banner)
                                    <button
                                        type="button"
                                        data-bs-target="#loginBannerCarouselDesktop"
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
                                        <a href="{{ $banner->link }}" target="_blank" rel="noopener noreferrer" class="banner-link-wrap">
                                            <img
                                                src="{{ asset('storage/' . $banner->image_path) }}"
                                                alt="{{ $banner->title ?? 'Informasi Sekolah' }}"
                                                class="banner-media"
                                            >
                                            <div class="banner-meta-bar">
                                                <span class="banner-meta-title">{{ $banner->title ?: 'Informasi & Pengumuman' }}</span>
                                                <span class="banner-meta-cta">
                                                    Buka Tautan <i class="bi bi-arrow-up-right"></i>
                                                </span>
                                            </div>
                                        </a>
                                    @else
                                        <img
                                            src="{{ asset('storage/' . $banner->image_path) }}"
                                            alt="{{ $banner->title ?? 'Informasi Sekolah' }}"
                                            class="banner-media"
                                        >
                                        @if($banner->title)
                                            <div class="banner-meta-bar">
                                                <span class="banner-meta-title">{{ $banner->title }}</span>
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        @if($hasMultipleBanners)
                            <button class="carousel-control-prev" type="button" data-bs-target="#loginBannerCarouselDesktop" data-bs-slide="prev" aria-label="Banner sebelumnya">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#loginBannerCarouselDesktop" data-bs-slide="next" aria-label="Banner berikutnya">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            </button>
                        @endif
                    </div>
                @endif

                <h2 class="showcase-headline">Presensi sekolah yang tertib, cepat, dan tercatat rapi.</h2>
                <p class="showcase-lead">
                    Kelola kehadiran gerbang, absensi jam pelajaran, validasi izin siswa, hingga rekap laporan dalam satu sistem terpadu.
                </p>

                <div class="capability-list">
                    <div class="capability-item">
                        <div class="capability-head">
                            <i class="bi bi-qr-code-scan"></i>
                            <span>Scan Gerbang</span>
                        </div>
                        <p class="capability-desc">Pencatatan kehadiran masuk dan pulang siswa secara instan.</p>
                    </div>
                    <div class="capability-item">
                        <div class="capability-head">
                            <i class="bi bi-clipboard-check"></i>
                            <span>Absensi Kelas</span>
                        </div>
                        <p class="capability-desc">Pemantauan kehadiran per mata pelajaran langsung oleh guru.</p>
                    </div>
                    <div class="capability-item">
                        <div class="capability-head">
                            <i class="bi bi-file-earmark-bar-graph"></i>
                            <span>Rekap & Evaluasi</span>
                        </div>
                        <p class="capability-desc">Laporan periodik, analitik kedisiplinan, dan tindak lanjut BK.</p>
                    </div>
                </div>
            </div>

            <div class="showcase-footer">
                <span>&copy; {{ date('Y') }} Arjuna Production Group</span>
                <a href="{{ route('portal.izin.index') }}">Portal Izin Siswa</a>
            </div>
        </aside>

        <!-- RIGHT PANEL: Login Form -->
        <main class="auth-main">
            <!-- Mobile Header -->
            <header class="mobile-topbar">
                <a href="{{ route('home') }}" class="mobile-brand">
                    <img src="{{ asset('images/logo-arjuna-one.png') }}" alt="Logo Arjuna One">
                    <div>
                        <div class="mobile-brand-name">Arjuna One</div>
                        <div class="mobile-brand-sub">Sistem Absensi Sekolah</div>
                    </div>
                </a>
                <a href="{{ route('home') }}" class="mobile-home-link">
                    <i class="bi bi-arrow-left"></i>
                    <span>Beranda</span>
                </a>
            </header>

            <!-- Mobile Banner (Shown only on < 992px) -->
            @if($hasBanners)
                <div class="mobile-banner-wrap">
                    <div id="loginBannerCarouselMobile" class="carousel slide banner-stage" data-bs-ride="carousel" data-bs-interval="6000">
                        @if($hasMultipleBanners)
                            <div class="carousel-indicators">
                                @foreach($banners as $index => $banner)
                                    <button
                                        type="button"
                                        data-bs-target="#loginBannerCarouselMobile"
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
                                        <a href="{{ $banner->link }}" target="_blank" rel="noopener noreferrer" class="banner-link-wrap">
                                            <img
                                                src="{{ asset('storage/' . $banner->image_path) }}"
                                                alt="{{ $banner->title ?? 'Informasi Sekolah' }}"
                                                class="banner-media"
                                            >
                                        </a>
                                    @else
                                        <img
                                            src="{{ asset('storage/' . $banner->image_path) }}"
                                            alt="{{ $banner->title ?? 'Informasi Sekolah' }}"
                                            class="banner-media"
                                        >
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <div class="auth-form-container">
                <div class="auth-kicker">Akses Pengguna</div>
                <h1 class="auth-title">Masuk ke akun Anda</h1>
                <p class="auth-subtitle">Gunakan email dan kata sandi yang terdaftar untuk mengakses dasbor sekolah.</p>

                @if(session('status'))
                    <div class="auth-alert auth-alert-success" role="status">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="auth-alert auth-alert-danger" role="alert">
                        <i class="bi bi-exclamation-circle-fill"></i>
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

                <div class="auth-divider"></div>

                <a href="{{ route('portal.izin.index') }}" class="portal-callout">
                    <div>
                        <span class="portal-callout-title">Portal Izin Siswa &amp; Orang Tua</span>
                        <span class="portal-callout-desc">Ajukan surat izin tanpa perlu login akun guru</span>
                    </div>
                    <i class="bi bi-chevron-right portal-callout-arrow" aria-hidden="true"></i>
                </a>
            </div>

            <div class="mobile-copyright">&copy; {{ date('Y') }} Arjuna Production Group</div>
        </main>
    </div>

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
