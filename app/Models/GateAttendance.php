<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class GateAttendance extends Model
{
    use HasFactory, HasUuids;

    public const STATUS_NO_CHECKOUT = 'Tidak Absen Pulang';

    protected $fillable = [
        'school_id', 'student_id', 'date', 'scan_in', 'scan_out', 'status'
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Ubah otomatis absensi hari sebelumnya yang memiliki scan_in tanpa scan_out
     * menjadi status "Tidak Absen Pulang" setelah pergantian hari.
     */
    public static function closeUnclosedPreviousDays(?string $schoolId = null, ?string $studentId = null): int
    {
        $today = Carbon::today()->toDateString();

        $query = static::where('date', '<', $today)
            ->whereNotNull('scan_in')
            ->whereNull('scan_out')
            ->whereIn('status', ['Hadir', 'Terlambat']);

        if ($schoolId) {
            $query->where('school_id', $schoolId);
        }

        if ($studentId) {
            $query->where('student_id', $studentId);
        }

        try {
            return $query->update(['status' => self::STATUS_NO_CHECKOUT]);
        } catch (QueryException $e) {
            Log::warning('Gagal memperbarui status Tidak Absen Pulang (pastikan php artisan migrate sudah dijalankan): ' . $e->getMessage());
            return 0;
        }
    }
}
