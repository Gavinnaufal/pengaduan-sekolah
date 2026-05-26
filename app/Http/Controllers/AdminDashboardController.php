<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Kategori;
use App\Models\Pengaduan;
use App\Models\Siswa;
use App\Models\Tanggapan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    private const JURUSAN = ['BR', 'DKV', 'MP', 'RPL', 'TITL', 'TKJ'];

    private const KELAS = [
        'BR' => [
            'X BR 1', 'X BR 2',
        ],
        'DKV' => [
            'X DKV 1', 'X DKV 2', 'X DKV IMK',
            'XI DKV 1', 'XI DKV 2', 'XI DKV 3', 'XI DKV 4',
            'XII DKV 1', 'XII DKV 2', 'XII DKV GAMELAB',
        ],
        'MP' => [
            'X MP 1', 'X MP 2', 'X MP 3',
        ],
        'RPL' => [
            'X RPL 1', 'X RPL 2', 'X RPL 3',
            'XI RPL 1', 'XI RPL 2', 'XI RPL 3', 'XI RPL 4',
            'XII RPL 1', 'XII RPL 2', 'XII RPL LearningX',
        ],
        'TITL' => [
            'X TITL 1', 'X TITL 2', 'X TITL 3', 'X TITL 4',
            'XI TITL 1', 'XI TITL 2', 'XI TITL 3', 'XI TITL 4',
            'XII TITL 1', 'XII TITL 2', 'XII TITL 3', 'XII TITL 4', 'XII TITL 5',
        ],
        'TKJ' => [
            'X TKJ 1', 'X TKJ 2', 'X TKJ 3', 'X TKJ 4', 'X TKJ 5', 'X TKJ AXIOO',
            'XI TKJ 1', 'XI TKJ 2', 'XI TKJ 3', 'XI TKJ 4', 'XI TKJ 5', 'XI TKJ 6', 'XI TKJ 7', 'XI TKJ AXIOO',
            'XII TKJ 1', 'XII TKJ 2', 'XII TKJ 3', 'XII TKJ 4', 'XII TKJ 5', 'XII TKJ 6', 'XII TKJ AXIOO',
        ],
    ];

    // Flatten KELAS untuk validasi (Rule::in butuh array 1 dimensi)
    private static function allKelas(): array
    {
        return array_merge(...array_values(self::KELAS));
    }

    public function index(Request $request): View
    {
        return view('admin.dashboard', [
            'ringkasan' => [
                'ditolak' => Pengaduan::where('status', Pengaduan::STATUS_DITOLAK)->count(),
                'menunggu' => Pengaduan::where('status', Pengaduan::STATUS_MENUNGGU)->count(),
                'proses' => Pengaduan::where('status', Pengaduan::STATUS_PROSES)->count(),
                'selesai' => Pengaduan::where('status', Pengaduan::STATUS_SELESAI)->count(),
            ],
        ]);
    }

    public function pengaduan(Request $request): View
    {
        $filters = [
            'search' => trim((string) $request->query('search')),
            'status' => $request->query('status'),
            'tanggal' => $request->query('tanggal'),
            'bulan' => $request->query('bulan'),
            'siswa' => $request->query('siswa'),
            'kategori' => $request->query('kategori'),
        ];
        $today = now()->toDateString();
        $currentMonth = now()->format('Y-m');

        if (!empty($filters['tanggal']) && (preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $filters['tanggal']) !== 1 || $filters['tanggal'] > $today)) {
            $filters['tanggal'] = null;
        }

        if (!empty($filters['bulan']) && preg_match('/^\d{4}-\d{2}$/', (string) $filters['bulan']) === 1 && $filters['bulan'] > $currentMonth) {
            $filters['bulan'] = null;
        }

        $query = Pengaduan::query()
            ->with(['siswa', 'kategori', 'tanggapan.admin'])
            ->latest()
            ->when($filters['search'] !== '', function ($q) use ($filters): void {
                $search = $filters['search'];

                $q->where(function ($builder) use ($search): void {
                    $builder->where('keterangan', 'like', "%{$search}%")
                        ->orWhere('lokasi', 'like', "%{$search}%")
                        ->orWhereHas('siswa', function ($siswaBuilder) use ($search): void {
                            $siswaBuilder->where('nama', 'like', "%{$search}%");
                        });
                });
            })
            ->when(in_array($filters['status'], Pengaduan::statusOptions(), true), fn($q) => $q->where('status', $filters['status']))
            ->when(!empty($filters['tanggal']), fn($q) => $q->whereDate('created_at', $filters['tanggal']))
            ->when(!empty($filters['siswa']), fn($q) => $q->where('nis', $filters['siswa']))
            ->when(!empty($filters['kategori']), fn($q) => $q->where('id_kategori', $filters['kategori']));

        if (!empty($filters['bulan'])) {
            if (preg_match('/^\d{4}-\d{2}$/', $filters['bulan']) === 1) {
                [$tahun, $bulan] = explode('-', $filters['bulan']);
                $query->whereYear('created_at', (int) $tahun)->whereMonth('created_at', (int) $bulan);
            } elseif (ctype_digit((string) $filters['bulan'])) {
                $query->whereMonth('created_at', (int) $filters['bulan']);
            } else {
                $filters['bulan'] = null;
            }
        }

        return view('admin.pengaduan', [
            'daftarPengaduan' => $query->get(),
            'filters' => $filters,
            'statusOptions' => Pengaduan::statusOptions(),
            'opsiSiswa' => Siswa::query()->select('nis', 'nama')->orderBy('nama')->get(),
            'opsiKategori' => Kategori::query()->orderBy('nama_kategori')->get(),
        ]);
    }

    public function registerSiswaPage(Request $request): View
    {
        $search = trim((string) $request->query('search'));

        $daftarSiswa = Siswa::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($builder) use ($search): void {
                    $builder->where('nama', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%")
                        ->orWhere('nisn', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.register-siswa', [
            'jurusan' => self::JURUSAN,
            'kelas' => self::KELAS, // Sekarang array asosiatif ['RPL' => [...], 'TKJ' => [...]]
            'daftarSiswa' => $daftarSiswa,
        ]);
    }

    public function feedback(): View
    {
        return view('admin.feedback', [
            'feedback' => Tanggapan::with(['admin', 'pengaduan.siswa', 'pengaduan.kategori'])->latest()->get(),
        ]);
    }

    public function createAdminPage(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('role') !== 'admin') {
            return redirect()->route('login')->withErrors(['login' => 'Akses ditolak.']);
        }

        $search = trim((string) $request->query('search'));

        $daftarAdmin = Admin::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where('username', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.create-admin', [
            'daftarAdmin' => $daftarAdmin,
        ]);
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        if ($request->session()->get('role') !== 'admin') {
            return redirect()->route('login')->withErrors(['login' => 'Akses ditolak.']);
        }

        $data = $request->validate([
            'username' => ['required', 'string', 'min:3', 'max:50', 'unique:admins,username'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        Admin::create([
            'username' => $data['username'],
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('sukses', 'Akun admin berhasil dibuat.');
    }

    public function editAdmin(Request $request, int $id): View|RedirectResponse
    {
        if ($request->session()->get('role') !== 'admin') {
            return redirect()->route('login')->withErrors(['login' => 'Akses ditolak.']);
        }

        return view('admin.edit-admin', [
            'admin' => Admin::query()->findOrFail($id),
        ]);
    }

    public function updateAdmin(Request $request, int $id): RedirectResponse
    {
        if ($request->session()->get('role') !== 'admin') {
            return redirect()->route('login')->withErrors(['login' => 'Akses ditolak.']);
        }

        $admin = Admin::query()->findOrFail($id);

        $data = $request->validate([
            'username' => ['required', 'string', 'min:3', 'max:50', Rule::unique('admins', 'username')->ignore($admin->id)],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $payload = [
            'username' => $data['username'],
        ];

        if (!empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $admin->update($payload);

        if ((int) session('admin_id') === (int) $admin->id) {
            $request->session()->put('admin_username', $admin->username);
        }

        return redirect()->route('admin.create.admin')->with('sukses', 'Data admin berhasil diperbarui.');
    }

    public function destroyAdmin(Request $request, int $id): RedirectResponse
    {
        if ($request->session()->get('role') !== 'admin') {
            return redirect()->route('login')->withErrors(['login' => 'Akses ditolak.']);
        }

        $admin = Admin::query()->findOrFail($id);

        if ((int) session('admin_id') === (int) $admin->id) {
            return back()->withErrors(['admin' => 'Akun admin yang sedang aktif tidak bisa dihapus.']);
        }

        $admin->delete();

        return back()->with('sukses', 'Akun admin berhasil dihapus.');
    }

    public function storeSiswa(Request $request): RedirectResponse
    {
        if (!Schema::hasColumn('siswa', 'email')) {
            return back()->withErrors([
                'email' => 'Kolom email pada tabel siswa belum tersedia. Jalankan migration terlebih dahulu.',
            ]);
        }

        $data = $request->validate([
            'nis' => ['required', 'numeric', 'digits:8', 'unique:siswa,nis'],
            'nisn' => ['required', 'numeric', 'digits:10', 'unique:siswa,nisn'],
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', 'unique:siswa,email'],
            'jurusan' => ['required', Rule::in(self::JURUSAN)],
            'kelas' => ['required', Rule::in(self::allKelas())], // pakai helper flatten
            'password' => ['required', 'string', 'min:6'],
        ], [
            'nis.required' => 'NIS harus 8 digit angka',
            'nis.numeric' => 'NIS harus 8 digit angka',
            'nis.digits' => 'NIS harus 8 digit angka',
            'nisn.required' => 'NISN harus 10 digit angka',
            'nisn.numeric' => 'NISN harus 10 digit angka',
            'nisn.digits' => 'NISN harus 10 digit angka',
        ]);

        Siswa::create([
            'nis' => $data['nis'],
            'nisn' => $data['nisn'],
            'nama' => $data['nama'],
            'email' => $data['email'] ?? "{$data['nis']}@siswa.local",
            'jurusan' => $data['jurusan'],
            'kelas' => $data['kelas'],
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('sukses', 'Akun siswa berhasil dibuat.');
    }

    public function editSiswa(string $nis): View
    {
        return view('admin.edit-siswa', [
            'siswa' => Siswa::query()->findOrFail($nis),
            'jurusan' => self::JURUSAN,
            'kelas' => self::KELAS,
        ]);
    }

    public function updateSiswa(Request $request, string $nis): RedirectResponse
    {
        $siswa = Siswa::query()->findOrFail($nis);

        $rules = [
            'nisn' => ['required', 'numeric', 'digits:10', Rule::unique('siswa', 'nisn')->ignore($siswa->nis, 'nis')],
            'nama' => ['required', 'string', 'max:255'],
            'jurusan' => ['required', Rule::in(self::JURUSAN)],
            'kelas' => ['required', Rule::in(self::allKelas())],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ];

        if (Schema::hasColumn('siswa', 'email')) {
            $rules['email'] = ['nullable', 'email', 'max:255', Rule::unique('siswa', 'email')->ignore($siswa->nis, 'nis')];
        }

        $data = $request->validate($rules, [
            'nisn.required' => 'NISN harus 10 digit angka',
            'nisn.numeric' => 'NISN harus 10 digit angka',
            'nisn.digits' => 'NISN harus 10 digit angka',
        ]);

        $payload = [
            'nisn' => $data['nisn'],
            'nama' => $data['nama'],
            'jurusan' => $data['jurusan'],
            'kelas' => $data['kelas'],
        ];

        if (array_key_exists('email', $data)) {
            $payload['email'] = $data['email'];
        }

        if (!empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $siswa->update($payload);

        return redirect()->route('admin.register.siswa')->with('sukses', 'Data siswa berhasil diperbarui.');
    }

    public function destroySiswa(string $nis): RedirectResponse
    {
        $siswa = Siswa::query()->findOrFail($nis);
        $siswa->delete();

        return back()->with('sukses', 'Akun siswa berhasil dihapus.');
    }

    public function showPengaduan(int $id_pengaduan): View
    {
        $item = Pengaduan::with(['siswa', 'kategori', 'tanggapan.admin'])->findOrFail($id_pengaduan);

        return view('pengaduan.detail', [
            'item' => $item,
            'isAdmin' => true,
            'isPublic' => false,
        ]);
    }

    public function updateStatus(Request $request, int $id_pengaduan): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Pengaduan::statusOptions())],
        ]);

        $pengaduan = Pengaduan::findOrFail($id_pengaduan);

        $updateData = [
            'status' => $data['status'],
        ];

        if (in_array($data['status'], [Pengaduan::STATUS_PROSES, Pengaduan::STATUS_SELESAI], true)) {
            $updateData['processed_at'] = $pengaduan->processed_at ?? now();
        }

        if ($data['status'] === Pengaduan::STATUS_SELESAI) {
            $updateData['completed_at'] = now();
        }

        if (in_array($data['status'], [Pengaduan::STATUS_DITOLAK, Pengaduan::STATUS_MENUNGGU], true)) {
            $updateData['completed_at'] = null;
        }

        $pengaduan->update($updateData);

        return back()->with('sukses', 'Status pengaduan berhasil diperbarui.');
    }

    public function storeTanggapan(Request $request, int $id_pengaduan): RedirectResponse
    {
        $data = $request->validate([
            'isi_tanggapan' => ['required', 'string', 'min:3'],
            'status' => ['required', Rule::in(Pengaduan::statusOptions())],
            'foto' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $pengaduan = Pengaduan::findOrFail($id_pengaduan);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('tanggapan', 'public');
        }

        Tanggapan::create([
            'id_pengaduan' => $pengaduan->id_pengaduan,
            'admin_id' => session('admin_id'),
            'isi_tanggapan' => $data['isi_tanggapan'],
            'foto' => $fotoPath,
            'status' => $data['status'],
        ]);

        $pengaduan->update([
            'status' => $data['status'],
            'feedback' => $data['isi_tanggapan'],
            'processed_at' => in_array($data['status'], [Pengaduan::STATUS_PROSES, Pengaduan::STATUS_SELESAI], true)
                ? ($pengaduan->processed_at ?? now())
                : $pengaduan->processed_at,
            'completed_at' => $data['status'] === Pengaduan::STATUS_SELESAI ? now() : null,
        ]);

        return back()->with('sukses', 'Tanggapan berhasil ditambahkan.');
    }
}
