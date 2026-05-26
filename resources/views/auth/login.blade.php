@extends('layouts.app')

@section('judul', 'Masuk')

@section('konten')
<div class="auth-wrap">
    <div class="auth-card" data-aos="zoom-in">
        <div style="margin-bottom:8px;">
            <span class="section-chip"><i class="fa-solid fa-school"></i>Sistem Pengaduan</span>
        </div>
        <h2 class="auth-title">Masuk ke Sistem</h2>
        <p class="auth-subtitle">Pilih peran dan masuk menggunakan akun yang telah dibuat oleh admin.</p>

        <form action="{{ route('login.proses') }}" method="POST" class="form-grid" id="login-form" style="margin-top:16px;">
            @csrf
            <div>
                <label for="role">Masuk Sebagai</label>
                <select id="role" name="role" required>
                    <option value="">Pilih peran</option>
                    <option value="siswa" @selected(old('role') === 'siswa')>Siswa</option>
                    <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                </select>
            </div>

            <div id="field-admin" class="field-hidden">
                <label for="identitas-admin">Nama Pengguna</label>
                <input id="identitas-admin" type="text" name="identitas" value="{{ old('role') === 'admin' ? old('identitas') : '' }}" placeholder="Masukkan nama pengguna">
            </div>

            <div id="field-siswa" class="field-hidden">
                <label for="identitas-siswa">NIS / NISN / Email</label>
                <input id="identitas-siswa" type="text" name="identitas" value="{{ old('role') === 'siswa' ? old('identitas') : '' }}" placeholder="Masukkan NIS, NISN, atau email">
            </div>

            <div>
                <label for="password">Kata Sandi</label>
                {{-- ── REVISI 5: Tombol mata untuk tampilkan/sembunyikan password ── --}}
                <div class="input-password-wrap">
                    <input id="password" type="password" name="password" required placeholder="Masukkan kata sandi">
                    <button type="button" class="toggle-password" aria-label="Tampilkan kata sandi" data-target="password">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="tombol" style="width:100%; justify-content:center; padding:13px; margin-top:4px;">
                <i class="fa-solid fa-right-to-bracket"></i>Masuk
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const roleSelect   = document.getElementById('role');
    const adminField   = document.getElementById('field-admin');
    const siswaField   = document.getElementById('field-siswa');
    const adminInput   = document.getElementById('identitas-admin');
    const siswaInput   = document.getElementById('identitas-siswa');

    function setRoleState(role) {
        adminField.classList.toggle('field-hidden', role !== 'admin');
        siswaField.classList.toggle('field-hidden', role !== 'siswa');
        adminInput.required = role === 'admin';
        adminInput.disabled = role !== 'admin';
        siswaInput.required = role === 'siswa';
        siswaInput.disabled = role !== 'siswa';
        if (role === 'admin') siswaInput.value = '';
        else if (role === 'siswa') adminInput.value = '';
        else { adminInput.value = ''; siswaInput.value = ''; }
    }

    setRoleState(roleSelect.value);
    roleSelect.addEventListener('change', function () { setRoleState(this.value); });

    // ── Toggle mata password ──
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
        color: var(--muted, #94a3b8);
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
@endpush