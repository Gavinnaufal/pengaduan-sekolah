{{-- create-admin.blade.php --}}
@extends('layouts.app')
@section('judul', 'Buat Admin')
@section('sidebar')
<h3>Menu Admin</h3>
<a href="{{ route('admin.dashboard') }}" class="menu-sidebar"><i class="fa-solid fa-gauge-high"></i><span>Dasbor</span></a>
<a href="{{ route('admin.pengaduan.index') }}" class="menu-sidebar"><i class="fa-solid fa-bullhorn"></i><span>Pengaduan</span></a>
<a href="{{ route('admin.register.siswa') }}" class="menu-sidebar"><i class="fa-solid fa-user-plus"></i><span>Daftarkan Siswa</span></a>
<a href="{{ route('admin.feedback') }}" class="menu-sidebar"><i class="fa-solid fa-comments"></i><span>Tanggapan</span></a>
<a href="{{ route('admin.create.admin') }}" class="menu-sidebar aktif"><i class="fa-solid fa-user-shield"></i><span>Buat Admin</span></a>
@endsection
@section('konten')

{{-- ── FORM BUAT ADMIN BARU ── --}}
<div class="data-card form-centered" data-aos="fade-up">
    <div class="data-head">
        <div>
            <span class="section-chip"><i class="fa-solid fa-user-shield"></i>Akun Admin</span>
            <h3 style="margin-top:10px;">Buat Akun Admin Baru</h3>
        </div>
    </div>
    <form action="{{ route('admin.create.admin.simpan') }}" method="POST" class="form-grid">
        @csrf
        <div>
            <label for="username">Nama Pengguna</label>
            <input id="username" type="text" name="username" value="{{ old('username') }}" required placeholder="Masukkan nama pengguna">
        </div>
        <div>
            <label for="password">Kata Sandi</label>
            <div class="input-password-wrap">
                <input id="password" type="password" name="password" required placeholder="Masukkan kata sandi">
                <button type="button" class="toggle-password" aria-label="Tampilkan kata sandi" data-target="password">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
        </div>
        <div>
            <label for="password_confirmation">Konfirmasi Kata Sandi</label>
            <div class="input-password-wrap">
                <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Ulangi kata sandi">
                <button type="button" class="toggle-password" aria-label="Tampilkan konfirmasi kata sandi" data-target="password_confirmation">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
        </div>
        <div>
            <button type="submit" class="tombol"><i class="fa-solid fa-user-plus"></i>Simpan Admin</button>
        </div>
    </form>
</div>

{{-- ── TABEL DAFTAR ADMIN ── --}}
<div class="data-card" data-aos="fade-up" data-aos-delay="80" style="margin-top: 24px;">
    <div class="data-head">
        <div>
            <span class="section-chip"><i class="fa-solid fa-user-shield"></i>Data Admin</span>
            <h3 style="margin-top:8px;">Daftar Akun Admin Terdaftar</h3>
            <p class="muted" style="margin-top:4px;">Kelola seluruh akun admin yang aktif dalam sistem.</p>
        </div>
        <form method="GET" action="{{ route('admin.create.admin') }}" class="tabel-search-form">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pengguna...">
            <button type="submit" class="tombol"><i class="fa-solid fa-magnifying-glass"></i>Cari</button>
        </form>
    </div>

    <div class="wadah-tabel">
        <table class="table align-middle mb-0 table-create-admin">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pengguna</th>
                    <th>Dibuat Pada</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarAdmin ?? [] as $index => $admin)
                <tr>
                    <td>{{ (isset($daftarAdmin) ? $daftarAdmin->firstItem() : 0) + $index }}</td>
                    <td>
                        <span style="display:flex; align-items:center; gap:8px;">
                            <span class="admin-avatar"><i class="fa-solid fa-user-shield"></i></span>
                            <span style="font-weight:600; color:var(--text-main);">{{ $admin->username }}</span>
                        </span>
                    </td>
                    <td style="color:var(--text-muted); white-space:nowrap; font-size:0.83rem;">
                        {{ $admin->created_at?->format('d M Y, H:i') ?? '-' }}
                    </td>
                    <td>
                        <div class="table-actions">
                            @if(Route::has('admin.admin.edit'))
                            <a href="{{ route('admin.admin.edit', $admin->id) }}" class="tautan-aksi" title="Edit Admin">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </a>
                            @endif
                            @if(Route::has('admin.admin.hapus') && $admin->id !== session('admin_id'))
                            <form action="{{ route('admin.admin.hapus', $admin->id) }}" method="POST" style="margin:0;"
                                onsubmit="return confirm('Yakin ingin menghapus akun admin {{ addslashes($admin->username) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="tautan-aksi danger" title="Hapus Admin">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                            </form>
                            @elseif($admin->id === session('admin_id'))
                            <span class="badge-akun-aktif" title="Ini adalah akun Anda yang sedang aktif">
                                <i class="fa-solid fa-lock"></i> Akun Aktif
                            </span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="text-align:center; padding:40px;">
                        <div class="empty-state">
                            <i class="fa-solid fa-user-slash"></i>
                            <p>Belum ada admin yang terdaftar.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(isset($daftarAdmin))
    {{ $daftarAdmin->links() }}
    @endif
</div>

<script>
    (function() {
        document.querySelectorAll('.toggle-password').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const input = document.getElementById(this.dataset.target);
                const icon  = this.querySelector('i');
                if (!input) return;
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.className = 'fa-solid fa-eye-slash';
                    this.setAttribute('aria-label', 'Sembunyikan kata sandi');
                } else {
                    input.type = 'password';
                    icon.className = 'fa-solid fa-eye';
                    this.setAttribute('aria-label', 'Tampilkan kata sandi');
                }
            });
        });
    })();
</script>

<style>
/* ── Password toggle ── */
.input-password-wrap {
    position: relative;
    display: flex;
    align-items: center;
}
.input-password-wrap input {
    width: 100%;
    padding-right: 2.8rem;
}
.toggle-password {
    position: absolute;
    right: 0.75rem;
    background: none;
    border: none;
    cursor: pointer;
    color: var(--text-light);
    padding: 0;
    font-size: 1rem;
    line-height: 1;
    display: flex;
    align-items: center;
    transition: color 0.2s;
}
.toggle-password:hover { color: var(--primary); }

/* ── Admin avatar icon ── */
.admin-avatar {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: rgba(123,30,58,0.08);
    color: var(--primary);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.72rem;
    flex-shrink: 0;
    border: 1px solid rgba(123,30,58,0.12);
}

/* ── Akun aktif badge ── */
.badge-akun-aktif {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 0.76rem;
    font-weight: 600;
    color: var(--text-muted);
    background: #f3f4f6;
    border: 1px solid var(--border);
    padding: 3px 9px;
    border-radius: 20px;
}

/* ── Search form di data-head ── */
.tabel-search-form {
    display: flex;
    gap: 8px;
    align-items: center;
    flex-shrink: 0;
}
.tabel-search-form input {  
    min-width: 200px;
    padding: 9px 13px;
    border: 1.5px solid #e5e7eb;
    border-radius: var(--radius-sm);
    font-size: 0.85rem;
    font-family: var(--font-main);
    color: var(--text-main);
    background: #fafafa;
    outline: none;
    transition: var(--transition);
}
.tabel-search-form input:focus {
    border-color: var(--primary);
    background: #fff;
    box-shadow: var(--shadow-glow);
}

/* ── Rapikan alignment tabel buat admin ── */
.table-create-admin {
    table-layout: fixed;
    min-width: 760px;
}
.table-create-admin th:nth-child(1),
.table-create-admin td:nth-child(1) {
    width: 64px;
    white-space: nowrap;
}
.table-create-admin th:nth-child(3),
.table-create-admin td:nth-child(3) {
    width: 170px;
    white-space: nowrap;
}
.table-create-admin th:nth-child(4),
.table-create-admin td:nth-child(4) {
    width: 230px;
    white-space: nowrap;
}
.table-create-admin td:nth-child(2) {
    word-break: break-word;
}
</style>

@endsection
