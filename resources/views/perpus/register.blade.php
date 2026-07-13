@extends('perpus.layout')
@section('content')
<div class="page-header">
    <div>
        <h1>Daftar Anggota Baru</h1>
        <p class="page-description">Masukkan data untuk membuat akun anggota Perpustakaan SD Negeri 51.</p>
    </div>
</div>
<div class="card">
    <form method="post" action="/register" class="form-grid">
        @csrf
        <div class="form-group"><label>Username</label><input type="text" name="username_siswa" maxlength="10" required></div>
        <div class="form-group"><label>Password</label><input type="password" name="password_siswa" maxlength="8" required></div>
        <div class="form-group"><label>Nama</label><input type="text" name="nama_siswa" maxlength="50" required></div>
        <div class="form-group"><label>No Telp</label><input type="tel" name="no_telp" maxlength="12" required></div>
        <div class="form-group"><label>Alamat</label><input type="text" name="alamat" maxlength="50" required></div>
        <div class="form-group"><label>Kelas</label><input type="text" name="kelas" maxlength="4" required></div>
        <div><button class="btn">Daftar</button></div>
    </form>
    <p style="margin-top:18px;color:var(--muted);">Sudah punya akun? <a href="/login" style="color:var(--accent);text-decoration:none;">Masuk di sini</a>.</p>
</div>
@endsection