<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\School;
use App\Models\Classroom;
use App\Models\Student;
use App\Models\SchoolSetting;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Str;

class AttendanceFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_gate_scanner_can_scan_student()
    {
        // 1. Persiapan Data
        $school = School::create(['npsn' => '12345678', 'name' => 'Sekolah Test']);
        SchoolSetting::create([
            'school_id' => $school->id,
            'time_in' => '07:00:00',
            'time_late' => '07:15:00',
            'time_out' => '15:00:00',
            'notify_in' => false,
            'notify_out' => false,
            'lesson_duration' => 45,
            'break_duration' => 30,
            'break_after_lesson' => 4
        ]);
        
        $classroom = Classroom::create([
            'school_id' => $school->id,
            'level' => 'X',
            'name' => 'X IPA 1'
        ]);

        $student = Student::create([
            'school_id' => $school->id,
            'classroom_id' => $classroom->id,
            'nis' => '10001',
            'name' => 'Siswa Test',
            'gender' => 'L',
            'parent_phone' => '08123456',
            'qr_code_string' => Str::random(10),
            'is_active' => true,
        ]);

        $admin = User::create([
            'name' => 'Admin Piket',
            'email' => 'piket@sekolah.com',
            'password' => bcrypt('password123'),
            'school_id' => $school->id,
            'is_active' => true,
        ]);
        $admin->assignRole('Petugas Piket');

        // 2. Simulasi Login
        $this->actingAs($admin);

        // 3. Simulasi Scan Masuk
        $response = $this->postJson(route('admin.attendances.scan_process'), [
            'qr_code' => $student->qr_code_string
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        
        $this->assertDatabaseHas('gate_attendances', [
            'student_id' => $student->id,
            'date' => date('Y-m-d')
        ]);
    }

    public function test_gate_scanner_ignores_double_scan_on_check_in()
    {
        $school = School::create(['npsn' => '12345678', 'name' => 'Sekolah Test']);
        SchoolSetting::create([
            'school_id' => $school->id,
            'time_in' => '07:00:00',
            'time_late' => '07:15:00',
            'time_out' => '15:00:00',
            'lesson_duration' => 45,
            'break_duration' => 30,
            'break_after_lesson' => 4
        ]);
        
        $classroom = Classroom::create([
            'school_id' => $school->id,
            'level' => 'X',
            'name' => 'X IPA 1'
        ]);

        $student = Student::create([
            'school_id' => $school->id,
            'classroom_id' => $classroom->id,
            'nis' => '10002',
            'name' => 'Siswa Double Scan',
            'gender' => 'L',
            'parent_phone' => '08123456',
            'qr_code_string' => Str::random(10),
            'is_active' => true,
        ]);

        $admin = User::create([
            'name' => 'Admin Piket',
            'email' => 'piket2@sekolah.com',
            'password' => bcrypt('password123'),
            'school_id' => $school->id,
            'is_active' => true,
        ]);
        $admin->assignRole('Petugas Piket');
        $this->actingAs($admin);

        // Scan Pertama: Absen Masuk
        $res1 = $this->postJson(route('admin.attendances.scan_process'), [
            'qr_code' => $student->qr_code_string
        ]);
        $res1->assertStatus(200);
        $res1->assertJsonFragment(['success' => true]);

        $gate = \App\Models\GateAttendance::where('student_id', $student->id)->where('date', date('Y-m-d'))->first();
        $this->assertNotNull($gate);
        $this->assertNotNull($gate->scan_in);
        $this->assertNull($gate->scan_out);

        // Scan Kedua langsung (Double Scan): Harus diabaikan dan TIDAK mencatat absen pulang
        $res2 = $this->postJson(route('admin.attendances.scan_process'), [
            'qr_code' => $student->qr_code_string
        ]);
        $res2->assertStatus(200);
        $res2->assertJsonFragment(['success' => true]);
        $this->assertStringContainsString('Pindaian berulang diabaikan', $res2->json('message'));

        $gate->refresh();
        $this->assertNull($gate->scan_out, 'Scan out harus tetap NULL saat terjadi double scan.');
    }

    public function test_gate_scanner_mode_exit_and_return_does_not_set_scan_out()
    {
        $school = School::create(['npsn' => '12345678', 'name' => 'Sekolah Test']);
        SchoolSetting::create([
            'school_id' => $school->id,
            'time_in' => '07:00:00',
            'time_late' => '07:15:00',
            'time_out' => '15:00:00',
            'lesson_duration' => 45,
            'break_duration' => 30,
            'break_after_lesson' => 4
        ]);
        
        $classroom = Classroom::create([
            'school_id' => $school->id,
            'level' => 'X',
            'name' => 'X IPA 1'
        ]);

        $student = Student::create([
            'school_id' => $school->id,
            'classroom_id' => $classroom->id,
            'nis' => '10003',
            'name' => 'Siswa Izin Keluar',
            'gender' => 'L',
            'parent_phone' => '08123456',
            'qr_code_string' => Str::random(10),
            'is_active' => true,
        ]);

        $admin = User::create([
            'name' => 'Admin Piket',
            'email' => 'piket3@sekolah.com',
            'password' => bcrypt('password123'),
            'school_id' => $school->id,
            'is_active' => true,
        ]);
        $admin->assignRole('Petugas Piket');
        $this->actingAs($admin);

        // 1. Absen Masuk Pagi
        $this->postJson(route('admin.attendances.scan_process'), [
            'qr_code' => $student->qr_code_string
        ]);

        // 2. Izin Keluar Sementara (mode 'exit')
        $resExit = $this->postJson(route('admin.attendances.scan_process'), [
            'qr_code' => $student->qr_code_string,
            'mode' => 'exit',
            'reason' => 'Fotokopi materi'
        ]);
        $resExit->assertStatus(200);
        $resExit->assertJsonFragment(['success' => true]);

        $exit = \App\Models\StudentExit::where('student_id', $student->id)->whereDate('created_at', date('Y-m-d'))->first();
        $this->assertNotNull($exit);
        $this->assertEquals('Keluar', $exit->status);

        $gate = \App\Models\GateAttendance::where('student_id', $student->id)->where('date', date('Y-m-d'))->first();
        $this->assertNull($gate->scan_out, 'Izin keluar sementara tidak boleh mengubah scan_out gate attendance.');

        // 3. Siswa Kembali (mode 'return')
        $resReturn = $this->postJson(route('admin.attendances.scan_process'), [
            'qr_code' => $student->qr_code_string,
            'mode' => 'return'
        ]);
        $resReturn->assertStatus(200);
        $resReturn->assertJsonFragment(['success' => true]);

        $exit->refresh();
        $this->assertEquals('Kembali', $exit->status);

        $gate->refresh();
        $this->assertNull($gate->scan_out, 'Kembali ke sekolah tidak boleh mengubah scan_out gate attendance.');

        // 4. Double Scan setelah kembali: harus diabaikan, bukan tercatat pulang
        $resDoubleAfterReturn = $this->postJson(route('admin.attendances.scan_process'), [
            'qr_code' => $student->qr_code_string,
            'mode' => 'auto'
        ]);
        $resDoubleAfterReturn->assertStatus(200);
        $this->assertStringContainsString('Pindaian berulang diabaikan', $resDoubleAfterReturn->json('message'));

        $gate->refresh();
        $this->assertNull($gate->scan_out, 'Scan berulang setelah kembali tidak boleh mengubah scan_out.');
    }
}
