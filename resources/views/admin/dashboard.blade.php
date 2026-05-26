@extends('layouts.app')

@section('judul', 'Dasbor Admin')

@section('sidebar')
<h3>Menu Admin</h3>
<a href="{{ route('admin.dashboard') }}" class="menu-sidebar aktif"><i class="fa-solid fa-gauge-high"></i><span>Dasbor</span></a>
<a href="{{ route('admin.pengaduan.index') }}" class="menu-sidebar"><i class="fa-solid fa-bullhorn"></i><span>Pengaduan</span></a>
<a href="{{ route('admin.register.siswa') }}" class="menu-sidebar"><i class="fa-solid fa-user-plus"></i><span>Daftarkan Siswa</span></a>
<a href="{{ route('admin.feedback') }}" class="menu-sidebar"><i class="fa-solid fa-comments"></i><span>Tanggapan</span></a>
<a href="{{ route('admin.create.admin') }}" class="menu-sidebar"><i class="fa-solid fa-user-shield"></i><span>Buat Admin</span></a>
@endsection

@section('konten')
@php($totalPengaduan = $ringkasan['ditolak'] + $ringkasan['menunggu'] + $ringkasan['proses'] + $ringkasan['selesai'])

<div class="filter-bar" data-aos="fade-up">
    <div>
        <span class="section-chip"><i class="fa-solid fa-gauge-high"></i>Panel Admin</span>
        <h2 class="filter-title" style="margin-top:8px;">Dasbor Admin</h2>
        <p class="muted">Kelola pengaduan siswa, status, dan tanggapan dalam satu panel terintegrasi.</p>
    </div>
</div>

<div class="stats-grid" data-aos="fade-up" data-aos-delay="60">
    <article class="stat-card">
        <h4>Total</h4>
        <p class="stat-value">{{ $totalPengaduan }}</p>
    </article>
    <article class="stat-card">
        <h4>Ditolak</h4>
        <p class="stat-value">{{ $ringkasan['ditolak'] }}</p>
    </article>
    <article class="stat-card">
        <h4>Menunggu</h4>
        <p class="stat-value">{{ $ringkasan['menunggu'] }}</p>
    </article>
    <article class="stat-card">
        <h4>Proses</h4>
        <p class="stat-value">{{ $ringkasan['proses'] }}</p>
    </article>
    <article class="stat-card">
        <h4>Selesai</h4>
        <p class="stat-value">{{ $ringkasan['selesai'] }}</p>
    </article>
</div>

<div class="insight-grid" data-aos="fade-up" data-aos-delay="120">
    <article class="insight-card">
        <span class="section-chip"><i class="fa-solid fa-bullhorn"></i>Pengaduan</span>
        <h3>Kelola Pengaduan</h3>
        <p class="muted">Gunakan filter gabungan berdasarkan status, tanggal, bulan, siswa, dan kategori untuk monitoring lebih akurat.</p>
        <div style="margin-top:auto; padding-top:12px;">
            <a href="{{ route('admin.pengaduan.index') }}" class="tombol">
                <i class="fa-solid fa-arrow-up-right-from-square"></i>Buka Halaman Pengaduan
            </a>
        </div>
    </article>

    <article class="activity-card">
        <span class="section-chip"><i class="fa-solid fa-user-plus"></i>Registrasi</span>
        <h3>Daftarkan Siswa</h3>
        <p class="muted">Tambahkan akun siswa baru dengan data identitas lengkap langsung dari dasbor admin.</p>
        <div style="margin-top:auto; padding-top:12px;">
            <a href="{{ route('admin.register.siswa') }}" class="tombol">
                <i class="fa-solid fa-address-card"></i>Buka Form Siswa
            </a>
        </div>
    </article>
</div>

<div class="data-card chart-card" data-aos="fade-up" data-aos-delay="180">
    <div class="data-head">
        <div>
            <h3>Visual Status Pengaduan</h3>
            <p class="muted" style="margin-top:3px;">Distribusi pengaduan berdasarkan status terkini.</p>
        </div>
    </div>
    <div class="chart-box">
        <canvas id="adminChart"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const canvas = document.getElementById('adminChart');
    if (!canvas || typeof Chart === 'undefined') return;

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: ['Ditolak', 'Menunggu', 'Proses', 'Selesai'],
            datasets: [{
                label: 'Jumlah Pengaduan',
                data: [
                    {{ (int) $ringkasan['ditolak'] }},
                    {{ (int) $ringkasan['menunggu'] }},
                    {{ (int) $ringkasan['proses'] }},
                    {{ (int) $ringkasan['selesai'] }}
                ],
                backgroundColor: ['#fee2e2', '#fef9c3', '#dbeafe', '#dcfce7'],
                borderColor:     ['#dc2626', '#ca8a04', '#2563eb', '#16a34a'],
                borderWidth: 1.5,
                borderRadius: 10,
                maxBarThickness: 48,
            }],
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(107,114,128,0.1)' },
                    ticks: { precision: 0, font: { family: 'Plus Jakarta Sans', size: 12 } },
                },
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Plus Jakarta Sans', size: 12 } },
                },
            },
        },
    });
})();
</script>
@endpush
