<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table): void {
            $table->id('id_pengaduan');
            $table->string('nis', 20);
            $table->string('jenis_sarana');
            $table->string('tingkat_keparahan');
            $table->string('lokasi');
            $table->text('keterangan');
            $table->string('gambar')->nullable();
            $table->enum('status', ['ditolak', 'menunggu', 'proses', 'selesai'])->default('menunggu');
            $table->text('feedback')->nullable();
            $table->timestamps();

            $table->foreign('nis')->references('nis')->on('siswa')->cascadeOnDelete()->cascadeOnUpdate();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};
