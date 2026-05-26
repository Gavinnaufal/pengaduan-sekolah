<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pengaduan MODIFY COLUMN status ENUM('ditolak', 'menunggu', 'proses', 'selesai', 'pending', 'diproses') NOT NULL DEFAULT 'menunggu'");
        }

        DB::table('pengaduan')->whereIn('status', ['ditolak', 'menunggu'])->update(['status' => 'pending']);
        DB::table('pengaduan')->where('status', 'proses')->update(['status' => 'diproses']);

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pengaduan MODIFY COLUMN status ENUM('pending', 'diproses', 'selesai') NOT NULL DEFAULT 'pending'");
        }

        Schema::table('pengaduan', function (Blueprint $table): void {
            if (!Schema::hasColumn('pengaduan', 'processed_at')) {
                $table->timestamp('processed_at')->nullable()->after('updated_at');
            }

            if (!Schema::hasColumn('pengaduan', 'completed_at')) {
                $table->timestamp('completed_at')->nullable()->after('processed_at');
            }
        });
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pengaduan MODIFY COLUMN status ENUM('ditolak', 'menunggu', 'proses', 'selesai', 'pending', 'diproses') NOT NULL DEFAULT 'pending'");
        }

        DB::table('pengaduan')->where('status', 'pending')->update(['status' => 'ditolak']);
        DB::table('pengaduan')->where('status', 'diproses')->update(['status' => 'proses']);

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE pengaduan MODIFY COLUMN status ENUM('ditolak', 'menunggu', 'proses', 'selesai') NOT NULL DEFAULT 'menunggu'");
        }

        Schema::table('pengaduan', function (Blueprint $table): void {
            if (Schema::hasColumn('pengaduan', 'completed_at')) {
                $table->dropColumn('completed_at');
            }

            if (Schema::hasColumn('pengaduan', 'processed_at')) {
                $table->dropColumn('processed_at');
            }
        });
    }
};
