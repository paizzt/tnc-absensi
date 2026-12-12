<?php

namespace App\Console\Commands;

use App\Models\GateAttendance;
use Illuminate\Console\Command;

class CloseUnclosedGateAttendances extends Command
{
    protected $signature = 'attendance:close-unclosed-gate';

    protected $description = 'Ubah otomatis absensi gerbang hari sebelumnya yang belum absen pulang menjadi status Tidak Absen Pulang';

    public function handle(): int
    {
        $updated = GateAttendance::closeUnclosedPreviousDays();

        $this->info("Berhasil memperbarui {$updated} catatan absensi menjadi status '" . GateAttendance::STATUS_NO_CHECKOUT . "'.");

        return self::SUCCESS;
    }
}
