@extends('layouts.app')
@section('judul', 'Detail Pengaduan')
@section('sidebar')
@if($isAdmin)
    <h3>Menu Admin</h3>
    <a href="{{ route('admin.dashboard') }}" class="menu-sidebar"><i class="fa-solid fa-gauge-high"></i><span>Dasbor</span></a>
    <a href="{{ route('admin.pengaduan.index') }}" class="menu-sidebar"><i class="fa-solid fa-bullhorn"></i><span>Pengaduan</span></a>
    <a href="{{ route('admin.register.siswa') }}" class="menu-sidebar"><i class="fa-solid fa-user-plus"></i><span>Daftarkan Siswa</span></a>
    <a href="{{ route('admin.feedback') }}" class="menu-sidebar"><i class="fa-solid fa-comments"></i><span>Tanggapan</span></a>
    <a href="{{ route('admin.create.admin') }}" class="menu-sidebar"><i class="fa-solid fa-user-shield"></i><span>Buat Admin</span></a>
@elseif(!$isPublic)
    <h3>Menu Siswa</h3>
    <a href="{{ route('siswa.profil') }}" class="menu-sidebar"><i class="fa-solid fa-user"></i><span>Profil</span></a>
    <a href="{{ route('siswa.dashboard') }}" class="menu-sidebar"><i class="fa-solid fa-table-columns"></i><span>Dasbor</span></a>
    <a href="{{ route('siswa.pengaduan.buat') }}" class="menu-sidebar"><i class="fa-solid fa-square-plus"></i><span>Tambah Pengaduan</span></a>
    <a href="{{ route('siswa.laporan') }}" class="menu-sidebar"><i class="fa-solid fa-file-lines"></i><span>Laporan</span></a>
@endif
@endsection
@section('konten')
<div class="filter-bar" data-aos="fade-up">
    <div>
        <span class="section-chip"><i class="fa-solid fa-file-lines"></i>Detail</span>
        <h2 class="filter-title" style="margin-top:8px;">Detail Pengaduan</h2>
        <p class="muted">ID: <strong style="color:var(--primary);">#{{ $item->id_pengaduan }}</strong></p>
    </div>
    @if($isAdmin)
        <a href="{{ route('admin.pengaduan.index') }}" class="tombol tombol-gelap"><i class="fa-solid fa-arrow-left"></i>Kembali</a>
    @elseif($isPublic)
        <a href="{{ route('laporan') }}" class="tombol tombol-gelap"><i class="fa-solid fa-arrow-left"></i>Kembali</a>
    @else
        <a href="{{ route('siswa.dashboard') }}" class="tombol tombol-gelap"><i class="fa-solid fa-arrow-left"></i>Kembali</a>
    @endif
</div>

<div class="data-card" data-aos="fade-up" data-aos-delay="60">
    <div class="detail-grid">
        <div>
            <h3>Isi Laporan</h3>
            <p style="color:var(--text-main); font-size:0.95rem; margin-top:10px; margin-bottom:16px; line-height:1.75;">{{ $item->keterangan }}</p>
            <div style="display:grid; gap:8px; margin-top:12px;">
                <p><strong>Tanggal:</strong> {{ $item->created_at?->format('d M Y H:i') ?? '-' }}</p>
                <p><strong>Lokasi:</strong> {{ $item->lokasi }}</p>
                <p><strong>Jenis:</strong> {{ $item->kategori->nama_kategori ?? $item->jenis_sarana ?? '-' }}</p>
                <p><strong>Tingkat Keparahan:</strong> {{ ucfirst($item->tingkat_keparahan) }}</p>
                <p><strong>Status:</strong> <span class="status status-{{ $item->status }}">{{ ucfirst($item->status) }}</span></p>
            </div>
        </div>
        <div>
            <h3>Pelapor</h3>
            <div style="display:grid; gap:8px; margin-top:10px;">
                <p><strong>Nama:</strong> {{ $item->siswa->nama ?? '-' }}</p>
                <p><strong>Kelas:</strong> {{ $item->siswa->kelas ?? '-' }}</p>
                <p><strong>Jurusan:</strong> {{ $item->siswa->jurusan ?? '-' }}</p>
            </div>
            <h3 class="top-gap">Gambar Pengaduan</h3>
            @if($item->gambar)
                <div style="margin-top:12px;">
                    <a href="{{ asset('storage/'.$item->gambar) }}" target="_blank" class="tautan-aksi" style="display:inline-flex; margin-bottom:10px;">
                        <i class="fa-solid fa-expand" style="margin-right:5px;"></i>Buka Gambar Penuh
                    </a>
                    <img src="{{ asset('storage/'.$item->gambar) }}" alt="Gambar Pengaduan" class="preview-image">
                </div>
            @else
                <p class="muted" style="margin-top:10px; font-style:italic;">Tidak ada gambar pada pengaduan ini.</p>
            @endif
        </div>
    </div>
</div>

@if($isAdmin)
<div class="insight-grid" data-aos="fade-up" data-aos-delay="100">
    <article class="activity-card" style="grid-column: 1 / -1;">
        <span class="section-chip"><i class="fa-solid fa-paper-plane"></i>Admin</span>
        <h3>Tambah Tanggapan</h3>
        <form action="{{ route('admin.pengaduan.tanggapan', $item->id_pengaduan) }}" method="POST" enctype="multipart/form-data" class="form-grid form-filter-grid" style="margin-top:8px;">
            @csrf
            <div style="grid-column: 1 / -1;">
                <label for="isi_tanggapan">Isi Tanggapan</label>
                <textarea name="isi_tanggapan" id="isi_tanggapan" rows="4" required placeholder="Tulis tanggapan Anda...">{{ old('isi_tanggapan') }}</textarea>
            </div>
            <div>
                <label for="status_tanggapan">Perbarui Status</label>
                <select name="status" id="status_tanggapan" required>
                    @foreach(\App\Models\Pengaduan::statusOptions() as $status)
                        <option value="{{ $status }}" @selected(old('status', $item->status) === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="foto">Foto Dokumentasi (Opsional)</label>
                <input type="file" id="foto" name="foto" accept="image/*">
            </div>
            <div class="filter-actions">
                <button type="submit" class="tombol"><i class="fa-solid fa-paper-plane"></i>Kirim Tanggapan</button>
            </div>
        </form>
    </article>
</div>
@endif

<div class="data-card" data-aos="fade-up" data-aos-delay="140">
    <div class="data-head">
        <h3>Riwayat Tanggapan</h3>
        <span style="font-size:0.82rem; color:var(--text-muted);">{{ $item->tanggapan->count() }} tanggapan</span>
    </div>
    <div class="wadah-tabel">
        <table class="table align-middle mb-0">
            <thead>
                <tr><th>No</th><th>Penanggap</th><th>Tanggal</th><th>Isi</th><th>Foto</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($item->tanggapan as $index => $tanggapan)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $tanggapan->admin->username ?? '-' }}</td>
                        <td style="white-space:nowrap;">{{ $tanggapan->created_at?->format('d M Y H:i') ?? '-' }}</td>
                        <td>{{ $tanggapan->isi_tanggapan }}</td>
                        <td>
                            @if($tanggapan->foto)
                                <a href="{{ asset('storage/'.$tanggapan->foto) }}" target="_blank" class="tautan-aksi">Lihat</a>
                            @else —
                            @endif
                        </td>
                        <td><span class="status status-{{ $tanggapan->status }}">{{ ucfirst($tanggapan->status) }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" style="text-align:center;padding:36px;">
                        <div class="empty-state"><i class="fa-regular fa-comment-dots"></i><p>Belum ada tanggapan.</p></div>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
