{{-- ============================================================
     FEEDBACK ADMIN — feedback.blade.php
     ============================================================ --}}
@extends('layouts.app')
@section('judul', 'Tanggapan Admin')
@section('sidebar')
<h3>Menu Admin</h3>
<a href="{{ route('admin.dashboard') }}" class="menu-sidebar"><i class="fa-solid fa-gauge-high"></i><span>Dasbor</span></a>
<a href="{{ route('admin.pengaduan.index') }}" class="menu-sidebar"><i class="fa-solid fa-bullhorn"></i><span>Pengaduan</span></a>
<a href="{{ route('admin.register.siswa') }}" class="menu-sidebar"><i class="fa-solid fa-user-plus"></i><span>Daftarkan Siswa</span></a>
<a href="{{ route('admin.feedback') }}" class="menu-sidebar aktif"><i class="fa-solid fa-comments"></i><span>Tanggapan</span></a>
<a href="{{ route('admin.create.admin') }}" class="menu-sidebar"><i class="fa-solid fa-user-shield"></i><span>Buat Admin</span></a>
@endsection
@section('konten')
<div class="filter-bar" data-aos="fade-up">
    <div>
        <span class="section-chip"><i class="fa-solid fa-comments"></i>Riwayat</span>
        <h2 class="filter-title" style="margin-top:8px;">Semua Tanggapan</h2>
    </div>
</div>
<div class="data-card" data-aos="fade-up" data-aos-delay="60">
    <div class="wadah-tabel">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>No</th><th>Admin</th><th>Tanggal</th><th>ID Pengaduan</th><th>Pelapor</th><th>Isi Tanggapan</th><th>Foto</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($feedback as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->admin->username ?? '-' }}</td>
                        <td style="white-space:nowrap;">{{ $item->created_at?->format('d M Y H:i') ?? '-' }}</td>
                        <td>
                            @if($item->pengaduan)
                                <a href="{{ route('admin.pengaduan.detail', $item->pengaduan->id_pengaduan) }}" class="tautan-aksi">#{{ $item->pengaduan->id_pengaduan }}</a>
                            @else —
                            @endif
                        </td>
                        <td>{{ $item->pengaduan->siswa->nama ?? '-' }}</td>
                        <td>{{ $item->isi_tanggapan }}</td>
                        <td>
                            @if($item->foto)
                                <a href="{{ asset('storage/'.$item->foto) }}" target="_blank" class="tautan-aksi">Lihat</a>
                            @else —
                            @endif
                        </td>
                        <td><span class="status status-{{ $item->status }}">{{ ucfirst($item->status) }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="8" style="text-align:center;padding:40px;">
                        <div class="empty-state"><i class="fa-solid fa-inbox"></i><p>Belum ada data tanggapan.</p></div>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
