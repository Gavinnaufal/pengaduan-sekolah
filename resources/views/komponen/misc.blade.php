{{-- welcome.blade.php --}}
@extends('layouts.app')
@section('judul', 'Selamat Datang')
@section('konten')
<div class="auth-wrap">
    <div class="auth-card" data-aos="zoom-in">
        <span class="section-chip"><i class="fa-solid fa-school"></i>Sistem Resmi</span>
        <h2 class="auth-title" style="margin-top:10px;">Selamat Datang</h2>
        <p class="auth-subtitle">Gunakan halaman utama untuk mengakses fitur pelaporan, dasbor siswa, dan dasbor admin.</p>
        <div class="baris-tombol" style="flex-direction:column; margin-top:12px;">
            <a href="{{ route('landing') }}" class="tombol" style="width:100%;justify-content:center;">
                <i class="fa-solid fa-house"></i>Buka Beranda
            </a>
            <a href="{{ route('login') }}" class="tombol tombol-gelap" style="width:100%;justify-content:center;">
                <i class="fa-solid fa-right-to-bracket"></i>Masuk
            </a>
        </div>
    </div>
</div>
@endsection

{{-- ============================================================ --}}
{{-- register.blade.php --}}
{{-- ============================================================ --}}
@extends('layouts.app')
@section('judul', 'Registrasi Ditutup')
@section('konten')
<div class="auth-wrap">
    <div class="auth-card" data-aos="zoom-in">
        <span class="section-chip" style="background:rgba(220,38,38,0.06);border-color:rgba(220,38,38,0.15);color:#dc2626;">
            <i class="fa-solid fa-lock"></i>Akses Ditutup
        </span>
        <h2 class="auth-title" style="margin-top:10px;">Registrasi Ditutup</h2>
        <p class="auth-subtitle">Akun siswa hanya dapat dibuat oleh admin melalui dasbor admin. Hubungi admin sekolah untuk mendapatkan akun.</p>
        <a href="{{ route('login') }}" class="tombol" style="width:100%;justify-content:center;margin-top:16px;">
            <i class="fa-solid fa-arrow-left"></i>Kembali ke Halaman Masuk
        </a>
    </div>
</div>
@endsection

{{-- ============================================================ --}}
{{-- flash.blade.php (komponen/flash.blade.php) --}}
{{-- ============================================================ --}}
@if(session('sukses'))
    <div class="alert alert-sukses" data-aos="fade-down">
        <span><i class="fa-solid fa-circle-check me-1"></i>{{ session('sukses') }}</span>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-error" data-aos="fade-down">
        <span><i class="fa-solid fa-circle-exclamation me-1"></i>Terjadi kesalahan:</span>
        @foreach($errors->all() as $error)
            <span>{{ $error }}</span>
        @endforeach
    </div>
@endif