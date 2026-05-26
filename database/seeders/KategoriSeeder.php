<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Ruang Kelas',
            'Laboratorium',
            'Perpustakaan',
            'Toilet',
            'Listrik',
            'Jaringan Internet',
            'Peralatan Praktikum',
            'Lapangan',
        ];

        foreach ($data as $nama) {
            Kategori::updateOrCreate(['nama_kategori' => $nama]);
        }
    }
}
