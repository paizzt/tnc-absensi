<?php

namespace App\Http\Controllers;

use App\Models\ClassAttendance;
use App\Models\Classroom;
use App\Models\GateAttendance;
use App\Models\PermissionRequest;
use App\Models\Schedule;
use App\Models\School;
use App\Models\Student;
use App\Models\StudentExit;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $now = Carbon::now();
        $today = $now->toDateString();

        $hour = (int) $now->format('G');
        if ($hour >= 4 && $hour < 11) {
            $greeting = 'Selamat pagi';
        } elseif ($hour >= 11 && $hour < 15) {
            $greeting = 'Selamat siang';
        } elseif ($hour >= 15 && $hour < 18) {
            $greeting = 'Selamat sore';
        } else {
            $greeting = 'Selamat malam';
        }

        $dayMap = [
            'monday' => 'Senin',
            'tuesday' => 'Selasa',
            'wednesday' => 'Rabu',
            'thursday' => 'Kamis',
            'friday' => 'Jumat',
            'saturday' => 'Sabtu',
            'sunday' => 'Minggu',
        ];
        $todayDayName = $dayMap[strtolower($now->format('l'))] ?? 'Senin';

        $isSuperAdmin = $user->hasRole('Super Admin');
        $scopeSchoolId = $isSuperAdmin ? null : $user->school_id;
        $scopeLabel = $isSuperAdmin
            ? 'Seluruh Sekolah'
            : ($user->school ? $user->school->name : 'Sekolah belum ditugaskan');

        $isWaliKelas = false;
        $canManageSchoolSchedules = $isSuperAdmin || $user->hasRole('Guru BK');
        $statsError = null;
        $schoolCount = 0;
        $totalStudents = 0;
        $gateSummary = [
            'hadir' => 0,
            'terlambat' => 0,
            'izin_sakit' => 0,
            'tidak_hadir' => 0,
            'recorded' => 0,
            'unrecorded' => 0,
            'present_total' => 0,
            'attendance_rate' => null,
        ];
        $pendingPermissionsCount = 0;
        $activeExitsCount = 0;
        $recentScans = collect();
        $todaySchedules = collect();
        $recordedScheduleIds = [];

        try {
            GateAttendance::closeUnclosedPreviousDays($scopeSchoolId);

            $homeroomClassroomIds = Classroom::where('teacher_id', $user->id)
                ->when($scopeSchoolId, fn ($q) => $q->where('school_id', $scopeSchoolId))
                ->pluck('id');
            $isWaliKelas = $homeroomClassroomIds->isNotEmpty();
            $canManageSchoolSchedules = $isSuperAdmin || $isWaliKelas || $user->hasRole('Guru BK');

            if ($isSuperAdmin) {
                $schoolCount = School::count();
            }

            if ($isSuperAdmin || $scopeSchoolId) {
                $studentQuery = Student::where('is_active', true);
                if ($scopeSchoolId) {
                    $studentQuery->where('school_id', $scopeSchoolId);
                }
                $totalStudents = $studentQuery->count();

                $gateQuery = GateAttendance::where('date', $today);
                if ($scopeSchoolId) {
                    $gateQuery->where('school_id', $scopeSchoolId);
                }
                $statusCounts = $gateQuery
                    ->select('status', DB::raw('count(*) as total'))
                    ->groupBy('status')
                    ->pluck('total', 'status');

                $hadir = (int) ($statusCounts['Hadir'] ?? 0);
                $terlambat = (int) ($statusCounts['Terlambat'] ?? 0);
                $izinSakit = (int) ($statusCounts['Izin'] ?? 0) + (int) ($statusCounts['Sakit'] ?? 0);
                $tidakHadir = (int) ($statusCounts['Bolos'] ?? 0) + (int) ($statusCounts['Alpha'] ?? 0);
                $recorded = $hadir + $terlambat + $izinSakit + $tidakHadir;
                $presentTotal = $hadir + $terlambat;

                $gateSummary = [
                    'hadir' => $hadir,
                    'terlambat' => $terlambat,
                    'izin_sakit' => $izinSakit,
                    'tidak_hadir' => $tidakHadir,
                    'recorded' => $recorded,
                    'unrecorded' => max(0, $totalStudents - $recorded),
                    'present_total' => $presentTotal,
                    'attendance_rate' => $totalStudents > 0
                        ? round(($presentTotal / $totalStudents) * 100, 1)
                        : null,
                ];

                $permQuery = PermissionRequest::where('status', 'Menunggu');
                if ($scopeSchoolId) {
                    $permQuery->where('school_id', $scopeSchoolId);
                }
                if (!$isSuperAdmin && !$user->hasAnyRole(['Admin Sekolah', 'Kepala Sekolah', 'Guru BK']) && $isWaliKelas) {
                    $permQuery->whereHas('student', function ($q) use ($homeroomClassroomIds) {
                        $q->whereIn('classroom_id', $homeroomClassroomIds);
                    });
                }
                $pendingPermissionsCount = $permQuery->count();

                $exitQuery = StudentExit::whereDate('created_at', $today)
                    ->whereNull('scanned_in_at');
                if ($scopeSchoolId) {
                    $exitQuery->whereHas('student', function ($q) use ($scopeSchoolId) {
                        $q->where('school_id', $scopeSchoolId);
                    });
                }
                $activeExitsCount = $exitQuery->count();

                $recentScansQuery = GateAttendance::with(['student.classroom'])
                    ->where('date', $today)
                    ->orderByDesc('updated_at')
                    ->limit(6);
                if ($scopeSchoolId) {
                    $recentScansQuery->where('school_id', $scopeSchoolId);
                }
                $recentScans = $recentScansQuery->get();
            }

            if ($user->hasAnyRole(['Super Admin', 'Guru', 'Guru BK'])) {
                $scheduleQuery = Schedule::with(['classroom', 'subject', 'teacher'])
                    ->where('day_of_week', $todayDayName)
                    ->orderBy('start_time');

                if ($isSuperAdmin) {
                    // Super Admin dapat melihat seluruh jadwal lintas sekolah
                } elseif ($canManageSchoolSchedules) {
                    if ($scopeSchoolId) {
                        $scheduleQuery->where('school_id', $scopeSchoolId);
                    } else {
                        $scheduleQuery->whereRaw('1 = 0');
                    }
                } else {
                    $scheduleQuery->where('teacher_id', $user->id);
                }

                $todaySchedules = $scheduleQuery->limit(6)->get();

                if ($todaySchedules->isNotEmpty()) {
                    $recordedScheduleIds = ClassAttendance::where('date', $today)
                        ->whereIn('schedule_id', $todaySchedules->pluck('id'))
                        ->distinct()
                        ->pluck('schedule_id')
                        ->all();
                }
            }
        } catch (Throwable $e) {
            report($e);
            $statsError = 'Ringkasan kehadiran hari ini gagal dimuat dari database. Muat ulang halaman untuk mencoba lagi.';
        }

        return view('dashboard.index', compact(
            'greeting',
            'now',
            'todayDayName',
            'scopeLabel',
            'isSuperAdmin',
            'isWaliKelas',
            'canManageSchoolSchedules',
            'schoolCount',
            'totalStudents',
            'gateSummary',
            'pendingPermissionsCount',
            'activeExitsCount',
            'recentScans',
            'todaySchedules',
            'recordedScheduleIds',
            'statsError'
        ));
    }
}
