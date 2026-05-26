{{-- buat-pengaduan.blade.php --}}
@extends('layouts.app')
@section('judul', 'Tambah Pengaduan')
@section('sidebar')
<h3>Menu Siswa</h3>
<a href="{{ route('siswa.profil') }}" class="menu-sidebar"><i class="fa-solid fa-user"></i><span>Profil</span></a>
<a href="{{ route('siswa.dashboard') }}" class="menu-sidebar"><i class="fa-solid fa-table-columns"></i><span>Dasbor</span></a>
<a href="{{ route('siswa.pengaduan.buat') }}" class="menu-sidebar aktif"><i class="fa-solid fa-square-plus"></i><span>Tambah Pengaduan</span></a>
<a href="{{ route('siswa.laporan') }}" class="menu-sidebar"><i class="fa-solid fa-file-lines"></i><span>Laporan</span></a>
@endsection
@section('konten')
<div class="data-card form-centered" data-aos="fade-up">
    <div class="data-head">
        <div>
            <span class="section-chip"><i class="fa-solid fa-square-plus"></i>Pengaduan Baru</span>
            <h3 style="margin-top:10px;">Form Tambah Pengaduan</h3>
            <p class="muted" style="margin-top:4px;">Sampaikan kondisi fasilitas sekolah secara detail agar cepat diproses.</p>
        </div>
    </div>
    <form action="{{ route('siswa.pengaduan.simpan') }}" method="POST" enctype="multipart/form-data" class="form-grid">
        @csrf
        <div>
            <label for="id_kategori">Kategori Sarana</label>
            <select id="id_kategori" name="id_kategori" required>
                <option value="">Pilih kategori</option>
                @foreach($kategori->reject(fn($k) => $k->nama_kategori === 'Lainnya') as $item)
                    <option value="{{ $item->id_kategori }}" @selected(old('id_kategori') == $item->id_kategori)>{{ $item->nama_kategori }}</option>
                @endforeach
                @php $lainnya = $kategori->firstWhere('nama_kategori', 'Lainnya') @endphp
                @if($lainnya)
                    <option value="{{ $lainnya->id_kategori }}" @selected(old('id_kategori') == $lainnya->id_kategori)>{{ $lainnya->nama_kategori }}</option>
                @endif
            </select>
        </div>
        <div>
            <label for="tingkat_keparahan">Tingkat Keparahan</label>
            <select id="tingkat_keparahan" name="tingkat_keparahan" required>
                <option value="">Pilih tingkat keparahan</option>
                @foreach($keparahanOptions as $opsi)
                    <option value="{{ $opsi }}" @selected(old('tingkat_keparahan') === $opsi)>{{ ucfirst($opsi) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="lokasi">Lokasi Kejadian</label>
            <input id="lokasi" type="text" name="lokasi" value="{{ old('lokasi') }}" required placeholder="Contoh: Kelas XI LearningX, Toilet DKV, Lapangan Basket, dll.">
        </div>
        <div>
            <label for="keterangan">Keterangan Lengkap</label>
            <textarea id="keterangan" name="keterangan" rows="5" required placeholder="Jelaskan kondisi kerusakan secara detail...">{{ old('keterangan') }}</textarea>
        </div>
        <div>
            <label for="gambar">Unggah Gambar (Opsional)</label>
            <input id="gambar" type="file" name="gambar" accept="image/*">
            <small class="info-meta"><i class="fa-solid fa-circle-info" style="margin-right:4px;"></i>Format: JPG, JPEG, PNG, WEBP — Maksimal 2MB.</small>
        </div>
        <div>
            <button type="submit" class="tombol"><i class="fa-solid fa-paper-plane"></i>Kirim Pengaduan</button>
        </div>
    </form>
</div>
@endsection