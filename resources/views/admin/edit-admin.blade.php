@extends('layouts.app')
@section('judul', 'Edit Admin')
@section('sidebar')
<h3>Menu Admin</h3>
<a href="{{ route('admin.dashboard') }}" class="menu-sidebar"><i class="fa-solid fa-gauge-high"></i><span>Dasbor</span></a>
<a href="{{ route('admin.pengaduan.index') }}" class="menu-sidebar"><i class="fa-solid fa-bullhorn"></i><span>Pengaduan</span></a>
<a href="{{ route('admin.register.siswa') }}" class="menu-sidebar"><i class="fa-solid fa-user-plus"></i><span>Daftarkan Siswa</span></a>
<a href="{{ route('admin.feedback') }}" class="menu-sidebar"><i class="fa-solid fa-comments"></i><span>Tanggapan</span></a>
<a href="{{ route('admin.create.admin') }}" class="menu-sidebar aktif"><i class="fa-solid fa-user-shield"></i><span>Buat Admin</span></a>
@endsection
@section('konten')
<div class="data-card form-centered" data-aos="fade-up">
    <div class="data-head">
        <div>
            <span class="section-chip"><i class="fa-solid fa-pen-to-square"></i>Edit Admin</span>
            <h3 style="margin-top:10px;">Perbarui Data Admin</h3>
            <p class="muted" style="margin-top:4px;">Kosongkan password bila tidak ingin mengganti kata sandi.</p>
        </div>
    </div>

    <form action="{{ route('admin.admin.update', $admin->id) }}" method="POST" class="form-grid">
        @csrf
        @method('PUT')
        <div>
            <label for="username">Nama Pengguna</label>
            <input id="username" type="text" name="username" value="{{ old('username', $admin->username) }}" required>
        </div>
        <div>
            <label for="password">Password Baru <span class="muted" style="font-weight:400;">(Opsional)</span></label>
            <div class="input-password-wrap">
                <input id="password" type="password" name="password" placeholder="Isi jika ingin mengganti password">
                <button type="button" class="toggle-password" aria-label="Tampilkan kata sandi" data-target="password">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
        </div>
        <div>
            <label for="password_confirmation">Konfirmasi Password Baru</label>
            <div class="input-password-wrap">
                <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi password baru">
                <button type="button" class="toggle-password" aria-label="Tampilkan konfirmasi kata sandi" data-target="password_confirmation">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
            <button type="submit" class="tombol"><i class="fa-solid fa-floppy-disk"></i>Simpan Perubahan</button>
            <a href="{{ route('admin.create.admin') }}" class="tautan-aksi"><i class="fa-solid fa-arrow-left"></i>Kembali</a>
        </div>
    </form>
</div>

<script>
    (function() {
        document.querySelectorAll('.toggle-password').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const input = document.getElementById(this.dataset.target);
                const icon = this.querySelector('i');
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

    .toggle-password:hover {
        color: var(--primary);
    }
</style>
@endsection