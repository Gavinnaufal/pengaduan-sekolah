{{-- profile.blade.php --}}
@extends('layouts.app')
@section('judul', 'Profil Siswa')
@section('sidebar')
<h3>Menu Siswa</h3>
<a href="{{ route('siswa.profil') }}" class="menu-sidebar aktif"><i class="fa-solid fa-user"></i><span>Profil</span></a>
<a href="{{ route('siswa.dashboard') }}" class="menu-sidebar"><i class="fa-solid fa-table-columns"></i><span>Dasbor</span></a>
<a href="{{ route('siswa.pengaduan.buat') }}" class="menu-sidebar"><i class="fa-solid fa-square-plus"></i><span>Tambah Pengaduan</span></a>
<a href="{{ route('siswa.laporan') }}" class="menu-sidebar"><i class="fa-solid fa-file-lines"></i><span>Laporan</span></a>
@endsection
@section('konten')
<div class="filter-bar" data-aos="fade-up">
    <div>
        <span class="section-chip"><i class="fa-solid fa-user"></i>Akun</span>
        <h2 class="filter-title" style="margin-top:8px;">Profil Saya</h2>
    </div>
</div>
<div class="data-card" data-aos="fade-up" data-aos-delay="60">
    <div style="display:flex; align-items:center; gap:18px; margin-bottom:28px; padding-bottom:24px; border-bottom:1px solid var(--border);">
        <div style="width:60px;height:60px;background:rgba(123,30,58,0.08);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
            <i class="fa-solid fa-user-graduate" style="font-size:1.5rem;color:var(--primary);"></i>
        </div>
        <div>
            <h3 style="color:var(--text-main);">{{ $siswa->nama }}</h3>
            <p class="muted" style="font-size:0.87rem;">{{ $siswa->kelas }} &middot; {{ $siswa->jurusan }}</p>
        </div>
    </div>
    <div class="profile-grid">
        <article class="profile-item">
            <span>NIS</span>
            <strong>{{ $siswa->nis }}</strong>
        </article>
        <article class="profile-item">
            <span>NISN</span>
            <strong>{{ $siswa->nisn }}</strong>
        </article>
        <article class="profile-item">
            <span>Nama Lengkap</span>
            <strong>{{ $siswa->nama }}</strong>
        </article>
        <article class="profile-item">
            <span>Email</span>
            <strong>{{ $siswa->email ?? '—' }}</strong>
        </article>
        <article class="profile-item">
            <span>Kelas</span>
            <strong>{{ $siswa->kelas }}</strong>
        </article>
        <article class="profile-item">
            <span>Jurusan</span>
            <strong>{{ $siswa->jurusan }}</strong>
        </article>
    </div>
</div>
@endsection