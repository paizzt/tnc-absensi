<?php

namespace Tests\Feature;

use App\Models\Classroom;
use App\Models\GateAttendance;
use App\Models\School;
use App\Models\SchoolSetting;
use App\Models\Student;
use App\Models\User;
use App\Services\WeeklyReportEmailService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AutoCloseUnclosedGateAttendanceTest extends TestCase
{
    use RefreshDatabase;

    private School $school;
    private Classroom $classroom;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'Super Admin']);
        Role::firstOrCreate(['name' => 'Kepala Sekolah']);

        $this->school = School::create([
            'name' => 'SMA Negeri Uji',
            'npsn' => '99887766',
            'address' => 'Jl. Uji Coba No. 1, Makassar',
        ]);

        SchoolSetting::create([
            'school_id' => $this->school->id,
            'time_in' => '07:00:00',
            'time_late' => '07:15:00',
            'time_out' => '15:00:00',
            'notify_in' => false,
            'notify_out' => false,
        ]);

        $this->admin = User::create([
            'school_id' => $this->school->id,
            'name' => 'Admin Uji',
            'email' => 'admin-rollover@test.local',
            'password' => bcrypt('password'),
        ]);
        $this->admin->assignRole('Super Admin');

        $this->classroom = Classroom::create([
            'school_id' => $this->school->id,
            'name' => 'XI IPA 1',
            'level' => 'XI',
            'teacher_id' => $this->admin->id,
        ]);
    }

    private function createStudent(string $nis, string $name, string $qr): Student
    {
        return Student::create([
            'school_id' => $this->school->id,
            'classroom_id' => $this->classroom->id,
            'nis' => $nis,
            'name' => $name,
            'gender' => 'L',
            'parent_phone' => '081234567890',
            'qr_code_string' => $qr,
            'is_active' => true,
        ]);
    }

    public function test_command_marks_only_previous_days_without_scan_out_as_tidak_absen_pulang(): void
    {
        $yesterday = Carbon::yesterday()->toDateString();
        $today = Carbon::today()->toDateString();

        $studentA = $this->createStudent('101', 'Siswa Lupa Hadir', 'QR-A');
        $studentB = $this->createStudent('102', 'Siswa Lupa Terlambat', 'QR-B');
        $studentC = $this->createStudent('103', 'Siswa Sudah Pulang', 'QR-C');
        $studentD = $this->createStudent('104', 'Siswa Izin', 'QR-D');
        $studentE = $this->createStudent('105', 'Siswa Hari Ini', 'QR-E');

        $attA = GateAttendance::create([
            'school_id' => $this->school->id,
            'student_id' => $studentA->id,
            'date' => $yesterday,
            'scan_in' => '07:05:00',
            'scan_out' => null,
            'status' => 'Hadir',
        ]);

        $attB = GateAttendance::create([
            'school_id' => $this->school->id,
            'student_id' => $studentB->id,
            'date' => $yesterday,
            'scan_in' => '07:30:00',
            'scan_out' => null,
            'status' => 'Terlambat',
        ]);

        $attC = GateAttendance::create([
            'school_id' => $this->school->id,
            'student_id' => $studentC->id,
            'date' => $yesterday,
            'scan_in' => '07:05:00',
            'scan_out' => '15:10:00',
            'status' => 'Hadir',
        ]);

        $attD = GateAttendance::create([
            'school_id' => $this->school->id,
            'student_id' => $studentD->id,
            'date' => $yesterday,
            'scan_in' => null,
            'scan_out' => null,
            'status' => 'Izin',
        ]);

        $attE = GateAttendance::create([
            'school_id' => $this->school->id,
            'student_id' => $studentE->id,
            'date' => $today,
            'scan_in' => '07:05:00',
            'scan_out' => null,
            'status' => 'Hadir',
        ]);

        $this->artisan('attendance:close-unclosed-gate')->assertExitCode(0);

        $this->assertSame(GateAttendance::STATUS_NO_CHECKOUT, $attA->fresh()->status);
        $this->assertSame(GateAttendance::STATUS_NO_CHECKOUT, $attB->fresh()->status);
        $this->assertSame('Hadir', $attC->fresh()->status);
        $this->assertSame('Izin', $attD->fresh()->status);
        $this->assertSame('Hadir', $attE->fresh()->status);
    }

    public function test_next_day_gate_scan_auto_closes_yesterday_and_records_fresh_check_in(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 12, 7, 10, 0, 'Asia/Makassar'));

        $yesterday = Carbon::yesterday()->toDateString();
        $today = Carbon::today()->toDateString();

        $student = $this->createStudent('201', 'Andi Pratama', 'QR-ANDI');

        $yesterdayAttendance = GateAttendance::create([
            'school_id' => $this->school->id,
            'student_id' => $student->id,
            'date' => $yesterday,
            'scan_in' => '07:08:00',
            'scan_out' => null,
            'status' => 'Hadir',
        ]);

        $response = $this->actingAs($this->admin)->postJson(route('admin.attendances.scan_process'), [
            'qr_code' => 'QR-ANDI',
            'mode' => 'auto',
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Absen Masuk Berhasil (Hadir)',
            ]);

        $this->assertSame(GateAttendance::STATUS_NO_CHECKOUT, $yesterdayAttendance->fresh()->status);

        $todayAttendance = GateAttendance::where('student_id', $student->id)
            ->where('date', $today)
            ->first();

        $this->assertNotNull($todayAttendance);
        $this->assertSame('Hadir', $todayAttendance->status);
        $this->assertNotNull($todayAttendance->scan_in);
        $this->assertNull($todayAttendance->scan_out);

        Carbon::setTestNow();
    }

    public function test_reports_and_weekly_email_display_tidak_absen_pulang_cleanly(): void
    {
        $yesterday = Carbon::yesterday();
        $student = $this->createStudent('301', 'Siti Rahma', 'QR-SITI');

        GateAttendance::create([
            'school_id' => $this->school->id,
            'student_id' => $student->id,
            'date' => $yesterday->toDateString(),
            'scan_in' => '07:02:00',
            'scan_out' => null,
            'status' => 'Hadir',
        ]);

        $service = new WeeklyReportEmailService();
        $weekly = $service->buildWeeklyData($student, $yesterday->copy(), $yesterday->copy());

        $this->assertSame(GateAttendance::STATUS_NO_CHECKOUT, $weekly['dailyRecords'][0]['status']);
        $this->assertSame(GateAttendance::STATUS_NO_CHECKOUT, $weekly['dailyRecords'][0]['scan_out']);
        $this->assertSame(1, $weekly['summary']['total_hadir']);
        $this->assertSame(0, $weekly['summary']['total_alpha']);

        $exportResponse = $this->actingAs($this->admin)->post(route('admin.reports.export'), [
            'start_date' => $yesterday->toDateString(),
            'end_date' => $yesterday->toDateString(),
            'school_id' => $this->school->id,
            'format' => 'pdf',
        ]);

        $exportResponse->assertOk();
        $exportResponse->assertSee(GateAttendance::STATUS_NO_CHECKOUT);
    }
}
