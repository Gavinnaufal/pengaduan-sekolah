<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('pengaduan') && Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pengaduan MODIFY COLUMN status ENUM('ditolak', 'menunggu', 'proses', 'selesai') NOT NULL DEFAULT 'menunggu'");
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('pengaduan') && Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pengaduan MODIFY COLUMN status ENUM('ditolak', 'menunggu', 'proses', 'selesai') NOT NULL DEFAULT 'ditolak'");
        }
    }
};
