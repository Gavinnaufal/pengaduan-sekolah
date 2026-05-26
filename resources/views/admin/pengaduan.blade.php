{{-- ============================================================
     PENGADUAN ADMIN — pengaduan.blade.php
     ============================================================ --}}
{{-- Simpan sebagai resources/views/admin/pengaduan.blade.php --}}
@extends('layouts.app')
@section('judul', 'Pengaduan Admin')
@section('sidebar')
<h3>Menu Admin</h3>
<a href="{{ route('admin.dashboard') }}" class="menu-sidebar"><i class="fa-solid fa-gauge-high"></i><span>Dasbor</span></a>
<a href="{{ route('admin.pengaduan.index') }}" class="menu-sidebar aktif"><i class="fa-solid fa-bullhorn"></i><span>Pengaduan</span></a>
<a href="{{ route('admin.register.siswa') }}" class="menu-sidebar"><i class="fa-solid fa-user-plus"></i><span>Daftarkan Siswa</span></a>
<a href="{{ route('admin.feedback') }}" class="menu-sidebar"><i class="fa-solid fa-comments"></i><span>Tanggapan</span></a>
<a href="{{ route('admin.create.admin') }}" class="menu-sidebar"><i class="fa-solid fa-user-shield"></i><span>Buat Admin</span></a>
@endsection
@section('konten')
<div class="filter-bar" data-aos="fade-up">
    <div>
        <span class="section-chip"><i class="fa-solid fa-bullhorn"></i>Manajemen</span>
        <h2 class="filter-title" style="margin-top:8px;">Semua Pengaduan</h2>
    </div>
</div>
<div class="data-card" data-aos="fade-up" data-aos-delay="60">
    <div class="data-head"><h3>Filter Pengaduan</h3></div>
    <form method="GET" action="{{ route('admin.pengaduan.index') }}" class="form-grid form-filter-grid">
        <div>
            <label for="search">Pencarian</label>
            <input id="search" type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Nama siswa, isi laporan, lokasi">
        </div>
        <div>
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Semua</option>
                @foreach($statusOptions as $status)
                    <option value="{{ $status }}" @selected(($filters['status'] ?? null) === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="tanggal">Per Tanggal</label>
            <input id="tanggal" type="date" name="tanggal" value="{{ $filters['tanggal'] ?? '' }}" max="{{ now()->toDateString() }}">
        </div>
        <div>
            <label for="bulan">Per Bulan</label>
            <input id="bulan" type="month" name="bulan" value="{{ $filters['bulan'] ?? '' }}" max="{{ now()->format('Y-m') }}">
        </div>
        <div>
            <label for="siswa">Per Siswa</label>
            <select id="siswa" name="siswa">
                <option value="">Semua</option>
                @foreach($opsiSiswa as $item)
                    <option value="{{ $item->nis }}" @selected(($filters['siswa'] ?? null) === $item->nis)>{{ $item->nis }} - {{ $item->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="kategori">Per Kategori</label>
            <select id="kategori" name="kategori">
                <option value="">Semua</option>
                @foreach($opsiKategori as $item)
                    <option value="{{ $item->id_kategori }}" @selected((string)($filters['kategori'] ?? '') === (string)$item->id_kategori)>{{ $item->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-actions">
            <button type="submit" class="tombol"><i class="fa-solid fa-filter"></i>Filter</button>
            <a href="{{ route('admin.pengaduan.index') }}" class="tombol tombol-gelap"><i class="fa-solid fa-rotate"></i>Atur Ulang</a>
        </div>
    </form>
</div>
<div class="data-card" data-aos="fade-up" data-aos-delay="100">
    <div class="data-head"><h3>Daftar Pengaduan</h3></div>
    <div class="wadah-tabel">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th><th>Pelapor</th><th>Tanggal</th><th>Kategori</th>
                    <th>Isi</th><th>Lokasi</th><th>Status</th><th>Tanggapan</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarPengaduan as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->siswa->nama ?? '-' }}</td>
                        <td style="white-space:nowrap;">{{ $item->created_at?->format('d M Y H:i') ?? '-' }}</td>
                        <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($item->keterangan, 65) }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td><span class="status status-{{ $item->status }}">{{ ucfirst($item->status) }}</span></td>
                        <td>{{ optional($item->tanggapan->last())->isi_tanggapan ? \Illuminate\Support\Str::limit($item->tanggapan->last()->isi_tanggapan, 40) : '—' }}</td>
                        <td><a href="{{ route('admin.pengaduan.detail', $item->id_pengaduan) }}" class="tautan-aksi">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="9" style="text-align:center;padding:40px;">
                        <div class="empty-state"><i class="fa-solid fa-inbox"></i><p>Tidak ada data pengaduan untuk filter ini.</p></div>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
