@extends('layouts.app')

@section('judul', 'Dasbor Siswa')

@section('sidebar')
<h3>Menu Siswa</h3>
<a href="{{ route('siswa.profil') }}" class="menu-sidebar"><i class="fa-solid fa-user"></i><span>Profil</span></a>
<a href="{{ route('siswa.dashboard') }}" class="menu-sidebar aktif"><i class="fa-solid fa-table-columns"></i><span>Dasbor</span></a>
<a href="{{ route('siswa.pengaduan.buat') }}" class="menu-sidebar"><i class="fa-solid fa-square-plus"></i><span>Tambah Pengaduan</span></a>
<a href="{{ route('siswa.laporan') }}" class="menu-sidebar"><i class="fa-solid fa-file-lines"></i><span>Laporan</span></a>
@endsection

@section('konten')
<div class="filter-bar" data-aos="fade-up">
    <div>
        <span class="section-chip"><i class="fa-solid fa-user-graduate"></i>Siswa</span>
        <h2 class="filter-title" style="margin-top:8px;">Dasbor Siswa</h2>
        <p class="muted">{{ $siswa->nama }} &mdash; {{ $siswa->kelas }} &middot; {{ $siswa->jurusan }}</p>
    </div>
    <a href="{{ route('siswa.pengaduan.buat') }}" class="tombol">
        <i class="fa-solid fa-plus"></i>Tambah Pengaduan
    </a>
</div>

<div class="stats-grid" data-aos="fade-up" data-aos-delay="60">
    <article class="stat-card"><h4>Total</h4><p class="stat-value">{{ $statistik['total'] }}</p></article>
    <article class="stat-card"><h4>Ditolak</h4><p class="stat-value">{{ $statistik['ditolak'] }}</p></article>
    <article class="stat-card"><h4>Menunggu</h4><p class="stat-value">{{ $statistik['menunggu'] }}</p></article>
    <article class="stat-card"><h4>Proses</h4><p class="stat-value">{{ $statistik['proses'] }}</p></article>
    <article class="stat-card"><h4>Selesai</h4><p class="stat-value">{{ $statistik['selesai'] }}</p></article>
</div>

<div class="insight-grid" data-aos="fade-up" data-aos-delay="110">
    <article class="insight-card">
        <span class="section-chip"><i class="fa-solid fa-circle-xmark"></i>Tanggapan Menunggu & Ditolak</span>
        <h3>Laporan Dengan Respons Menunggu & Ditolak</h3>
        <ul class="activity-list" style="margin-top:4px;">
            @forelse($belumDitanggapi as $item)
                <li>
                    <span style="font-weight:600; color:var(--primary);">#{{ $item->id_pengaduan }}</span>
                    &mdash; {{ $item->kategori->nama_kategori ?? $item->jenis_sarana ?? '-' }}
                    <span class="status status-{{ $item->status }}" style="margin-left:6px;">{{ ucfirst($item->status) }}</span>
                </li>
            @empty
                <li style="color:var(--text-muted); font-style:italic;">Semua laporan sudah memiliki tanggapan.</li>
            @endforelse
        </ul>
    </article>

    <article class="activity-card">
        <span class="section-chip"><i class="fa-solid fa-filter"></i>Filter</span>
        <h3>Filter Pengaduan</h3>
        <form method="GET" action="{{ route('siswa.dashboard') }}" class="form-grid" style="margin-top:8px;">
            <div>
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">Semua</option>
                    @foreach($statusOptions as $status)
                        <option value="{{ $status }}" @selected($statusFilter === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="tanggal">Tanggal</label>
                <input type="date" id="tanggal" name="tanggal" value="{{ $tanggalFilter }}" max="{{ now()->toDateString() }}">
            </div>
            <div>
                <label for="tingkat_keparahan">Tingkat Keparahan</label>
                <select id="tingkat_keparahan" name="tingkat_keparahan">
                    <option value="">Semua</option>
                    @foreach($keparahanOptions as $opsi)
                        <option value="{{ $opsi }}" @selected($keparahanFilter === $opsi)>{{ ucfirst($opsi) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-actions">
                <button type="submit" class="tombol"><i class="fa-solid fa-filter"></i>Terapkan</button>
                <a href="{{ route('siswa.dashboard') }}" class="tombol tombol-gelap"><i class="fa-solid fa-rotate"></i>Atur Ulang</a>
            </div>
        </form>
    </article>
</div>

<div class="data-card chart-card" data-aos="fade-up" data-aos-delay="160">
    <div class="data-head">
        <h3>Distribusi Status Pengaduan</h3>
    </div>
    <div class="chart-box">
        <canvas id="siswaChart"></canvas>
    </div>
</div>

<div class="data-card" data-aos="fade-up" data-aos-delay="200">
    <div class="data-head">
        <h3>Daftar Pengaduan Saya</h3>
    </div>

    <div class="wadah-tabel">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Keparahan</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Tanggapan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduan as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td style="white-space:nowrap;">{{ $item->created_at?->format('d M Y H:i') ?? '-' }}</td>
                        <td>{{ $item->kategori->nama_kategori ?? $item->jenis_sarana ?? '-' }}</td>
                        <td>{{ ucfirst($item->tingkat_keparahan) }}</td>
                        <td>{{ $item->lokasi }}</td>
                        <td><span class="status status-{{ $item->status }}">{{ ucfirst($item->status) }}</span></td>
                        <td>{{ optional($item->tanggapan->last())->isi_tanggapan ? \Illuminate\Support\Str::limit($item->tanggapan->last()->isi_tanggapan, 45) : '—' }}</td>
                        <td>
                            <div class="table-actions">
                                <a class="tautan-aksi" href="{{ route('siswa.pengaduan.detail', $item->id_pengaduan) }}">Detail</a>
                                @if(in_array($item->status, ['ditolak', 'menunggu'], true))
                                    <form action="{{ route('siswa.pengaduan.hapus', $item->id_pengaduan) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengaduan ini?');" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="tautan-aksi danger">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align:center; padding:40px;">
                            <div class="empty-state">
                                <i class="fa-solid fa-inbox"></i>
                                <p>Belum ada pengaduan.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const canvas = document.getElementById('siswaChart');
    if (!canvas || typeof Chart === 'undefined') return;
    const s = @json($statistik);
    new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels: ['Ditolak', 'Menunggu', 'Proses', 'Selesai'],
            datasets: [{
                data: [s.ditolak, s.menunggu, s.proses, s.selesai],
                backgroundColor: ['#fee2e2', '#fef9c3', '#dbeafe', '#dcfce7'],
                borderColor:     ['#dc2626', '#ca8a04', '#2563eb', '#16a34a'],
                borderWidth: 1.5,
                hoverOffset: 8,
            }],
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { usePointStyle: true, boxWidth: 8, font: { family: 'Plus Jakarta Sans', size: 12 } },
                },
            },
            cutout: '64%',
        },
    });
})();
</script>
@endpush
