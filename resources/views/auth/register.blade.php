@extends('layouts.app')

@section('judul', 'Registrasi Ditutup')

@section('konten')
<div class="auth-wrap">
    <div class="auth-card" data-aos="zoom-in">
        <h2 class="auth-title">Registrasi Ditutup</h2>
        <p class="auth-subtitle">Akun siswa hanya dapat dibuat oleh admin melalui dasbor admin.</p>
        <a href="{{ route('login') }}" class="tombol"><i class="fa-solid fa-arrow-left"></i>Kembali ke Halaman Masuk</a>
    </div>
</div>
@endsection


