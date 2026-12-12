<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Perizinan Siswa</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo-arjuna-one.png') }}?v=3">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/logo-arjuna-one.png') }}?v=3">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=3">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-arjuna-one.png') }}?v=3">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f3f4f6; display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 16px; margin: 0; overflow-x: hidden; }
        .portal-card { max-width: 450px; width: 100%; padding: 1.75rem; background: #fff; border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 8px 20px -6px rgba(15,23,42,0.08); }
        .nav-pills .nav-link { color: #475569; font-weight: 600; border-radius: 8px; min-height: 44px; }
        .nav-pills .nav-link.active { background-color: #2563EB; color: #fff; }
        .form-control, .btn { min-height: 44px; }
        #reader { width: 100%; border-radius: 8px; overflow: hidden; border: none !important; }
        #reader video { width: 100% !important; border-radius: 8px; object-fit: cover; transform: scaleX(-1); }
        @media (max-width: 480px) {
            .portal-card { padding: 1.25rem; }
        }
    </style>
</head>
<body>
    <div class="portal-card">
        <div class="text-center mb-4">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" style="max-height: 60px; margin-bottom: 1rem;">
            <h5 class="fw-bold text-dark mb-1">Portal Kehadiran Siswa</h5>
            <p class="text-muted small">Layanan permohonan Sakit & Izin secara daring.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success small py-2"><x-icon name="check-circle" :size="16" class="me-1" /> {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger small py-2"><x-icon name="alert-triangle" :size="16" class="me-1" /> {{ session('error') }}</div>
        @endif

        <ul class="nav nav-pills nav-fill mb-4 p-1 bg-light rounded" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="pills-scan-tab" data-bs-toggle="pill" data-bs-target="#pills-scan" type="button" role="tab">Scan</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="pills-manual-tab" data-bs-toggle="pill" data-bs-target="#pills-manual" type="button" role="tab">Ketik</button>
            </li>
        </ul>

        <div class="tab-content" id="pills-tabContent">
            
            <div class="tab-pane fade show active" id="pills-scan" role="tabpanel">
                <div class="text-center mb-3">
                    <p class="small text-muted mb-2">Arahkan kamera ke QR Code pada ID Card Siswa.</p>
                    <div id="reader"></div>
                    <button id="start-scan-btn" class="btn btn-outline-primary w-100 fw-bold mt-3">Aktifkan</button>
                    <button id="stop-scan-btn" class="btn btn-outline-danger w-100 fw-bold mt-3 d-none">Hentikan</button>
                </div>
                
                <form action="{{ route('portal.izin.search') }}" method="POST" id="scan-form">
                    @csrf
                    <input type="hidden" name="identifier" id="scan-identifier">
                </form>
            </div>

            <div class="tab-pane fade" id="pills-manual" role="tabpanel">
                <form action="{{ route('portal.izin.search') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label text-dark fw-semibold small">Nomor Induk Siswa (NIS)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><x-icon name="id-card" :size="18" class="text-muted" /></span>
                            <input type="text" class="form-control border-start-0" name="identifier" required placeholder="Contoh: 101234">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2 shadow-sm">Lanjutkan</button>
                </form>
            </div>
            
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>
    
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const html5QrCode = new Html5Qrcode("reader");
            const startBtn = document.getElementById('start-scan-btn');
            const stopBtn = document.getElementById('stop-scan-btn');
            const scanForm = document.getElementById('scan-form');
            const scanIdentifier = document.getElementById('scan-identifier');

            function playBeep() {
                try {
                    const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                    const oscillator = audioCtx.createOscillator();
                    const gainNode = audioCtx.createGain();

                    oscillator.connect(gainNode);
                    gainNode.connect(audioCtx.destination);

                    oscillator.type = 'sine';
                    oscillator.frequency.value = 800;
                    gainNode.gain.setValueAtTime(1, audioCtx.currentTime);
                    gainNode.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.1);
                    oscillator.start(audioCtx.currentTime);
                    oscillator.stop(audioCtx.currentTime + 0.1);
                } catch (e) {
                    console.log('Audio error:', e);
                }
            }

            function onScanSuccess(decodedText, decodedResult) {
                playBeep();
                // Hentikan pemindaian jika berhasil
                html5QrCode.stop().then((ignore) => {
                    // Masukkan kode QR ke dalam form tersembunyi dan otomatis kirim
                    scanIdentifier.value = decodedText;
                    setTimeout(() => {
                        scanForm.submit();
                    }, 200); // Jeda agar bunyi selesai
                }).catch((err) => {
                    console.log(err);
                });
            }

            function onScanFailure(error) {
                // Diabaikan, scanner akan terus mencoba membaca
            }

            startBtn.addEventListener('click', function() {
                startBtn.classList.add('d-none');
                stopBtn.classList.remove('d-none');
                
                // Gunakan kamera belakang (environment) secara default
                html5QrCode.start(
                    { facingMode: "environment" }, 
                    {
                        fps: 10,
                        qrbox: function(viewfinderWidth, viewfinderHeight) {
                            const size = Math.max(160, Math.min(240, Math.floor(Math.min(viewfinderWidth, viewfinderHeight) * 0.72)));
                            return { width: size, height: size };
                        }
                    },
                    onScanSuccess,
                    onScanFailure
                ).catch((err) => {
                    alert("Kamera tidak dapat diakses. Pastikan Anda memberikan izin akses kamera.");
                    startBtn.classList.remove('d-none');
                    stopBtn.classList.add('d-none');
                });
            });

            stopBtn.addEventListener('click', function() {
                html5QrCode.stop().then((ignore) => {
                    startBtn.classList.remove('d-none');
                    stopBtn.classList.add('d-none');
                }).catch((err) => {
                    console.log(err);
                });
            });

            // Hentikan kamera jika berpindah ke Tab Ketik NIS
            const manualTab = document.getElementById('pills-manual-tab');
            manualTab.addEventListener('shown.bs.tab', function () {
                if (html5QrCode.isScanning) {
                    html5QrCode.stop().then((ignore) => {
                        startBtn.classList.remove('d-none');
                        stopBtn.classList.add('d-none');
                    });
                }
            });
        });
    </script>
</body>
</html>