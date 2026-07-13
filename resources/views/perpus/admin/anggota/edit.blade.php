@extends('perpus.layout')
@section('content')
<div class="page-header">
    <div>
        <h1>Edit Anggota</h1>
        <p class="page-description">Ubah data anggota perpustakaan.</p>
    </div>
</div>
<div class="card">
    <form method="post" action="/admin/anggota/{{ $anggota->id_anggota }}" class="form-grid">
        @csrf
        @method('PUT')
        <div class="form-group"><label>Username</label><input type="text" name="username_siswa" value="{{ $anggota->siswa->username_siswa ?? $anggota->username_anggota }}" maxlength="10" required></div>
        <div class="form-group"><label>Nama</label><input type="text" name="nama_siswa" value="{{ $anggota->siswa->nama_siswa ?? '' }}" maxlength="50" required></div>
        <div class="form-group"><label>No. Telp</label><input type="text" name="no_telp" value="{{ $anggota->siswa->no_telp ?? '' }}" maxlength="12" required></div>
        <div class="form-group"><label>Alamat</label><input type="text" name="alamat" value="{{ $anggota->siswa->alamat ?? '' }}" maxlength="50" required></div>
        <div class="form-group"><label>Kelas</label><input type="text" name="kelas" value="{{ $anggota->siswa->kelas ?? '' }}" maxlength="4" required></div>
        <div>
            <button class="btn">Simpan</button>
            <a href="/admin/anggota" class="btn" style="background-color: #6c757d;">Batal</a>
        </div>
    </form>
</div>
@endsection
