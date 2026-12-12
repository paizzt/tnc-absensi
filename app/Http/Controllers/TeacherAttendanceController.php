<?php

namespace App\Http\Controllers;

use App\Models\ClassAttendance;
use App\Models\Classroom;
use App\Models\PermissionRequest;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherAttendanceController extends Controller
{
    private function isWaliKelas(User $user): bool
    {
        return Classroom::where('teacher_id', $user->id)
            ->when($user->school_id, fn ($query) => $query->where('school_id', $user->school_id))
            ->exists();
    }

    private function canManageSchoolSchedules(User $user): bool
    {
        return $user->hasRole('Guru BK') || $this->isWaliKelas($user);
    }

    private function canAccessSchedule(User $user, Schedule $schedule): bool
    {
        if ($user->hasRole('Super Admin')) {
            return true;
        }

        if ($this->canManageSchoolSchedules($user)) {
            return $user->school_id !== null && $schedule->school_id === $user->school_id;
        }

        return $schedule->teacher_id === $user->id;
    }

    public function index(Request $request)
    {
        $user = Auth::user();

        $hariInggris = strtolower(Carbon::now()->format('l'));
        $mapHari = [
            'monday' => 'Senin', 'tuesday' => 'Selasa', 'wednesday' => 'Rabu',
            'thursday' => 'Kamis', 'friday' => 'Jumat', 'saturday' => 'Sabtu', 'sunday' => 'Minggu',
        ];
        $hariIni = $mapHari[$hariInggris] ?? 'Senin';

        $isSuperAdmin = $user->hasRole('Super Admin');
        $canManageSchool = $isSuperAdmin || $this->canManageSchoolSchedules($user);
        $selectedClassroomId = $request->query('classroom_id');

        $classrooms = collect();
        $scheduleQuery = Schedule::with(['classroom', 'subject', 'teacher'])
            ->where('day_of_week', $hariIni)
            ->orderBy('start_time');

        if ($isSuperAdmin) {
            $classrooms = Classroom::orderBy('level')->orderBy('name')->get();
            if ($selectedClassroomId) {
                $scheduleQuery->where('classroom_id', $selectedClassroomId);
            }
        } elseif ($this->canManageSchoolSchedules($user)) {
            if (!$user->school_id) {
                abort(403, 'Akun Anda belum ditugaskan ke sekolah manapun.');
            }
            $classrooms = Classroom::where('school_id', $user->school_id)
                ->orderBy('level')
                ->orderBy('name')
                ->get();
            $scheduleQuery->where('school_id', $user->school_id);
            if ($selectedClassroomId) {
                $scheduleQuery->where('classroom_id', $selectedClassroomId);
            }
        } else {
            $scheduleQuery->where('teacher_id', $user->id);
        }

        $schedules = $scheduleQuery->get();

        $recordedScheduleIds = $schedules->isNotEmpty()
            ? ClassAttendance::where('date', Carbon::today()->toDateString())
                ->whereIn('schedule_id', $schedules->pluck('id'))
                ->distinct()
                ->pluck('schedule_id')
                ->all()
            : [];

        return view('teacher.attendances.index', compact(
            'schedules',
            'hariIni',
            'classrooms',
            'selectedClassroomId',
            'canManageSchool',
            'recordedScheduleIds'
        ));
    }

    public function show(Schedule $schedule)
    {
        if (!$this->canAccessSchedule(Auth::user(), $schedule)) {
            abort(403, 'Anda tidak memiliki akses ke jadwal kelas ini.');
        }

        $schedule->load(['classroom', 'subject', 'teacher']);

        $students = Student::where('classroom_id', $schedule->classroom_id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $records = ClassAttendance::where('schedule_id', $schedule->id)
            ->where('date', Carbon::today()->toDateString())
            ->get()
            ->keyBy('student_id');

        $leaves = PermissionRequest::where('date', Carbon::today()->toDateString())
            ->where('status', 'Disetujui')
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->keyBy('student_id');

        return view('teacher.attendances.show', compact('schedule', 'students', 'records', 'leaves'));
    }

    public function store(Request $request, Schedule $schedule)
    {
        if (!$this->canAccessSchedule(Auth::user(), $schedule)) {
            abort(403, 'Anda tidak memiliki akses ke jadwal kelas ini.');
        }

        $request->validate([
            'attendance' => 'required|array',
            'attendance.*' => 'in:Hadir,Sakit,Izin,Alpha,Dispensasi',
        ]);

        $date = Carbon::today()->toDateString();
        $schoolId = $schedule->school_id;

        $validStudentIds = Student::where('classroom_id', $schedule->classroom_id)
            ->where('school_id', $schoolId)
            ->where('is_active', true)
            ->pluck('id')
            ->all();
        $validStudentLookup = array_flip($validStudentIds);

        foreach ($request->attendance as $studentId => $status) {
            $studentKey = (string) $studentId;
            if (!isset($validStudentLookup[$studentKey])) {
                continue;
            }

            ClassAttendance::updateOrCreate(
                [
                    'schedule_id' => $schedule->id,
                    'student_id' => $studentKey,
                    'date' => $date,
                ],
                [
                    'school_id' => $schoolId,
                    'status' => $status,
                ]
            );
        }

        return redirect()->route('teacher.attendances.index')->with('success', 'Absensi kelas berhasil disimpan.');
    }
}
