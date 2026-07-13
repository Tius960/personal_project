@extends('perpus.layout')
@section('content')
<div class="page-header">
    <div>
        <h1>Tambah Buku</h1>
        <p class="page-description">Masukkan data buku baru untuk koleksi perpustakaan.</p>
    </div>
</div>
<div class="card">
    <form method="post" action="/buku" class="form-grid">
        @csrf
        <div class="form-group"><label>Judul</label><input type="text" name="judul_buku" maxlength="50" required></div>
        <div class="form-group"><label>Pengarang</label><input type="text" name="pengarang_buku" maxlength="20" required></div>
        <div class="form-group"><label>Penerbit</label><input type="text" name="penerbit_buku" maxlength="20" required></div>
        <div class="form-group"><label>Tahun</label><input type="text" name="tahun_terbit" maxlength="4" pattern="\d{4}" inputmode="numeric" required></div>
        <div class="form-group"><label>Jumlah</label><input type="text" name="jumlah_buku" maxlength="2" pattern="\d{1,2}" inputmode="numeric" required></div>
        <div><button class="btn">Simpan</button></div>
    </form>
</div>
@endsection