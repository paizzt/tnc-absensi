<?php

namespace Tests\Feature;

use App\Models\ClassAttendance;
use App\Models\Classroom;
use App\Models\Schedule;
use App\Models\School;
use App\Models\Student;
use App\Models\Subject;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ClassAttendanceAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private School $schoolA;
    private School $schoolB;
    private User $waliKelasA;
    private User $regularGuruA;
    private User $guruBkA;
    private User $guruB;
    private Classroom $classA1;
    private Classroom $classA2;
    private Classroom $classB1;
    private Schedule $scheduleWaliA;
    private Schedule $scheduleOtherTeacherA;
    private Schedule $scheduleSchoolB;
    private Student $studentA2;
    private Student $studentB1;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::create(2026, 12, 14, 8, 30, 0, 'Asia/Makassar')); // Senin

        foreach (['Super Admin', 'Admin Sekolah', 'Petugas Piket', 'Kepala Sekolah', 'Guru', 'Guru BK'] as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }

        $this->schoolA = School::create([
            'name' => 'SMA Negeri 1 Makassar',
            'npsn' => '40301111',
            'address' => 'Jl. Gunung Bawakaraeng No. 53',
        ]);

        $this->schoolB = School::create([
            'name' => 'SMA Negeri 2 Makassar',
            'npsn' => '40302222',
            'address' => 'Jl. Baji Gau No. 17',
        ]);

        $this->waliKelasA = User::create([
            'school_id' => $this->schoolA->id,
            'name' => 'Budi Santoso',
            'email' => 'wali.a@test.local',
            'password' => bcrypt('password'),
        ]);
        $this->waliKelasA->assignRole('Guru');

        $this->regularGuruA = User::create([
            'school_id' => $this->schoolA->id,
            'name' => 'Siti Aminah',
            'email' => 'guru.a@test.local',
            'password' => bcrypt('password'),
        ]);
        $this->regularGuruA->assignRole('Guru');

        $this->guruBkA = User::create([
            'school_id' => $this->schoolA->id,
            'name' => 'Rina Kartika BK',
            'email' => 'bk.a@test.local',
            'password' => bcrypt('password'),
        ]);
        $this->guruBkA->assignRole('Guru BK');

        $this->guruB = User::create([
            'school_id' => $this->schoolB->id,
            'name' => 'Hendra Wijaya',
            'email' => 'guru.b@test.local',
            'password' => bcrypt('password'),
        ]);
        $this->guruB->assignRole('Guru');

        $this->classA1 = Classroom::create([
            'school_id' => $this->schoolA->id,
            'name' => 'X IPA 1',
            'level' => '10',
            'teacher_id' => $this->waliKelasA->id,
        ]);

        $this->classA2 = Classroom::create([
            'school_id' => $this->schoolA->id,
            'name' => 'XI IPA 2',
            'level' => '11',
            'teacher_id' => null,
        ]);

        $this->classB1 = Classroom::create([
            'school_id' => $this->schoolB->id,
            'name' => 'XII IPS 1',
            'level' => '12',
            'teacher_id' => $this->guruB->id,
        ]);

        $subjectMathA = Subject::create([
            'school_id' => $this->schoolA->id,
            'code' => 'MTK-A',
            'name' => 'Matematika Wajib',
        ]);

        $subjectBioA = Subject::create([
            'school_id' => $this->schoolA->id,
            'code' => 'BIO-A',
            'name' => 'Biologi',
        ]);

        $subjectPhysB = Subject::create([
            'school_id' => $this->schoolB->id,
            'code' => 'FIS-B',
            'name' => 'Fisika Lintas Sekolah',
        ]);

        $this->scheduleWaliA = Schedule::create([
            'school_id' => $this->schoolA->id,
            'classroom_id' => $this->classA1->id,
            'subject_id' => $subjectMathA->id,
            'teacher_id' => $this->waliKelasA->id,
            'day_of_week' => 'Senin',
            'start_time' => '07:30:00',
            'end_time' => '09:00:00',
        ]);

        $this->scheduleOtherTeacherA = Schedule::create([
            'school_id' => $this->schoolA->id,
            'classroom_id' => $this->classA2->id,
            'subject_id' => $subjectBioA->id,
            'teacher_id' => $this->regularGuruA->id,
            'day_of_week' => 'Senin',
            'start_time' => '09:15:00',
            'end_time' => '10:45:00',
        ]);

        $this->scheduleSchoolB = Schedule::create([
            'school_id' => $this->schoolB->id,
            'classroom_id' => $this->classB1->id,
            'subject_id' => $subjectPhysB->id,
            'teacher_id' => $this->guruB->id,
            'day_of_week' => 'Senin',
            'start_time' => '08:00:00',
            'end_time' => '09:30:00',
        ]);

        $this->studentA2 = Student::create([
            'school_id' => $this->schoolA->id,
            'classroom_id' => $this->classA2->id,
            'nis' => '2026001',
            'name' => 'Ahmad Fauzi',
            'gender' => 'L',
            'parent_phone' => '081234567891',
            'qr_code_string' => 'QR-A2-01',
            'is_active' => true,
        ]);

        $this->studentB1 = Student::create([
            'school_id' => $this->schoolB->id,
            'classroom_id' => $this->classB1->id,
            'nis' => '2026999',
            'name' => 'Dina Sekolah Lain',
            'gender' => 'P',
            'parent_phone' => '081234567892',
            'qr_code_string' => 'QR-B1-01',
            'is_active' => true,
        ]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_wali_kelas_can_view_and_record_attendance_for_any_subject_in_own_school(): void
    {
        $indexResponse = $this->actingAs($this->waliKelasA)->get(route('teacher.attendances.index'));
        $indexResponse->assertOk()
            ->assertSee('Absensi Mata Pelajaran Hari Ini')
            ->assertSee('Matematika Wajib')
            ->assertSee('Biologi')
            ->assertSee('Siti Aminah')
            ->assertDontSee('Fisika Lintas Sekolah');

        $filteredResponse = $this->actingAs($this->waliKelasA)->get(
            route('teacher.attendances.index', ['classroom_id' => $this->classA2->id])
        );
        $filteredResponse->assertOk()
            ->assertSee('Biologi')
            ->assertDontSee('Matematika Wajib');

        $showResponse = $this->actingAs($this->waliKelasA)->get(
            route('teacher.attendances.show', $this->scheduleOtherTeacherA)
        );
        $showResponse->assertOk()
            ->assertSee('Biologi')
            ->assertSee('Ahmad Fauzi')
            ->assertSee('Siti Aminah');

        $storeResponse = $this->actingAs($this->waliKelasA)->post(
            route('teacher.attendances.store', $this->scheduleOtherTeacherA),
            [
                'attendance' => [
                    $this->studentA2->id => 'Izin',
                    $this->studentB1->id => 'Alpha', // Siswa sekolah lain harus diabaikan
                ],
            ]
        );

        $storeResponse->assertRedirect(route('teacher.attendances.index'));

        $this->assertDatabaseHas('class_attendances', [
            'school_id' => $this->schoolA->id,
            'schedule_id' => $this->scheduleOtherTeacherA->id,
            'student_id' => $this->studentA2->id,
            'date' => Carbon::today()->toDateString(),
            'status' => 'Izin',
        ]);

        $this->assertDatabaseMissing('class_attendances', [
            'schedule_id' => $this->scheduleOtherTeacherA->id,
            'student_id' => $this->studentB1->id,
        ]);
    }

    public function test_guru_bk_can_view_dashboard_sidebar_and_record_attendance_in_own_school(): void
    {
        $dashboardResponse = $this->actingAs($this->guruBkA)->get(route('dashboard'));
        $dashboardResponse->assertOk()
            ->assertSee('Absensi Mapel')
            ->assertSee('Jadwal Mata Pelajaran Hari Ini')
            ->assertSee('Biologi')
            ->assertDontSee('Fisika Lintas Sekolah');

        $indexResponse = $this->actingAs($this->guruBkA)->get(route('teacher.attendances.index'));
        $indexResponse->assertOk()
            ->assertSee('Matematika Wajib')
            ->assertSee('Biologi')
            ->assertDontSee('Fisika Lintas Sekolah');

        $showResponse = $this->actingAs($this->guruBkA)->get(
            route('teacher.attendances.show', $this->scheduleOtherTeacherA)
        );
        $showResponse->assertOk()
            ->assertSee('Ahmad Fauzi');

        $storeResponse = $this->actingAs($this->guruBkA)->post(
            route('teacher.attendances.store', $this->scheduleOtherTeacherA),
            [
                'attendance' => [
                    $this->studentA2->id => 'Sakit',
                ],
            ]
        );
        $storeResponse->assertRedirect(route('teacher.attendances.index'));

        $this->assertDatabaseHas('class_attendances', [
            'school_id' => $this->schoolA->id,
            'schedule_id' => $this->scheduleOtherTeacherA->id,
            'student_id' => $this->studentA2->id,
            'date' => Carbon::today()->toDateString(),
            'status' => 'Sakit',
        ]);

        // Guru BK tetap tidak diberi akses ke menu validasi perizinan wali kelas
        $this->actingAs($this->guruBkA)
            ->get(route('teacher.permissions.index'))
            ->assertForbidden();
    }

    public function test_wali_kelas_and_guru_bk_cannot_access_other_school_schedules(): void
    {
        foreach ([$this->waliKelasA, $this->guruBkA] as $user) {
            $this->actingAs($user)
                ->get(route('teacher.attendances.show', $this->scheduleSchoolB))
                ->assertForbidden();

            $this->actingAs($user)
                ->post(route('teacher.attendances.store', $this->scheduleSchoolB), [
                    'attendance' => [
                        $this->studentB1->id => 'Hadir',
                    ],
                ])
                ->assertForbidden();
        }

        $this->assertSame(0, ClassAttendance::where('schedule_id', $this->scheduleSchoolB->id)->count());
    }

    public function test_regular_guru_can_only_access_own_schedules(): void
    {
        $indexResponse = $this->actingAs($this->regularGuruA)->get(route('teacher.attendances.index'));
        $indexResponse->assertOk()
            ->assertSee('Jadwal Mengajar Hari Ini')
            ->assertSee('Biologi')
            ->assertDontSee('Matematika Wajib')
            ->assertDontSee('Filter Kelas');

        $this->actingAs($this->regularGuruA)
            ->get(route('teacher.attendances.show', $this->scheduleOtherTeacherA))
            ->assertOk()
            ->assertSee('Ahmad Fauzi');

        $this->actingAs($this->regularGuruA)
            ->post(route('teacher.attendances.store', $this->scheduleOtherTeacherA), [
                'attendance' => [
                    $this->studentA2->id => 'Hadir',
                ],
            ])
            ->assertRedirect(route('teacher.attendances.index'));

        $this->actingAs($this->regularGuruA)
            ->get(route('teacher.attendances.show', $this->scheduleWaliA))
            ->assertForbidden();

        $this->actingAs($this->regularGuruA)
            ->post(route('teacher.attendances.store', $this->scheduleWaliA), [
                'attendance' => [
                    $this->studentA2->id => 'Hadir',
                ],
            ])
            ->assertForbidden();
    }
}
