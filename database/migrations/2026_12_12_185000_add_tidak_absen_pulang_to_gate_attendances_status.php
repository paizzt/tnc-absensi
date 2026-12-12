<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement(
                "ALTER TABLE gate_attendances MODIFY COLUMN status ENUM('Hadir', 'Terlambat', 'Bolos', 'Izin', 'Sakit', 'Alpha', 'Tidak Absen Pulang') NOT NULL DEFAULT 'Hadir'"
            );
        } else {
            Schema::table('gate_attendances', function (Blueprint $table) {
                $table->string('status', 50)->default('Hadir')->change();
            });
        }
    }

    public function down(): void
    {
        DB::table('gate_attendances')
            ->where('status', 'Tidak Absen Pulang')
            ->update(['status' => 'Hadir']);

        $driver = DB::getDriverName();

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            DB::statement(
                "ALTER TABLE gate_attendances MODIFY COLUMN status ENUM('Hadir', 'Terlambat', 'Bolos', 'Izin', 'Sakit', 'Alpha') NOT NULL DEFAULT 'Hadir'"
            );
        }
    }
};
