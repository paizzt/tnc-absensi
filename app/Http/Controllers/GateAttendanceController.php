<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\GateAttendance;
use App\Models\StudentExit;
use App\Models\SchoolSetting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use App\Mail\AttendanceNotificationMail;
use Carbon\Carbon;

class GateAttendanceController extends Controller
{
    public function index()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $schoolId = ($user && !$user->hasRole('Super Admin')) ? $user->school_id : null;
        GateAttendance::closeUnclosedPreviousDays($schoolId);

        return view('admin.attendances.gate');
    }

    public function scan(Request $request)
    {
        $request->validate(['qr_code' => 'required']);
        $student = Student::with('classroom')->where('qr_code_string', $request->qr_code)->first();

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'QR Code tidak dikenali dalam sistem.']);
        }

        // Pastikan absensi hari sebelumnya yang lupa/tidak absen pulang sudah ditutup
        // sebelum memproses absensi hari ini agar tidak bentrok saat absen masuk
        GateAttendance::closeUnclosedPreviousDays(null, $student->id);

        $now = Carbon::now();
        $today = $now->toDateString();
        $schoolSetting = SchoolSetting::where('school_id', $student->school_id)->first();
        
        // Default pengaturan waktu jika belum diatur
        $limitTimeIn = Carbon::parse($today . ' ' . ($schoolSetting ? $schoolSetting->time_late : '07:15:00'));
        $timeOutStart = Carbon::parse($today . ' ' . ($schoolSetting ? $schoolSetting->time_out : '15:00:00'));
        $mode = $request->input('mode', 'auto'); // 'auto', 'exit' (izin keluar), 'return' (kembali)

        $studentData = [
            'student' => $student,
            'student_name' => $student->name,
            'student_nis' => $student->nis,
            'classroom' => $student->classroom->name ?? '-',
        ];

        // ==========================================
        // KHUSUS MODE IZIN KELUAR SEMENTARA (DARI PIKET / MANUAL)
        // ==========================================
        if ($mode === 'exit') {
            $existingExit = StudentExit::where('student_id', $student->id)
                ->whereIn('status', ['Disetujui', 'Keluar'])
                ->whereDate('created_at', $today)
                ->first();

            if ($existingExit && $existingExit->status === 'Keluar') {
                return response()->json(array_merge([
                    'success' => true,
                    'message' => "Siswa {$student->name} sudah dalam status Izin Keluar.",
                ], $studentData));
            }

            if ($existingExit && $existingExit->status === 'Disetujui') {
                $existingExit->update([
                    'status' => 'Keluar',
                    'scanned_out_at' => $now
                ]);
            } else {
                $existingExit = StudentExit::create([
                    'student_id' => $student->id,
                    'approved_by' => \Illuminate\Support\Facades\Auth::id() ?: $student->school_id,
                    'reason' => $request->input('reason', 'Izin Keluar Sementara (Piket)'),
                    'valid_until' => $now->copy()->addMinutes(60),
                    'scanned_out_at' => $now,
                    'status' => 'Keluar'
                ]);
            }

            // Notifikasi WA
            $pesan = "*PEMBERITAHUAN IZIN KELUAR*\n\nAnanda *{$student->name}* telah keluar area sekolah pada pukul *" . $now->format('H:i') . "*.\n\nAlasan: {$existingExit->reason}\nBatas Izin: " . $existingExit->valid_until->format('H:i') . "\n\nMohon pantau aktivitas ananda.";
            $this->sendWhatsApp($student->parent_phone, $pesan, $schoolSetting->fonnte_token ?? null);

            return response()->json(array_merge([
                'success' => true,
                'message' => "Izin Keluar Sementara Dikonfirmasi ({$existingExit->reason})",
            ], $studentData));
        }

        // ==========================================
        // KHUSUS MODE KEMBALI DARI IZIN
        // ==========================================
        if ($mode === 'return') {
            $activeExit = StudentExit::where('student_id', $student->id)
                ->where('status', 'Keluar')
                ->whereDate('created_at', $today)
                ->first();

            if (!$activeExit) {
                // Cek apakah baru saja discan kembali (anti double-scan)
                $justReturned = StudentExit::where('student_id', $student->id)
                    ->whereDate('created_at', $today)
                    ->whereIn('status', ['Kembali', 'Terlambat'])
                    ->where('scanned_in_at', '>=', $now->copy()->subMinutes(5))
                    ->first();

                if ($justReturned) {
                    return response()->json(array_merge([
                        'success' => true,
                        'message' => "Siswa {$student->name} sudah tercatat kembali pada pukul " . Carbon::parse($justReturned->scanned_in_at)->format('H:i') . ". Pindaian berulang diabaikan.",
                    ], $studentData));
                }

                return response()->json(array_merge([
                    'success' => false,
                    'message' => "Tidak ada catatan izin keluar aktif yang sedang berlangsung untuk siswa ini.",
                ], $studentData), 422);
            }

            $statusAkhir = $now->greaterThan($activeExit->valid_until) ? 'Terlambat' : 'Kembali';
            $activeExit->update([
                'status' => $statusAkhir,
                'scanned_in_at' => $now
            ]);

            $pesan = "*PEMBERITAHUAN KEMBALI*\n\nAnanda *{$student->name}* telah kembali memasuki area sekolah pada pukul *" . $now->format('H:i') . "*.\n\nTerima kasih.";
            $this->sendWhatsApp($student->parent_phone, $pesan, $schoolSetting->fonnte_token ?? null);

            return response()->json(array_merge([
                'success' => true,
                'message' => "Siswa Kembali ke Sekolah ({$statusAkhir})",
            ], $studentData));
        }

        // ==========================================
        // MODE AUTO: 1. PENGECEKAN IZIN KELUAR SEMENTARA
        // ==========================================
        $activeExit = StudentExit::where('student_id', $student->id)
            ->whereIn('status', ['Disetujui', 'Keluar'])
            ->whereDate('created_at', $today)
            ->first();

        if ($activeExit) {
            if ($activeExit->status == 'Disetujui') {
                // Cek apakah izin ini adalah izin pulang penuh (Sampai Pulang Sekolah / valid_until >= 23:50)
                $isValidUntilEndOfDay = Carbon::parse($activeExit->valid_until)->format('H:i') >= '23:50';

                $activeExit->update([
                    'status' => 'Keluar', 
                    'scanned_out_at' => $now
                ]);

                // Hanya jika izin pulang sekolah penuh, catat absen pulang
                if ($isValidUntilEndOfDay) {
                    GateAttendance::updateOrCreate(
                        ['student_id' => $student->id, 'date' => $today],
                        ['school_id' => $student->school_id, 'scan_out' => $now->format('H:i:s')]
                    );
                }
                
                $pesan = "*PEMBERITAHUAN IZIN KELUAR*\n\nAnanda *{$student->name}* telah keluar area sekolah pada pukul *" . $now->format('H:i') . "*.\n\nAlasan: {$activeExit->reason}\nBatas Izin: " . $activeExit->valid_until->format('H:i') . "\n\nMohon pantau aktivitas ananda.";
                $this->sendWhatsApp($student->parent_phone, $pesan, $schoolSetting->fonnte_token ?? null);

                return response()->json(array_merge([
                    'success' => true, 
                    'message' => "Izin Keluar Dikonfirmasi ({$activeExit->reason})", 
                ], $studentData));

            } elseif ($activeExit->status == 'Keluar') {
                // Mencegah double scan saat keluar (misal kartu terbaca 2x berturut-turut dalam 15 detik)
                if ($activeExit->scanned_out_at && abs($now->diffInSeconds(Carbon::parse($activeExit->scanned_out_at))) < 15) {
                    return response()->json(array_merge([
                        'success' => true, 
                        'message' => "Izin keluar sudah tercatat pada pukul " . Carbon::parse($activeExit->scanned_out_at)->format('H:i:s') . ". Pindaian berulang diabaikan.", 
                    ], $studentData));
                }

                $statusAkhir = $now->greaterThan($activeExit->valid_until) ? 'Terlambat' : 'Kembali';
                
                $activeExit->update([
                    'status' => $statusAkhir, 
                    'scanned_in_at' => $now
                ]);
                
                $pesan = "*PEMBERITAHUAN KEMBALI*\n\nAnanda *{$student->name}* telah kembali memasuki area sekolah pada pukul *" . $now->format('H:i') . "*.\n\nTerima kasih.";
                $this->sendWhatsApp($student->parent_phone, $pesan, $schoolSetting->fonnte_token ?? null);

                return response()->json(array_merge([
                    'success' => true, 
                    'message' => "Siswa Kembali ke Sekolah ({$statusAkhir})", 
                ], $studentData));
            }
        }

        // ==========================================
        // ANTI DOUBLE-SCAN: CEK SISWA BARU KEMBALI DARI IZIN
        // ==========================================
        $recentExit = StudentExit::where('student_id', $student->id)
            ->whereDate('created_at', $today)
            ->whereIn('status', ['Kembali', 'Terlambat'])
            ->where('scanned_in_at', '>=', $now->copy()->subMinutes(5))
            ->first();

        if ($recentExit) {
            return response()->json(array_merge([
                'success' => true,
                'message' => "Siswa sudah tercatat kembali ke sekolah pada pukul " . Carbon::parse($recentExit->scanned_in_at)->format('H:i') . ". Pindaian berulang diabaikan.",
            ], $studentData));
        }

        // ==========================================
        // 2. ABSENSI REGULER (MASUK & PULANG)
        // ==========================================
        $attendance = GateAttendance::where('student_id', $student->id)
            ->where('date', $today)
            ->first();

        if (!$attendance) {
            // Proses Absen Masuk
            $status = $now->greaterThan($limitTimeIn) ? 'Terlambat' : 'Hadir';
            
            GateAttendance::create([
                'student_id' => $student->id,
                'school_id' => $student->school_id,
                'date' => $today,
                'scan_in' => $now->format('H:i:s'),
                'status' => $status
            ]);

            // Kirim Notifikasi WA jika fitur aktif
            if ($schoolSetting && $schoolSetting->notify_in) {
                $pesan = "*LAPORAN ABSENSI MASUK*\n\nAnanda *{$student->name}* telah melakukan absen masuk pada pukul *" . $now->format('H:i') . "*.\nStatus: {$status}\n\nTerima kasih.";
                $this->sendWhatsApp($student->parent_phone, $pesan, $schoolSetting->fonnte_token ?? null);
            }

            // Kirim Notifikasi Email jika fitur aktif & email ada
            if ($schoolSetting && $schoolSetting->notify_in_email && $student->parent_email) {
                try {
                    Mail::to($student->parent_email)->send(new AttendanceNotificationMail(
                        $student->name,
                        $now->format('H:i'),
                        $status,
                        'Masuk'
                    ));
                } catch (\Exception $e) {
                    // Abaikan jika gagal
                }
            }

            return response()->json(array_merge([
                'success' => true, 
                'message' => "Absen Masuk Berhasil ({$status})", 
            ], $studentData));

        } else {
            // Proses Absen Pulang
            if ($attendance->scan_out) {
                return response()->json(array_merge([
                    'success' => false, 
                    'message' => 'Siswa ini sudah melakukan absen pulang sebelumnya pada pukul ' . substr($attendance->scan_out, 0, 5) . '.',
                ], $studentData));
            }

            // ========================================================
            // ANTI DOUBLE-SCAN: Mencegah scan kedua kali langsung pulang
            // ========================================================
            if ($attendance->scan_in) {
                $scanInTime = Carbon::parse($attendance->date . ' ' . $attendance->scan_in);
                $diffMinutes = abs($now->diffInMinutes($scanInTime));

                if ($diffMinutes < 5) {
                    return response()->json(array_merge([
                        'success' => true,
                        'message' => "Siswa sudah tercatat absen masuk pada pukul " . $scanInTime->format('H:i') . ". Pindaian berulang diabaikan.",
                    ], $studentData));
                }
            }

            $attendance->update([
                'scan_out' => $now->format('H:i:s')
            ]);

            // Kirim Notifikasi WA jika fitur aktif
            if ($schoolSetting && $schoolSetting->notify_out) {
                $pesan = "*LAPORAN ABSENSI PULANG*\n\nAnanda *{$student->name}* telah melakukan absen pulang pada pukul *" . $now->format('H:i') . "*.\n\nSemoga selamat sampai tujuan.";
                $this->sendWhatsApp($student->parent_phone, $pesan, $schoolSetting->fonnte_token ?? null);
            }

            // Kirim Notifikasi Email jika fitur aktif & email ada
            if ($schoolSetting && $schoolSetting->notify_out_email && $student->parent_email) {
                try {
                    Mail::to($student->parent_email)->send(new AttendanceNotificationMail(
                        $student->name,
                        $now->format('H:i'),
                        'Pulang',
                        'Pulang',
                        'Semoga selamat sampai tujuan.'
                    ));
                } catch (\Exception $e) {
                    // Abaikan jika gagal
                }
            }

            return response()->json(array_merge([
                'success' => true, 
                'message' => 'Absen Pulang Berhasil', 
            ], $studentData));
        }
    }

    private function sendWhatsApp($phone, $message, $customToken = null)
    {
        // Pastikan Anda mengisi Token Fonnte yang aktif di pengaturan server Anda
        $token = $customToken ?: env('FONNTE_TOKEN', ''); 
        
        if (empty($token) || empty($phone)) {
            return false;
        }
        try {
            Http::withHeaders([
                'Authorization' => $token
            ])->post('https://api.fonnte.com/send', [
                'target' => $phone,
                'message' => $message,
                'countryCode' => '62',
            ]);
        } catch (\Exception $e) {
            // Gagal kirim diabaikan agar flow aplikasi tidak berhenti
        }
    }
}