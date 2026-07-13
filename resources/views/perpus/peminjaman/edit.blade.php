@extends('perpus.layout')
@section('content')
<div class="page-header">
    <div>
        <h1>Edit Peminjaman</h1>
        <p class="page-description">Ubah data peminjaman yang sudah tersimpan.</p>
    </div>
</div>
<div class="card">
    <form method="post" action="/peminjaman/{{ $pinjam->id_pinjam }}" class="form-grid">
        @csrf
        @method('PUT')
        <div class="form-group"><label>Pilih Anggota</label><select name="id_anggota" required>@foreach($anggota as $a)<option value="{{ $a->id_anggota }}" @if($a->id_anggota == $pinjam->id_anggota) selected @endif>{{ $a->username_anggota }}</option>@endforeach</select></div>
        <div class="form-group"><label>Pilih Buku</label><select name="id_buku" required>@foreach($buku as $b)<option value="{{ $b->id_buku }}" @if($b->id_buku == $pinjam->id_buku) selected @endif>{{ $b->judul_buku }}</option>@endforeach</select></div>
        <div class="form-group"><label>Tanggal Pinjam</label><input type="date" name="tgl_pinjam" value="{{ $pinjam->tgl_pinjam }}" required></div>
        <div class="form-group"><label>Keterangan</label><textarea name="keterangan" rows="5" maxlength="50" placeholder="Masukkan catatan peminjaman" style="min-height:120px;">{{ $detail->keterangan ?? '' }}</textarea></div>
        <div>
            <button class="btn">Simpan</button>
            <a href="/peminjaman" class="btn" style="background-color: #6c757d;">Batal</a>
        </div>
    </form>
</div>
@endsection
