{{-- laporan.blade.php (siswa) --}}
@extends('layouts.app')
@section('judul', 'Laporan Tanggapan')
@section('sidebar')
<h3>Menu Siswa</h3>
<a href="{{ route('siswa.profil') }}" class="menu-sidebar"><i class="fa-solid fa-user"></i><span>Profil</span></a>
<a href="{{ route('siswa.dashboard') }}" class="menu-sidebar"><i class="fa-solid fa-table-columns"></i><span>Dasbor</span></a>
<a href="{{ route('siswa.pengaduan.buat') }}" class="menu-sidebar"><i class="fa-solid fa-square-plus"></i><span>Tambah Pengaduan</span></a>
<a href="{{ route('siswa.laporan') }}" class="menu-sidebar aktif"><i class="fa-solid fa-file-lines"></i><span>Laporan</span></a>
@endsection
@section('konten')
<div class="filter-bar" data-aos="fade-up">
    <div>
        <span class="section-chip"><i class="fa-solid fa-file-lines"></i>Tanggapan</span>
        <h2 class="filter-title" style="margin-top:8px;">Laporan Tanggapan Admin</h2>
    </div>
</div>
<div class="data-card" data-aos="fade-up" data-aos-delay="60">
    <div class="wadah-tabel">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>No</th><th>Tanggal</th><th>Pengaduan</th><th>Penanggap</th><th>Isi Tanggapan</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($feedback as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td style="white-space:nowrap;">{{ $item->created_at?->format('d M Y H:i') ?? '-' }}</td>
                        <td><span style="color:var(--primary); font-weight:600;">#{{ $item->pengaduan->id_pengaduan ?? '-' }}</span> &mdash; {{ $item->pengaduan->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $item->admin->username ?? '-' }}</td>
                        <td>{{ $item->isi_tanggapan }}</td>
                        <td><span class="status status-{{ $item->status }}">{{ ucfirst($item->status) }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;padding:40px;">
                        <div class="empty-state"><i class="fa-solid fa-inbox"></i><p>Belum ada tanggapan dari admin.</p></div>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
