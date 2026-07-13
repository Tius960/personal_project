@extends('perpus.layout')
@section('content')
<div class="page-header">
    <div>
        <h1>Halaman Siswa</h1>
        <p class="page-description">Akses cepat untuk melihat buku, mencatat pinjaman, dan melihat riwayat Anda.</p>
    </div>
</div>
<div class="card-grid">
    <a class="card" href="/siswa/buku"><h3>Lihat Buku</h3><p>Telusuri koleksi buku yang tersedia.</p></a>
    <a class="card" href="/siswa/peminjaman/create"><h3>Entry Peminjaman</h3><p>Catat permintaan pinjaman buku baru.</p></a>
    <a class="card" href="/siswa/kunjungan/create"><h3>Isi Kunjungan</h3><p>Catat kunjungan anggota ke perpustakaan.</p></a>
    <a class="card" href="/siswa/peminjaman"><h3>Riwayat Peminjaman</h3><p>Lihat semua peminjaman yang sudah tercatat.</p></a>
</div>
@endsection