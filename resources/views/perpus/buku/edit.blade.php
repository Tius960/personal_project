@extends('perpus.layout')
@section('content')
<div class="page-header">
    <div>
        <h1>Edit Buku</h1>
        <p class="page-description">Ubah data buku yang sudah tersimpan.</p>
    </div>
</div>
<div class="card">
    <form method="post" action="/buku/{{ $buku->id_buku }}" class="form-grid">
        @csrf
        @method('PUT')
        <div class="form-group"><label>Judul</label><input type="text" name="judul_buku" value="{{ $buku->judul_buku }}" maxlength="50" required></div>
        <div class="form-group"><label>Pengarang</label><input type="text" name="pengarang_buku" value="{{ $buku->pengarang_buku }}" maxlength="20" required></div>
        <div class="form-group"><label>Penerbit</label><input type="text" name="penerbit_buku" value="{{ $buku->penerbit_buku }}" maxlength="20" required></div>
        <div class="form-group"><label>Tahun</label><input type="text" name="tahun_terbit" value="{{ $buku->tahun_terbit }}" maxlength="4" pattern="\d{4}" inputmode="numeric" required></div>
        <div class="form-group"><label>Jumlah</label><input type="text" name="jumlah_buku" value="{{ $buku->jumlah_buku }}" maxlength="2" pattern="\d{1,2}" inputmode="numeric" required></div>
        <div>
            <button class="btn">Simpan</button>
            <a href="/buku" class="btn" style="background-color: #6c757d;">Batal</a>
        </div>
    </form>
</div>
@endsection
