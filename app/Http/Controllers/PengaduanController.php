<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    public function create(): View
    {
        return view('siswa.buat-pengaduan', [
            'kategori' => Kategori::query()->orderBy('nama_kategori')->get(),
            'keparahanOptions' => Pengaduan::keparahanOptions(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'tingkat_keparahan' => ['required', Rule::in(Pengaduan::keparahanOptions())],
            'lokasi' => ['required', 'string', 'max:255'],
            'keterangan' => ['required', 'string'],
            'gambar' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('gambar') && !$request->file('gambar')->isValid()) {
            return back()
                ->withErrors(['gambar' => 'Upload gambar tidak valid atau gagal diproses server.'])
                ->withInput();
        }

        $pathGambar = null;
        if ($request->hasFile('gambar')) {
            $pathGambar = $request->file('gambar')->store('pengaduan', 'public');
        }

        $kategori = Kategori::findOrFail($data['id_kategori']);

        Pengaduan::create([
            'nis' => session('siswa_nis'),
            'id_kategori' => $data['id_kategori'],
            'jenis_sarana' => $kategori->nama_kategori,
            'tingkat_keparahan' => $data['tingkat_keparahan'],
            'lokasi' => $data['lokasi'],
            'keterangan' => $data['keterangan'],
            'gambar' => $pathGambar,
            'status' => Pengaduan::STATUS_MENUNGGU,
            'feedback' => null,
        ]);

        return redirect()->route('siswa.dashboard')->with('sukses', 'Pengaduan berhasil dikirim.');
    }

    public function show(int $id_pengaduan): View
    {
        $item = Pengaduan::with(['siswa', 'kategori', 'tanggapan.admin'])
            ->where('nis', session('siswa_nis'))
            ->findOrFail($id_pengaduan);

        return view('pengaduan.detail', [
            'item' => $item,
            'isAdmin' => false,
            'isPublic' => false,
        ]);
    }

    public function destroy(int $id_pengaduan): RedirectResponse
    {
        $item = Pengaduan::where('nis', session('siswa_nis'))->findOrFail($id_pengaduan);

        if (!in_array($item->status, [Pengaduan::STATUS_DITOLAK, Pengaduan::STATUS_MENUNGGU], true)) {
            return back()->withErrors(['pengaduan' => 'Pengaduan hanya dapat dihapus saat status ditolak/menunggu.']);
        }

        if ($item->gambar && Storage::disk('public')->exists($item->gambar)) {
            Storage::disk('public')->delete($item->gambar);
        }

        $item->delete();

        return back()->with('sukses', 'Pengaduan berhasil dihapus.');
    }
}
