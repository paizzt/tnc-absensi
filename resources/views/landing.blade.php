<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Arjuna Production Group</title>
    <meta name="description" content="Arjuna Production Group - Sistem Absensi Digital Terintegrasi dan Layanan Bordir Sablon Printing Profesional.">
    <meta name="google-site-verification" content="KN0Iue_9chxUOviNG26SFY_KV8IMQwD8I_odqnz32JY" />
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo-arjuna-one.png') }}?v=3">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/logo-arjuna-one.png') }}?v=3">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=3">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-arjuna-one.png') }}?v=3">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            position: relative;
            overflow-x: hidden;
        }

        /* Latar Belakang Solid */
        .bg-pattern {
            display: none;
        }

        /* Hero Section */
        .hero-section {
            padding: 2.5rem 1rem 1.75rem;
            text-align: center;
        }

        .logo-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            gap: 1rem 1.75rem;
            margin-bottom: 1.5rem;
        }

        .logo-container img {
            max-height: 76px;
            max-width: 100%;
            width: auto;
            object-fit: contain;
        }

        .hero-title {
            font-weight: 800;
            font-size: 2.2rem;
            letter-spacing: 1px;
            margin-bottom: 0.2rem;
            color: #0f172a;
            text-transform: uppercase;
        }

        .hero-subtitle {
            font-weight: 700;
            font-size: 1.1rem;
            color: #334155;
            margin-bottom: 2.5rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Card Menu Styling (Warna Solid, Tanpa Gradasi) */
        .menu-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background-color: #2563EB;
            border-radius: 16px;
            padding: 2rem 1.5rem;
            text-decoration: none;
            color: white;
            transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
            height: 100%;
            border: 1px solid #1D4ED8;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
        }

        .menu-card:hover {
            background-color: #1D4ED8;
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.14);
            color: white;
        }

        .menu-card-maroon {
            background-color: #991B1B;
            border: 1px solid #7F1D1D;
        }

        .menu-card.menu-card-maroon:hover {
            background-color: #7F1D1D;
        }

        .menu-icon {
            margin-bottom: 1rem;
        }

        .menu-title {
            font-weight: 700;
            font-size: 1.15rem;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-align: center;
        }

        .menu-desc {
            font-size: 0.8rem;
            opacity: 0.8;
            font-weight: 300;
            text-align: center;
        }

        .footer {
            margin-top: auto;
            padding: 1.25rem 1rem;
            text-align: center;
            color: #475569;
            font-size: 0.85rem;
            background: rgba(255, 255, 255, 0.9);
            border-top: 1px solid #e2e8f0;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background-color: #2563EB;
            color: white;
            text-decoration: none;
            transition: transform 0.2s, background-color 0.2s;
        }

        .social-icons a:hover {
            transform: scale(1.06);
            background-color: #1d4ed8;
            color: white;
        }
        
        @media (max-width: 768px) {
            .hero-section { padding: 1.75rem 0.5rem 1.25rem; }
            .hero-title { font-size: 1.55rem; }
            .hero-subtitle { font-size: 0.9rem; margin-bottom: 1.5rem; }
            .logo-container { gap: 0.85rem 1.25rem; }
            .logo-container img { max-height: 52px; }
            .menu-card { padding: 1.4rem 1rem; }
        }
    </style>
</head>
<body>

    <div class="bg-pattern"></div>

    <div class="container flex-grow-1 d-flex flex-column">
        
        <div class="hero-section">
            <div class="logo-container">
                <img src="{{ asset('images/logo-ajr.png') }}" alt="AJR Logo">
                <img src="{{ asset('images/logo-ragiragi.png') }}" alt="Ragi Ragi Logo">
                <img src="{{ asset('images/logo-arjuna-one.png') }}" alt="Arjuna One Logo">
            </div>
            <h1 class="hero-title">Arjuna Production Group</h1>
            <p class="hero-subtitle">Inovasi - Kreatifitas - Kreadibilitas</p>
        </div>

        <div class="row justify-content-center g-3 g-md-4 mx-auto mb-5" style="max-width: 900px; width: 100%;">
            
            <!-- Menu 1 -->
            <div class="col-12 col-sm-6 col-lg-3">
                <a href="https://arjunaproductionsgruphome1.odoo.com/" target="_blank" class="menu-card">
                    <x-icon name="globe" :size="44" class="menu-icon" />
                    <h3 class="menu-title">Arjuna Group</h3>
                    <span class="menu-desc">website resmi</span>
                </a>
            </div>

            <!-- Menu 2 -->
            <div class="col-12 col-sm-6 col-lg-3">
                <a href="https://arjuna-productions-grup.odoo.com/" target="_blank" class="menu-card menu-card-maroon">
                    <x-icon name="printer" :size="44" class="menu-icon" />
                    <h3 class="menu-title">Ragi Ragi ID</h3>
                    <span class="menu-desc">bordir-sablon-printing</span>
                </a>
            </div>

            <!-- Menu Login -->
            <div class="col-12 col-sm-6 col-lg-3">
                <a href="{{ route('login') }}" class="menu-card">
                    <x-icon name="dashboard" :size="44" class="menu-icon" />
                    <h3 class="menu-title">Login App</h3>
                    <span class="menu-desc">Akses Sistem Absensi</span>
                </a>
            </div>

            <!-- Menu Izin -->
            <div class="col-12 col-sm-6 col-lg-3">
                <a href="{{ route('portal.izin.index') }}" class="menu-card">
                    <x-icon name="document" :size="44" class="menu-icon" />
                    <h3 class="menu-title">Izin Siswa</h3>
                    <span class="menu-desc">Formulir Pengajuan Izin</span>
                </a>
            </div>

        </div>
    </div>

    <footer class="footer">
        <div class="social-icons mb-2">
            <a href="https://www.instagram.com/ragiragi.id?igsh=bTg2aTByM2N3OHUy&utm_source=qr" target="_blank" aria-label="Instagram"><x-icon name="instagram" :size="16" /></a>
            <a href="https://www.tiktok.com/@ragiragiid?_r=1&_t=ZS-95VH5lpzaki" target="_blank" aria-label="TikTok"><x-icon name="tiktok" :size="16" /></a>
            <a href="#" target="_blank" aria-label="YouTube"><x-icon name="youtube" :size="16" /></a>
            <a href="https://share.google/Kg3ENq9M9Ej9RHVdb" target="_blank" title="Lokasi Kami" aria-label="Lokasi Kami"><x-icon name="map-pin" :size="16" /></a>
        </div>
        &copy; {{ date('Y') }} Arjuna Production Group. All rights reserved.
    </footer>

</body>
</html>
