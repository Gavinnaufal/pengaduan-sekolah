<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table): void {
            $table->string('nis', 20)->primary();
            $table->string('nisn', 20)->unique();
            $table->string('nama');
            $table->enum('jurusan', ['BR', 'DKV', 'MP', 'RPL', 'TITL', 'TKJ']);
            $table->enum('kelas', [
                'X BR', 'XI BR', 'XII BR',
                'X DKV', 'XI DKV', 'XII DKV',
                'X MP', 'XI MP', 'XII MP',
                'X RPL', 'XI RPL', 'XII RPL',
                'X TITL', 'XI TITL', 'XII TITL',
                'X TKJ', 'XI TKJ', 'XII TKJ',
            ]);
            $table->string('password');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
