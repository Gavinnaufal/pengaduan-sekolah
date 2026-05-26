@extends('layouts.app')

@section('judul', 'Selamat Datang')

@section('konten')
<section class="hero" data-aos="fade-up">
    <span class="section-chip"><i class="fa-solid fa-school"></i>Sistem Resmi</span>
    <h1>Sistem Pengaduan Sekolah</h1>
    <p>Silakan gunakan halaman utama untuk mengakses fitur pelaporan, dasbor siswa, dan dasbor admin.</p>
    <div class="baris-tombol">
        <a href="{{ route('landing') }}" class="tombol tombol-besar"><i class="fa-solid fa-house"></i>Buka Beranda</a>
        <a href="{{ route('login') }}" class="tombol tombol-gelap tombol-besar"><i class="fa-solid fa-right-to-bracket"></i>Masuk</a>
    </div>
</section>
@endsection
