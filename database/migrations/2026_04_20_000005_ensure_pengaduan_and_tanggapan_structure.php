<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('pengaduan')) {
            return;
        }

        $this->ensureKategoriSeed();

        Schema::table('pengaduan', function (Blueprint $table): void {
            if (!Schema::hasColumn('pengaduan', 'id_kategori')) {
                $table->unsignedBigInteger('id_kategori')->nullable()->after('nis');
            }

            if (!Schema::hasColumn('pengaduan', 'tingkat_keparahan')) {
                $table->enum('tingkat_keparahan', ['parah', 'sedang', 'biasa'])->default('biasa')->after('id_kategori');
            }
        });

        $driver = Schema::getConnection()->getDriverName();

        DB::table('pengaduan')->where('status', 'pending')->update(['status' => 'ditolak']);
        DB::table('pengaduan')->where('status', 'diproses')->update(['status' => 'proses']);

        DB::table('pengaduan')->where('tingkat_keparahan', 'berat')->update(['tingkat_keparahan' => 'parah']);
        DB::table('pengaduan')->where('tingkat_keparahan', 'ringan')->update(['tingkat_keparahan' => 'biasa']);
        DB::table('pengaduan')->where('tingkat_keparahan', 'Berat')->update(['tingkat_keparahan' => 'parah']);
        DB::table('pengaduan')->where('tingkat_keparahan', 'Sedang')->update(['tingkat_keparahan' => 'sedang']);
        DB::table('pengaduan')->where('tingkat_keparahan', 'Ringan')->update(['tingkat_keparahan' => 'biasa']);

        DB::table('pengaduan')->whereNull('tingkat_keparahan')->update(['tingkat_keparahan' => 'biasa']);

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE pengaduan MODIFY COLUMN status ENUM('ditolak', 'menunggu', 'proses', 'selesai') NOT NULL DEFAULT 'menunggu'");
            DB::statement("ALTER TABLE pengaduan MODIFY COLUMN tingkat_keparahan ENUM('parah', 'sedang', 'biasa') NOT NULL DEFAULT 'biasa'");
        }

        $this->syncPengaduanKategori();
        $this->ensurePengaduanForeignKey();

        if (!Schema::hasTable('tanggapan')) {
            Schema::create('tanggapan', function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('id_pengaduan');
                $table->unsignedBigInteger('admin_id')->nullable();
                $table->text('isi_tanggapan');
                $table->string('foto')->nullable();
                $table->enum('status', ['ditolak', 'menunggu', 'proses', 'selesai'])->default('menunggu');
                $table->timestamps();

                $table->foreign('id_pengaduan')->references('id_pengaduan')->on('pengaduan')->cascadeOnDelete()->cascadeOnUpdate();
                $table->foreign('admin_id')->references('id')->on('admins')->nullOnDelete()->cascadeOnUpdate();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tanggapan')) {
            Schema::dropIfExists('tanggapan');
        }
    }

    private function ensureKategoriSeed(): void
    {
        $kategori = [
            'Ruang Kelas',
            'Laboratorium',
            'Perpustakaan',
            'Toilet',
            'Listrik',
            'Jaringan Internet',
            'Peralatan Praktikum',
            'Lapangan',
            'Lainnya',
        ];

        foreach ($kategori as $nama) {
            DB::table('kategori')->updateOrInsert(
                ['nama_kategori' => $nama],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    private function syncPengaduanKategori(): void
    {
        if (!Schema::hasColumn('pengaduan', 'id_kategori')) {
            return;
        }

        $defaultKategoriId = DB::table('kategori')->where('nama_kategori', 'Lainnya')->value('id_kategori');

        if (Schema::hasColumn('pengaduan', 'jenis_sarana')) {
            $namaKategori = DB::table('pengaduan')
                ->select('jenis_sarana')
                ->whereNotNull('jenis_sarana')
                ->distinct()
                ->pluck('jenis_sarana');

            foreach ($namaKategori as $nama) {
                DB::table('kategori')->updateOrInsert(
                    ['nama_kategori' => $nama],
                    ['created_at' => now(), 'updated_at' => now()]
                );

                $idKategori = DB::table('kategori')->where('nama_kategori', $nama)->value('id_kategori');

                DB::table('pengaduan')
                    ->whereNull('id_kategori')
                    ->where('jenis_sarana', $nama)
                    ->update(['id_kategori' => $idKategori]);
            }
        }

        if ($defaultKategoriId) {
            DB::table('pengaduan')
                ->whereNull('id_kategori')
                ->update(['id_kategori' => $defaultKategoriId]);
        }
    }

    private function ensurePengaduanForeignKey(): void
    {
        if (!Schema::hasColumn('pengaduan', 'id_kategori')) {
            return;
        }

        try {
            Schema::table('pengaduan', function (Blueprint $table): void {
                $table->foreign('id_kategori')
                    ->references('id_kategori')
                    ->on('kategori')
                    ->restrictOnDelete()
                    ->cascadeOnUpdate();
            });
        } catch (\Throwable $exception) {
            // Foreign key might already exist.
        }
    }
};
