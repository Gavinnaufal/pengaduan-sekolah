@extends('layouts.app')

@section('judul', 'Beranda')

@section('konten')
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
{{-- ── HERO (FULLSCREEN SLIDER) ──────────────────────────── --}}
<section class="hero-slider" id="hero">
    {{-- Slide 1 --}}
    <div class="hero-slide active" style="background-image: url('{{ asset('images/hero-1.jpg') }}')"></div>
    {{-- Slide 2 --}}
    <div class="hero-slide" style="background-image: url('{{ asset('images/hero-2.jpg') }}')"></div>
    {{-- Slide 3 --}}
    <div class="hero-slide" style="background-image: url('{{ asset('images/hero-3.jpg') }}')"></div>

    {{-- Overlay gelap gradient --}}
    <div class="hero-overlay"></div>

    {{-- Konten teks di tengah --}}
    <div class="hero-content" data-aos="fade-up">
        <span class="section-chip hero-chip"><i class="fa-solid fa-school"></i>Website Pengaduan SMKN 7</span>
        <h1>Pelaporan Sarana yang Cepat, Transparan, dan Terukur</h1>
        <p>SMK Negeri 7 Batam Kini memiliki Pelaporan Sarana dengan alur yang jelas, pantau status secara real-time, dan dorong tindak lanjut yang nyata</p>
        <div class="baris-tombol">
            @if(session('role') === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="tombol tombol-besar">
                <i class="fa-solid fa-gauge-high"></i>Buka Dasbor Admin
            </a>
            @elseif(session('role') === 'siswa')
            <a href="{{ route('siswa.dashboard') }}" class="tombol tombol-besar">
                <i class="fa-solid fa-table-columns"></i>Buka Dasbor Siswa
            </a>
            @else
            <a href="{{ route('login') }}" class="tombol tombol-besar">
                <i class="fa-solid fa-right-to-bracket"></i>Masuk Sekarang
            </a>
            @endif
            <a href="#laporan" class="tombol tombol-gelap tombol-besar">
                <i class="fa-solid fa-file-lines"></i>Lihat Laporan Publik
            </a>
        </div>
    </div>

    {{-- Indikator dot --}}
    <div class="hero-dots">
        <span class="hero-dot active" data-index="0"></span>
        <span class="hero-dot" data-index="1"></span>
        <span class="hero-dot" data-index="2"></span>
    </div>

    {{-- Scroll hint --}}
    <div class="hero-scroll-hint">
        <i class="fa-solid fa-chevron-down"></i>
    </div>
</section>

{{-- ── STATISTIK ───────────────────────────────────────────── --}}
<section data-aos="fade-up" data-aos-delay="60">
    <div class="stats-grid landing-stat-grid">
        <article class="stat-card">
            <h4><i class="fa-solid fa-users me-1"></i>Total Siswa</h4>
            <p class="stat-value">{{ $jumlahSiswa }}</p>
        </article>
        <article class="stat-card">
            <h4><i class="fa-solid fa-bullhorn me-1"></i>Total Pengaduan</h4>
            <p class="stat-value">{{ $jumlahPengaduan }}</p>
        </article>
        <article class="stat-card">
            <h4><i class="fa-solid fa-circle-check me-1"></i>Selesai Ditangani</h4>
            <p class="stat-value">{{ $jumlahSelesai }}</p>
        </article>
    </div>
</section>

{{-- ── TENTANG ─────────────────────────────────────────────── --}}
<section id="tentang" data-aos="fade-up" data-aos-delay="80" style="padding-top: 20vh;">
    <div class="insight-grid">
        <article class="insight-card">
            <span class="section-chip"><i class="fa-solid fa-bullseye"></i>Tujuan</span>
            <h3>Meningkatkan Kecepatan Respons Sekolah</h3>
            <p class="muted">Setiap laporan ditangani melalui proses terstandar agar masalah sarana tidak tertunda dan tindakan lebih tepat sasaran.</p>
        </article>
        <article class="activity-card">
            <span class="section-chip"><i class="fa-solid fa-shield-halved"></i>Transparansi</span>
            <h3>Status dan Tanggapan Terbuka</h3>
            <p class="muted">Siswa dan admin dapat memantau progres pengaduan dari awal hingga selesai, sehingga akuntabilitas sekolah tetap terjaga.</p>
        </article>
    </div>
</section>

{{-- ── ALUR ────────────────────────────────────────────────── --}}
<div class="data-card landing-flow-card" id="tata-cara" data-aos="fade-up" data-aos-delay="100">
    <div class="data-head">
        <div>
            <span class="section-chip"><i class="fa-solid fa-route"></i>Tata Cara</span>
            <h3 style="margin-top:8px;">Alur Penggunaan Sistem</h3>
        </div>
    </div>

    <ol class="landing-step-list">
        <li>
            <strong>Kirim Pengaduan</strong>
            <p>Siswa mengisi detail kerusakan dan menambahkan bukti gambar jika diperlukan.</p>
        </li>
        <li>
            <strong>Validasi Admin</strong>
            <p>Admin meninjau kelengkapan data untuk memastikan laporan siap ditindaklanjuti.</p>
        </li>
        <li>
            <strong>Pembaruan Status</strong>
            <p>Status diperbarui sesuai progres pengerjaan agar pelapor mengetahui perkembangan.</p>
        </li>
        <li>
            <strong>Penyelesaian</strong>
            <p>Pengaduan ditutup setelah masalah sarana selesai ditangani dan terdokumentasi.</p>
        </li>
    </ol>
</div>

{{-- ── LAPORAN PUBLIK ──────────────────────────────────────── --}}
<div class="data-card" id="laporan" data-aos="fade-up" data-aos-delay="120">
    <div class="data-head">
        <div>
            <span class="section-chip"><i class="fa-solid fa-table-list"></i>Laporan Publik</span>
            <h3 style="margin-top:8px;">Pantau Pengaduan yang Masuk</h3>
            <p class="muted" style="margin-top:4px;">Lihat seluruh laporan beserta status penanganannya secara transparan.</p>
        </div>
        {{-- ── REVISI 4: Hapus tombol panah atas di dalam tabel ── --}}
    </div>

    <form method="GET" action="{{ route('laporan') }}" class="form-grid form-filter-grid">
        <div>
            <label for="search">Pencarian</label>
            <input id="search" type="text" name="search" value="{{ $search }}" placeholder="Cari pelapor, isi, lokasi, kategori...">
        </div>
        <div>
            <label for="tingkat_keparahan">Tingkat Keparahan</label>
            <select id="tingkat_keparahan" name="tingkat_keparahan">
                <option value="">Semua</option>
                @foreach($keparahanOptions as $opsi)
                <option value="{{ $opsi }}" @selected($tingkatKeparahan===$opsi)>{{ ucfirst($opsi) }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-actions">
            <button type="submit" class="tombol"><i class="fa-solid fa-filter"></i>Filter</button>
            <a href="{{ route('laporan') }}" class="tombol tombol-gelap"><i class="fa-solid fa-rotate"></i>Atur Ulang</a>
        </div>
    </form>

    <div class="wadah-tabel" style="margin-top:20px;">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pelapor</th>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Keparahan</th>
                    <th>Isi</th>
                    <th>Lokasi</th>
                    <th>Foto</th>
                    <th>Status</th>
                    <th>Tanggapan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporan as $index => $item)
                <tr>
                    <td>{{ $laporan->firstItem() + $index }}</td>
                    <td>{{ $item->siswa->nama ?? '-' }}</td>
                    <td style="white-space:nowrap;">{{ $item->created_at?->format('d M Y H:i') ?? '-' }}</td>
                    <td>{{ $item->kategori->nama_kategori ?? $item->jenis_sarana ?? '-' }}</td>
                    <td>{{ ucfirst($item->tingkat_keparahan) }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($item->keterangan, 70) }}</td>
                    <td>{{ $item->lokasi }}</td>
                    <td>
                        @if($item->gambar)
                        <a href="{{ asset('storage/'.$item->gambar) }}" target="_blank" class="tautan-aksi">Lihat</a>
                        @else
                        <span class="muted">—</span>
                        @endif
                    </td>
                    <td><span class="status status-{{ $item->status }}">{{ ucfirst($item->status) }}</span></td>
                    <td>{{ optional($item->tanggapan->last())->isi_tanggapan ? \Illuminate\Support\Str::limit($item->tanggapan->last()->isi_tanggapan, 45) : '—' }}</td>
                    <td><a href="{{ route('laporan.detail', $item->id_pengaduan) }}" class="tautan-aksi">Detail</a></td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" style="text-align:center; padding:40px;">
                        <div class="empty-state">
                            <i class="fa-solid fa-inbox"></i>
                            <p>Belum ada laporan yang ditemukan.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $laporan->links() }}
</div>

{{-- ── CTA BAWAH ───────────────────────────────────────────── --}}
<div class="data-card" data-aos="fade-up" data-aos-delay="140" style="background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); border-color: transparent;">
    <div class="data-head" style="margin-bottom:12px;">
        <h3 style="color:#fff;">Siap Melaporkan Kondisi Sarana?</h3>
    </div>
    <p style="color:rgba(255,255,255,0.75); max-width:520px;">Gunakan halaman pengaduan untuk menyampaikan masalah fasilitas secara detail agar sekolah dapat menindaklanjuti lebih cepat.</p>
    <div class="baris-tombol" style="margin-top:20px;">
        @if(session('role') === 'admin')
        <a href="{{ route('admin.pengaduan.index') }}" class="tombol" style="background:#fff; color:var(--primary);">
            <i class="fa-solid fa-list-check"></i>Kelola Pengaduan
        </a>
        @elseif(session('role') === 'siswa')
        <a href="{{ route('siswa.pengaduan.buat') }}" class="tombol" style="background:#fff; color:var(--primary);">
            <i class="fa-solid fa-plus"></i>Buat Pengaduan
        </a>
        @else
        <a href="{{ route('login') }}" class="tombol" style="background:#fff; color:var(--primary);">
            <i class="fa-solid fa-right-to-bracket"></i>Masuk untuk Mengadu
        </a>
        @endif
        <a href="#laporan" class="tombol" style="background:rgba(255,255,255,0.15); color:#fff; border:1px solid rgba(255,255,255,0.3);">
            <i class="fa-solid fa-table-columns"></i>Lihat Data Publik
        </a>
    </div>
</div>
<script>
    (function() {
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.hero-dot');
        let current = 0;
        let timer;

        function goTo(n) {
            slides[current].classList.remove('active');
            dots[current].classList.remove('active');
            current = (n + slides.length) % slides.length;
            slides[current].classList.add('active');
            dots[current].classList.add('active');
        }

        function next() {
            goTo(current + 1);
        }

        function startAuto() {
            timer = setInterval(next, 5000);
        }

        dots.forEach(dot => {
            dot.addEventListener('click', () => {
                clearInterval(timer);
                goTo(+dot.dataset.index);
                startAuto();
            });
        });

        startAuto();
    })();
</script>

@endsection
