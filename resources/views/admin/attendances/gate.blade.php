@extends('layouts.app')

@section('title', 'Scan Gerbang (Kamera)')

@section('content')
<style>
    #reader video {
        width: 100% !important;
        transform: scaleX(-1);
    }

    .gate-mode-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 0.45rem;
    }

    .gate-mode-grid .btn {
        min-height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.35rem;
        padding: 0.45rem 0.5rem;
        border-radius: 8px !important;
        white-space: nowrap;
    }

    .gate-student-photo {
        width: 140px;
        height: 140px;
        object-fit: cover;
    }

    @media (max-width: 575.98px) {
        .gate-mode-grid {
            grid-template-columns: 1fr;
        }

        .gate-student-photo {
            width: 110px;
            height: 110px;
        }
    }
</style>
<div class="container-fluid p-0">
    <div class="row g-3 g-lg-4 align-items-stretch">
        
        <div class="col-12 col-lg-5">
            <div class="d-flex flex-column bg-white rounded-4 shadow-sm p-3 p-md-4 border h-100">
                <div class="text-center mb-3">
                    <h5 class="fw-bold mb-1" style="color: var(--primary);">KAMERA PEMINDAI</h5>
                    <p class="text-neutral small mb-0">Arahkan QR Code Siswa ke kotak kamera atau gunakan barcode scanner</p>
                </div>

                <!-- Mode Scanner -->
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted mb-1 text-uppercase">Pilih Mode Scan:</label>
                    <div class="gate-mode-grid" role="group" id="scan_mode_group" aria-label="Pilih mode pemindaian">
                        <input type="radio" class="btn-check" name="scan_mode" id="mode_auto" value="auto" checked>
                        <label class="btn btn-outline-primary btn-sm fw-semibold" for="mode_auto">
                            <x-icon name="swap" :size="16" /> <span>Otomatis</span>
                        </label>
                        
                        <input type="radio" class="btn-check" name="scan_mode" id="mode_exit" value="exit">
                        <label class="btn btn-outline-warning btn-sm fw-semibold" for="mode_exit">
                            <x-icon name="door" :size="16" /> <span>Izin Keluar</span>
                        </label>

                        <input type="radio" class="btn-check" name="scan_mode" id="mode_return" value="return">
                        <label class="btn btn-outline-success btn-sm fw-semibold" for="mode_return">
                            <x-icon name="login-return" :size="16" /> <span>Kembali</span>
                        </label>
                    </div>
                    <div class="form-text small mt-1 text-muted" id="mode_help_text">
                        Mode Otomatis mencatat absen masuk di pagi hari, konfirmasi izin jika ada, dan absen pulang.
                    </div>
                </div>
                
                <div id="reader" class="w-100 rounded-3 overflow-hidden border border-2 border-primary border-opacity-25 shadow-inner mb-3" style="background-color: #000;"></div>
                
                <div id="scan_status" class="alert w-100 text-center d-none fw-medium" role="alert"></div>
                
                <div class="mt-auto pt-3 border-top text-center">
                    <p class="text-muted small mb-2">Gunakan kamera belakang untuk HP, Webcam untuk Laptop, atau Barcode Scanner USB.</p>
                    <button id="swapCamera" class="btn btn-light border text-primary px-4 fw-semibold">Tukar Kamera</button>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="d-flex flex-column justify-content-center bg-white rounded-4 shadow-sm p-4 p-lg-5 border h-100">
                <div class="text-center" id="result_area">
                    <div class="mb-3 mb-md-4 position-relative d-inline-block">
                        <img src="https://ui-avatars.com/api/?name=Siswa&background=f3f4f6&color=6B7280&size=150" id="student_photo" class="rounded-circle border shadow-sm gate-student-photo" alt="Foto Siswa">
                        
                        <div id="success_badge" class="position-absolute bottom-0 end-0 bg-success rounded-circle border border-white border-4 d-none" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                            <span class="text-white fw-bold fs-5"><x-icon name="check" :size="20" /></span>
                        </div>
                    </div>
                    
                    <h2 class="fw-bold mb-1" id="res_name">-</h2>
                    <h6 class="text-neutral mb-3 mb-md-4" id="res_nis">Menunggu pindaian...</h6>
                    
                    <div class="p-3 rounded-3" id="res_box" style="background-color: #f8f9fa;">
                        <h4 class="fw-bold mb-0 fs-5 fs-md-4" id="res_msg" style="color: #475569;">Siap memindai kehadiran</h4>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        $('input[name="scan_mode"]').change(function() {
            let val = $(this).val();
            if (val === 'auto') {
                $('#mode_help_text').text('Mode Otomatis mencatat absen masuk di pagi hari, konfirmasi izin jika ada, dan absen pulang.');
            } else if (val === 'exit') {
                $('#mode_help_text').html('<strong class="text-warning">Mode Izin Keluar Aktif:</strong> Pindaian hanya mencatat izin keluar sementara dan TIDAK mencatat absen pulang.');
            } else if (val === 'return') {
                $('#mode_help_text').html('<strong class="text-success">Mode Kembali Aktif:</strong> Pindaian mencatat siswa telah kembali masuk ke sekolah dari izin keluar.');
            }
        });

        function playBeep(type = 'success') {
            try {
                const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                const oscillator = audioCtx.createOscillator();
                const gainNode = audioCtx.createGain();

                oscillator.connect(gainNode);
                gainNode.connect(audioCtx.destination);

                if (type === 'success') {
                    oscillator.type = 'sine';
                    oscillator.frequency.value = 800; // Nada tinggi
                    gainNode.gain.setValueAtTime(1, audioCtx.currentTime);
                    gainNode.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.1);
                    oscillator.start(audioCtx.currentTime);
                    oscillator.stop(audioCtx.currentTime + 0.1);
                } else {
                    oscillator.type = 'square';
                    oscillator.frequency.value = 300; // Nada rendah
                    gainNode.gain.setValueAtTime(1, audioCtx.currentTime);
                    gainNode.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.3);
                    oscillator.start(audioCtx.currentTime);
                    oscillator.stop(audioCtx.currentTime + 0.3);
                }
            } catch (e) {
                console.log('Audio error:', e);
            }
        }

        let html5QrCode = new Html5Qrcode("reader");
        let isProcessing = false; // Mencegah proses ganda bersamaan
        let currentFacingMode = "environment"; // Default: Kamera Belakang
        let lastScannedText = "";
        let lastScannedTime = 0;

        // Konfigurasi visual kamera
        const config = { 
            fps: 10, 
            qrbox: function(viewfinderWidth, viewfinderHeight) {
                const size = Math.max(160, Math.min(250, Math.floor(Math.min(viewfinderWidth, viewfinderHeight) * 0.72)));
                return { width: size, height: size };
            },
            aspectRatio: 1.0
        };

        // Fungsi ketika QR/Barcode berhasil terbaca
        function onScanSuccess(decodedText, decodedResult) {
            const nowTime = Date.now();
            if (isProcessing) return; // Abaikan jika server masih sibuk

            // Anti double-scan (jeda minimal 4 detik untuk barcode/QR yang persis sama)
            if (decodedText === lastScannedText && (nowTime - lastScannedTime < 4000)) {
                return;
            }

            isProcessing = true;
            lastScannedText = decodedText;
            lastScannedTime = nowTime;

            try {
                html5QrCode.pause(); // Hentikan kamera sejenak (Freeze)
            } catch(e) {}
            
            $('#scan_status').addClass('d-none').removeClass('alert-success alert-danger alert-warning');
            $('#res_msg').text('Memproses data...').css('color', '#F59E0B');

            let currentMode = $('input[name="scan_mode"]:checked').val() || 'auto';
            
            // Tembakkan ke server via AJAX
            $.ajax({
                url: "{{ route('admin.attendances.scan_process') }}",
                type: 'POST',
                data: { 
                    qr_code: decodedText,
                    mode: currentMode
                },
                success: function(response) {
                    let sName = response.student_name || (response.student ? response.student.name : '-');
                    let sNis = response.student_nis || (response.student ? response.student.nis : '-');
                    let sClass = response.classroom || (response.student && response.student.classroom ? response.student.classroom.name : '-');

                    $('#res_name').text(sName).css('color', '#111827');
                    $('#res_nis').text(sNis + ' | ' + sClass);
                    $('#res_msg').text(response.message).css('color', '#16A34A');
                    $('#res_box').css('background-color', '#dcfce7'); // Hijau soft
                    $('#student_photo').attr('src', 'https://ui-avatars.com/api/?name=' + encodeURIComponent(sName) + '&background=ffffff&color=16A34A&size=150');
                    $('#success_badge').removeClass('d-none');
                    
                    $('#scan_status').text(response.message).addClass('alert-success').removeClass('d-none');
                    
                    playBeep('success');
                    resumeScanner();
                },
                error: function(xhr) {
                    let errMsg = xhr.responseJSON ? xhr.responseJSON.message : 'Terjadi kesalahan sistem.';
                    let sName = (xhr.responseJSON && xhr.responseJSON.student_name) ? xhr.responseJSON.student_name : 'GAGAL';
                    let sNis = (xhr.responseJSON && xhr.responseJSON.student_nis) ? xhr.responseJSON.student_nis : '-';
                    
                    $('#res_name').text(sName).css('color', '#DC2626');
                    $('#res_nis').text(sNis);
                    $('#res_msg').text(errMsg).css('color', '#DC2626');
                    $('#res_box').css('background-color', '#fee2e2'); // Merah soft
                    $('#student_photo').attr('src', 'https://ui-avatars.com/api/?name=X&background=ffffff&color=DC2626&size=150');
                    $('#success_badge').addClass('d-none');

                    $('#scan_status').text(errMsg).addClass('alert-danger').removeClass('d-none');
                    
                    playBeep('error');
                    resumeScanner();
                }
            });
        }

        function resumeScanner() {
            setTimeout(function() {
                // Kembalikan tampilan ke normal dan lanjutkan scan setelah jeda 2 detik
                $('#success_badge').addClass('d-none');
                $('#res_box').css('background-color', '#f8f9fa');
                isProcessing = false;
                try {
                    html5QrCode.resume();
                } catch(e) {}
            }, 2000); 
        }

        // Dukungan Hardware Barcode Scanner USB (Keyboard Input)
        let barcodeBuffer = "";
        let barcodeTimer = null;
        $(document).on('keydown', function(e) {
            if ($(e.target).is('input:not([type="radio"]), textarea, select')) return;
            
            if (e.key === 'Enter') {
                if (barcodeBuffer.trim().length >= 3) {
                    onScanSuccess(barcodeBuffer.trim());
                }
                barcodeBuffer = "";
            } else if (e.key && e.key.length === 1) {
                barcodeBuffer += e.key;
                clearTimeout(barcodeTimer);
                barcodeTimer = setTimeout(function() {
                    barcodeBuffer = "";
                }, 400);
            }
        });

        // Fungsi menyalakan kamera
        function startCamera(facingMode) {
            html5QrCode.start(
                { facingMode: facingMode }, 
                config, 
                onScanSuccess
            ).catch(err => {
                $('#scan_status').text('Gagal mengakses kamera. Jika menggunakan Barcode Scanner USB, arahkan dan tembak barcode langsung.').addClass('alert-warning d-block');
            });
        }

        // Mulai kamera saat halaman dimuat
        startCamera(currentFacingMode);

        // Tombol tukar kamera (Depan/Belakang)
        $('#swapCamera').click(function() {
            html5QrCode.stop().then(ignore => {
                currentFacingMode = (currentFacingMode === "environment") ? "user" : "environment";
                startCamera(currentFacingMode);
            }).catch(err => {
                console.log("Error stopping camera", err);
            });
        });
    });
</script>
@endsection