<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use App\Models\Siswa;
use App\Models\Tanggapan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiswaDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $nis = session('siswa_nis');
        $statusFilter = $request->query('status');
        $keparahanFilter = $request->query('tingkat_keparahan');
        $tanggalFilter = $request->query('tanggal');
        $today = now()->toDateString();

        if (!empty($tanggalFilter) && (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalFilter) !== 1 || $tanggalFilter > $today)) {
            $tanggalFilter = null;
        }

        $siswa = Siswa::where('nis', $nis)->firstOrFail();

        $query = Pengaduan::with(['kategori', 'tanggapan.admin'])
            ->where('nis', $nis)
            ->latest();

        if (in_array($statusFilter, Pengaduan::statusOptions(), true)) {
            $query->where('status', $statusFilter);
        } else {
            $statusFilter = null;
        }

        if (in_array($keparahanFilter, Pengaduan::keparahanOptions(), true)) {
            $query->where('tingkat_keparahan', $keparahanFilter);
        } else {
            $keparahanFilter = null;
        }

        if (!empty($tanggalFilter)) {
            $query->whereDate('created_at', $tanggalFilter);
        }

        $pengaduan = $query->get();

        return view('siswa.dashboard', [
            'siswa' => $siswa,
            'pengaduan' => $pengaduan,
            'statusFilter' => $statusFilter,
            'keparahanFilter' => $keparahanFilter,
            'tanggalFilter' => $tanggalFilter,
            'statusOptions' => Pengaduan::statusOptions(),
            'keparahanOptions' => Pengaduan::keparahanOptions(),
            'statistik' => [
                'total' => Pengaduan::where('nis', $nis)->count(),
                'ditolak' => Pengaduan::where('nis', $nis)->where('status', Pengaduan::STATUS_DITOLAK)->count(),
                'menunggu' => Pengaduan::where('nis', $nis)->where('status', Pengaduan::STATUS_MENUNGGU)->count(),
                'proses' => Pengaduan::where('nis', $nis)->where('status', Pengaduan::STATUS_PROSES)->count(),
                'selesai' => Pengaduan::where('nis', $nis)->where('status', Pengaduan::STATUS_SELESAI)->count(),
            ],
            'belumDitanggapi' => Pengaduan::where('nis', $nis)->whereDoesntHave('tanggapan')->latest()->take(5)->get(),
        ]);
    }

    public function profile(): View
    {
        $siswa = Siswa::where('nis', session('siswa_nis'))->firstOrFail();

        return view('siswa.profile', [
            'siswa' => $siswa,
        ]);
    }

    public function laporan(): View
    {
        $nis = session('siswa_nis');

        $feedback = Tanggapan::with(['admin', 'pengaduan.kategori'])
            ->whereHas('pengaduan', function ($query) use ($nis): void {
                $query->where('nis', $nis);
            })
            ->latest()
            ->get();

        return view('siswa.laporan', [
            'feedback' => $feedback,
        ]);
    }
}
