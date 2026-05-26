<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(Request $request): View
    {
        return view('landing', $this->landingData($request));
    }

    public function laporan(Request $request): View
    {
        return view('landing', $this->landingData($request));
    }

    public function showLaporan(int $id_pengaduan): View
    {
        $item = Pengaduan::with(['siswa', 'kategori', 'tanggapan.admin'])->findOrFail($id_pengaduan);

        return view('pengaduan.detail', [
            'item' => $item,
            'isAdmin' => false,
            'isPublic' => true,
        ]);
    }

    private function landingData(Request $request): array
    {
        $search = trim((string) $request->query('search'));
        $keparahan = $request->query('tingkat_keparahan');

        $query = Pengaduan::with(['siswa', 'kategori', 'tanggapan.admin'])->latest();

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('keterangan', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%")
                    ->orWhereHas('siswa', function ($siswaQuery) use ($search): void {
                        $siswaQuery->where('nama', 'like', "%{$search}%")
                            ->orWhere('kelas', 'like', "%{$search}%")
                            ->orWhere('jurusan', 'like', "%{$search}%");
                    })
                    ->orWhereHas('kategori', function ($kategoriQuery) use ($search): void {
                        $kategoriQuery->where('nama_kategori', 'like', "%{$search}%");
                    });
            });
        }

        if (in_array($keparahan, Pengaduan::keparahanOptions(), true)) {
            $query->where('tingkat_keparahan', $keparahan);
        } else {
            $keparahan = null;
        }

        $laporan = $query->paginate(15)->withQueryString();

        $jumlahSiswa = Siswa::count();
        $jumlahPengaduan = Pengaduan::count();
        $jumlahSelesai = Pengaduan::where('status', Pengaduan::STATUS_SELESAI)->count();

        return [
            'laporan' => $laporan,
            'search' => $search,
            'tingkatKeparahan' => $keparahan,
            'keparahanOptions' => Pengaduan::keparahanOptions(),
            'jumlahSiswa' => $jumlahSiswa,
            'jumlahPengaduan' => $jumlahPengaduan,
            'jumlahSelesai' => $jumlahSelesai,
        ];
    }
}
