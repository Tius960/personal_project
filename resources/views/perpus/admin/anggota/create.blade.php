@extends('perpus.layout')
@section('content')
<div class="page-header">
    <div>
        <h1>Tambah Anggota</h1>
        <p class="page-description">Tambahkan anggota baru berdasarkan data siswa yang sudah terdaftar.</p>
    </div>
</div>
<div class="card">
    <form method="post" action="/admin/anggota" class="form-grid">
        @csrf
        <div class="form-group"><label>Username</label><input type="text" name="username_siswa" value="{{ old('username_siswa') }}" maxlength="10" required></div>
        <div class="form-group"><label>Password</label><input type="password" name="password_siswa" maxlength="8" required></div>
        <div class="form-group"><label>Nama</label><input type="text" name="nama_siswa" value="{{ old('nama_siswa') }}" maxlength="50" required></div>
        <div class="form-group"><label>No Telp</label><input type="tel" name="no_telp" value="{{ old('no_telp') }}" maxlength="12" required></div>
        <div class="form-group"><label>Alamat</label><input type="text" name="alamat" value="{{ old('alamat') }}" maxlength="50" required></div>
        <div class="form-group"><label>Kelas</label><input type="text" name="kelas" value="{{ old('kelas') }}" maxlength="4" required></div>
        <div><button class="btn">Simpan</button></div>
    </form>
</div>
@endsection