{{-- register-siswa.blade.php --}}
@extends('layouts.app')
@section('judul', 'Daftarkan Siswa')
@section('sidebar')
<h3>Menu Admin</h3>
<a href="{{ route('admin.dashboard') }}" class="menu-sidebar"><i class="fa-solid fa-gauge-high"></i><span>Dasbor</span></a>
<a href="{{ route('admin.pengaduan.index') }}" class="menu-sidebar"><i class="fa-solid fa-bullhorn"></i><span>Pengaduan</span></a>
<a href="{{ route('admin.register.siswa') }}" class="menu-sidebar aktif"><i class="fa-solid fa-user-plus"></i><span>Daftarkan Siswa</span></a>
<a href="{{ route('admin.feedback') }}" class="menu-sidebar"><i class="fa-solid fa-comments"></i><span>Tanggapan</span></a>
<a href="{{ route('admin.create.admin') }}" class="menu-sidebar"><i class="fa-solid fa-user-shield"></i><span>Buat Admin</span></a>
@endsection
@section('konten')

{{-- ── FORM TAMBAH SISWA ── --}}
<div class="data-card form-centered" data-aos="fade-up">
    <div class="data-head">
        <div>
            <span class="section-chip"><i class="fa-solid fa-user-plus"></i>Registrasi Siswa</span>
            <h3 style="margin-top:10px;">Daftarkan Akun Siswa</h3>
            <p class="muted" style="margin-top:4px;">Tambahkan akun siswa baru dengan data identitas lengkap.</p>
        </div>
    </div>
    <form action="{{ route('admin.siswa.simpan') }}" method="POST" class="form-grid">
        @csrf
        <div>
            <label for="nis">NIS</label>
            <input id="nis" type="text" name="nis" value="{{ old('nis') }}" required placeholder="Nomor Induk Siswa" maxlength="8">
        </div>
        <div>
            <label for="nisn">NISN</label>
            <input id="nisn" type="text" name="nisn" value="{{ old('nisn') }}" required placeholder="Nomor Induk Siswa Nasional" maxlength="10">
        </div>
        <div>
            <label for="nama">Nama Lengkap</label>
            <input id="nama" type="text" name="nama" value="{{ old('nama') }}" required placeholder="Masukkan nama lengkap">
        </div>
        <div>
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email siswa">
        </div>
        <div>
            <label for="jurusan">Jurusan</label>
            <select id="jurusan" name="jurusan" required>
                <option value="">Pilih jurusan</option>
                @foreach($jurusan as $item)
                <option value="{{ $item }}" @selected(old('jurusan')===$item)>{{ $item }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="kelas">Kelas</label>
            <select id="kelas" name="kelas" required disabled>
                <option value="">Pilih jurusan terlebih dahulu</option>
                @foreach($kelas as $jurusanKey => $daftarKelas)
                @foreach($daftarKelas as $item)
                <option
                    value="{{ $item }}"
                    data-jurusan="{{ $jurusanKey }}"
                    class="opsi-kelas"
                    style="display:none"
                    @selected(old('kelas')===$item)>{{ $item }}</option>
                @endforeach
                @endforeach
            </select>
        </div>
        <div>
            <label for="password">Kata Sandi</label>
            <div class="input-password-wrap">
                <input id="password" type="password" name="password" required placeholder="Masukkan kata sandi awal">
                <button type="button" class="toggle-password" aria-label="Tampilkan kata sandi" data-target="password">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
        </div>
        <div>
            <button type="submit" class="tombol"><i class="fa-solid fa-floppy-disk"></i>Simpan Akun Siswa</button>
        </div>
    </form>
</div>

{{-- ── TABEL DAFTAR SISWA ── --}}
<div class="data-card" data-aos="fade-up" data-aos-delay="80" style="margin-top: 24px;">
    <div class="data-head">
        <div>
            <span class="section-chip"><i class="fa-solid fa-users"></i>Data Siswa</span>
            <h3 style="margin-top:8px;">Daftar Akun Siswa Terdaftar</h3>
            <p class="muted" style="margin-top:4px;">Kelola seluruh akun siswa yang telah terdaftar dalam sistem.</p>
        </div>
        <form method="GET" action="{{ route('admin.register.siswa') }}" class="tabel-search-form">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, NIS, NISN...">
            <button type="submit" class="tombol"><i class="fa-solid fa-magnifying-glass"></i>Cari</button>
        </form>
    </div>

    <div class="wadah-tabel">
        <table class="table align-middle mb-0 table-register-siswa">
            <thead>
                <tr>
                    <th>No</th>
                    <th>NIS</th>
                    <th>NISN</th>
                    <th>Nama Lengkap</th>
                    <th>Jurusan</th>
                    <th>Kelas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarSiswa ?? [] as $index => $siswa)
                <tr>
                    <td>{{ (isset($daftarSiswa) ? $daftarSiswa->firstItem() : 0) + $index }}</td>
                    <td><span class="kode-tag kode-primer">{{ $siswa->nis }}</span></td>
                    <td><span class="kode-tag">{{ $siswa->nisn }}</span></td>
                    <td style="font-weight:600; color:var(--text-main);">{{ $siswa->nama }}</td>
                    <td>{{ $siswa->jurusan }}</td>
                    <td>{{ $siswa->kelas }}</td>
                    <td>
                        <div class="table-actions">
                            @if(Route::has('admin.siswa.edit'))
                            <a href="{{ route('admin.siswa.edit', $siswa->nis) }}" class="tautan-aksi" title="Edit Data">
                                <i class="fa-solid fa-pen-to-square"></i> Edit
                            </a>
                            @endif
                            @if(Route::has('admin.siswa.hapus'))
                            <form action="{{ route('admin.siswa.hapus', $siswa->nis) }}" method="POST" style="margin:0;"
                                onsubmit="return confirm('Yakin ingin menghapus akun siswa {{ addslashes($siswa->nama) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="tautan-aksi danger" title="Hapus Akun">
                                    <i class="fa-solid fa-trash"></i> Hapus
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align:center; padding:40px;">
                        <div class="empty-state">
                            <i class="fa-solid fa-users-slash"></i>
                            <p>Belum ada siswa yang terdaftar.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(isset($daftarSiswa))
    {{ $daftarSiswa->links() }}
    @endif
</div>

<script>
    (function() {
        // ── Jurusan → Kelas filter ──
        const jurusanSelect = document.getElementById('jurusan');
        const kelasSelect   = document.getElementById('kelas');
        const semuaOpsi     = Array.from(document.querySelectorAll('.opsi-kelas'));

        function filterKelas(jurusanDipilih) {
            kelasSelect.innerHTML = '';
            const placeholder = document.createElement('option');
            placeholder.value = '';
            if (!jurusanDipilih) {
                placeholder.textContent = 'Pilih jurusan terlebih dahulu';
                kelasSelect.appendChild(placeholder);
                kelasSelect.disabled = true;
                return;
            }
            placeholder.textContent = 'Pilih kelas';
            kelasSelect.appendChild(placeholder);
            semuaOpsi.filter(o => o.dataset.jurusan === jurusanDipilih).forEach(o => {
                const clone = o.cloneNode(true);
                clone.style.display = '';
                kelasSelect.appendChild(clone);
            });
            kelasSelect.disabled = false;
        }

        filterKelas(jurusanSelect.value);
        const oldKelas = @json(old('kelas'));
        if (oldKelas) kelasSelect.value = oldKelas;
        jurusanSelect.addEventListener('change', function() { filterKelas(this.value); });

        // ── Toggle password ──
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

/* ── Kode tag (NIS / NISN) ── */
.kode-tag {
    display: inline-block;
    font-size: 0.8rem;
    font-weight: 600;
    font-family: ui-monospace, 'Cascadia Code', monospace;
    background: #f3f4f6;
    color: var(--text-muted);
    padding: 2px 8px;
    border-radius: 6px;
    border: 1px solid var(--border);
    letter-spacing: 0.03em;
}
.kode-tag.kode-primer {
    background: rgba(123,30,58,0.06);
    color: var(--primary);
    border-color: rgba(123,30,58,0.15);
}

/* ── Search form di data-head ── */
.tabel-search-form {
    display: flex;
    gap: 8px;
    align-items: center;
    flex-shrink: 0;
}
.tabel-search-form input {
    min-width: 220px;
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

/* ── Rapikan alignment tabel register siswa ── */
.table-register-siswa {
    table-layout: fixed;
    min-width: 980px;
}
.table-register-siswa th:nth-child(1),
.table-register-siswa td:nth-child(1) {
    width: 64px;
    white-space: nowrap;
}
.table-register-siswa th:nth-child(2),
.table-register-siswa td:nth-child(2) {
    width: 130px;
}
.table-register-siswa th:nth-child(3),
.table-register-siswa td:nth-child(3) {
    width: 140px;
}
.table-register-siswa th:nth-child(5),
.table-register-siswa td:nth-child(5) {
    width: 110px;
}
.table-register-siswa th:nth-child(6),
.table-register-siswa td:nth-child(6) {
    width: 130px;
}
.table-register-siswa th:nth-child(7),
.table-register-siswa td:nth-child(7) {
    width: 210px;
    white-space: nowrap;
}
.table-register-siswa td:nth-child(4) {
    word-break: break-word;
}
</style>

@endsection
