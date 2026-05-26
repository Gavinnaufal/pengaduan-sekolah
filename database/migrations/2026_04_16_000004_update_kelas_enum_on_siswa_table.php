<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('siswa') || Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE siswa MODIFY COLUMN kelas ENUM(
            'X BR','XI BR','XII BR',
            'X DKV','XI DKV','XII DKV',
            'X MP','XI MP','XII MP',
            'X RPL','XI RPL','XII RPL',
            'X TITL','XI TITL','XII TITL',
            'X TKJ','XI TKJ','XII TKJ',
            'X BR 1','X BR 2',
            'X DKV 1','X DKV 2','X DKV IMK',
            'XI DKV 1','XI DKV 2','XI DKV 3','XI DKV 4',
            'XII DKV 1','XII DKV 2','XII DKV GAMELAB',
            'X MP 1','X MP 2','X MP 3',
            'X RPL 1','X RPL 2','X RPL 3',
            'XI RPL 1','XI RPL 2','XI RPL 3','XI RPL 4',
            'XII RPL 1','XII RPL 2','XII RPL LearningX',
            'X TITL 1','X TITL 2','X TITL 3','X TITL 4',
            'XI TITL 1','XI TITL 2','XI TITL 3','XI TITL 4',
            'XII TITL 1','XII TITL 2','XII TITL 3','XII TITL 4','XII TITL 5',
            'X TKJ 1','X TKJ 2','X TKJ 3','X TKJ 4','X TKJ 5','X TKJ AXIOO',
            'XI TKJ 1','XI TKJ 2','XI TKJ 3','XI TKJ 4','XI TKJ 5','XI TKJ 6','XI TKJ 7','XI TKJ AXIOO',
            'XII TKJ 1','XII TKJ 2','XII TKJ 3','XII TKJ 4','XII TKJ 5','XII TKJ 6','XII TKJ AXIOO'
        ) NOT NULL");

        $mapping = [
            'X BR' => 'X BR 1',
            'XI BR' => 'X BR 1',
            'XII BR' => 'X BR 2',
            'X DKV' => 'X DKV 1',
            'XI DKV' => 'XI DKV 1',
            'XII DKV' => 'XII DKV 1',
            'X MP' => 'X MP 1',
            'XI MP' => 'X MP 2',
            'XII MP' => 'X MP 3',
            'X RPL' => 'X RPL 1',
            'XI RPL' => 'XI RPL 1',
            'XII RPL' => 'XII RPL 1',
            'X TITL' => 'X TITL 1',
            'XI TITL' => 'XI TITL 1',
            'XII TITL' => 'XII TITL 1',
            'X TKJ' => 'X TKJ 1',
            'XI TKJ' => 'XI TKJ 1',
            'XII TKJ' => 'XII TKJ 1',
        ];

        foreach ($mapping as $oldValue => $newValue) {
            DB::table('siswa')->where('kelas', $oldValue)->update(['kelas' => $newValue]);
        }

        DB::statement("ALTER TABLE siswa MODIFY COLUMN kelas ENUM(
            'X BR 1','X BR 2',
            'X DKV 1','X DKV 2','X DKV IMK',
            'XI DKV 1','XI DKV 2','XI DKV 3','XI DKV 4',
            'XII DKV 1','XII DKV 2','XII DKV GAMELAB',
            'X MP 1','X MP 2','X MP 3',
            'X RPL 1','X RPL 2','X RPL 3',
            'XI RPL 1','XI RPL 2','XI RPL 3','XI RPL 4',
            'XII RPL 1','XII RPL 2','XII RPL LearningX',
            'X TITL 1','X TITL 2','X TITL 3','X TITL 4',
            'XI TITL 1','XI TITL 2','XI TITL 3','XI TITL 4',
            'XII TITL 1','XII TITL 2','XII TITL 3','XII TITL 4','XII TITL 5',
            'X TKJ 1','X TKJ 2','X TKJ 3','X TKJ 4','X TKJ 5','X TKJ AXIOO',
            'XI TKJ 1','XI TKJ 2','XI TKJ 3','XI TKJ 4','XI TKJ 5','XI TKJ 6','XI TKJ 7','XI TKJ AXIOO',
            'XII TKJ 1','XII TKJ 2','XII TKJ 3','XII TKJ 4','XII TKJ 5','XII TKJ 6','XII TKJ AXIOO'
        ) NOT NULL");
    }

    public function down(): void
    {
        if (!Schema::hasTable('siswa') || Schema::getConnection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE siswa MODIFY COLUMN kelas ENUM(
            'X BR', 'XI BR', 'XII BR',
            'X DKV', 'XI DKV', 'XII DKV',
            'X MP', 'XI MP', 'XII MP',
            'X RPL', 'XI RPL', 'XII RPL',
            'X TITL', 'XI TITL', 'XII TITL',
            'X TKJ', 'XI TKJ', 'XII TKJ'
        ) NOT NULL");
    }
};
