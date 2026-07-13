@extends('perpus.layout')
@section('content')
<div class="page-header">
    <div>
        <h1>Isi Kunjungan</h1>
        <p class="page-description">Catat kunjungan anggota ke perpustakaan dengan cepat.</p>
    </div>
</div>
<div class="card">
    <form method="post" action="/siswa/kunjungan" class="form-grid">
        @csrf
        <div class="form-group">
            <label>Username Siswa</label>
            <input type="text" name="username_siswa" value="{{ old('username_siswa') }}" maxlength="10" required>
            @error('username_siswa')
                <span class="text-error">{{ $message }}</span>
            @enderror
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password_siswa" maxlength="8" required>
            @error('password_siswa')
                <span class="text-error">{{ $message }}</span>
            @enderror
        </div>
        <div><button class="btn">Simpan</button></div>
    </form>
</div>
@endsection