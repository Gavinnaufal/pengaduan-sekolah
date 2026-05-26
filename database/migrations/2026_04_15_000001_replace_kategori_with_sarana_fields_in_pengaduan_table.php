<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pengaduan', function (Blueprint $table): void {
            if (Schema::hasColumn('pengaduan', 'id_kategori')) {
                $table->dropForeign(['id_kategori']);
                $table->dropColumn('id_kategori');
            }

            if (!Schema::hasColumn('pengaduan', 'jenis_sarana')) {
                $table->string('jenis_sarana')->after('nis');
            }

            if (!Schema::hasColumn('pengaduan', 'tingkat_keparahan')) {
                $table->string('tingkat_keparahan')->after('jenis_sarana');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengaduan', function (Blueprint $table): void {
            if (!Schema::hasColumn('pengaduan', 'id_kategori')) {
                $table->unsignedBigInteger('id_kategori')->after('nis');
                $table->foreign('id_kategori')->references('id_kategori')->on('kategori')->restrictOnDelete()->cascadeOnUpdate();
            }

            if (Schema::hasColumn('pengaduan', 'tingkat_keparahan')) {
                $table->dropColumn('tingkat_keparahan');
            }

            if (Schema::hasColumn('pengaduan', 'jenis_sarana')) {
                $table->dropColumn('jenis_sarana');
            }
        });
    }
};
