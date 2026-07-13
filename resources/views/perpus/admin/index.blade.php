@extends('perpus.layout')
@section('content')
<div class="page-header">
    <div>
        <h1>{{ session('role') === 'kepala_sekolah' ? 'Dashboard Kepala Sekolah' : 'Dashboard Admin' }}</h1>
        <p class="page-description">Pilih area untuk mengelola data anggota, buku, peminjaman, dan kunjungan.</p>
    </div>
</div>
<div class="card-grid">
    <a class="card" href="/admin/anggota"><h3>Kelola Anggota</h3><p>Daftar anggota yang terdaftar dan tambahkan anggota baru.</p></a>
    <a class="card" href="/admin/anggota/cetak"><h3>Cetak Kartu Anggota</h3><p>Cetak kartu anggota perpustakaan untuk setiap anggota yang ada.</p></a>
    <a class="card" href="/buku"><h3>Kelola Buku</h3><p>Masukkan dan lihat data buku yang tersedia di perpustakaan.</p></a>
    <a class="card" href="/peminjaman"><h3>Kelola Peminjaman</h3><p>Catat peminjaman dan lihat daftar peminjaman aktif.</p></a>
    <a class="card" href="/peminjaman/create"><h3>Tambah Peminjaman</h3><p>Catat peminjaman buku baru untuk anggota perpustakaan.</p></a>
    <a class="card" href="/kunjungan"><h3>Kunjungan Anggota</h3><p>Lihat catatan kunjungan siswa ke perpustakaan.</p></a>
    <a class="card" href="/kunjungan/create"><h3>Catat Kunjungan</h3><p>Catat kunjungan anggota ke perpustakaan dengan cepat.</p></a>
</div>
@endsection