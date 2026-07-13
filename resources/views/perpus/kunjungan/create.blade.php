@extends('perpus.layout')
@section('content')
<div class="page-header">
    <div>
        <h1>Tambah Kunjungan</h1>
        <p class="page-description">Catat kunjungan anggota ke perpustakaan dengan cepat.</p>
    </div>
</div>
<div class="card">
    <form method="post" action="/kunjungan" class="form-grid">
        @csrf
        <div class="form-group"><label>Pilih Anggota</label><select name="id_anggota" required>@foreach($anggota as $a)<option value="{{ $a->id_anggota }}">{{ $a->username_anggota }}</option>@endforeach</select></div>
        <div class="form-group"><label>Tanggal</label><input type="date" name="tgl_kunjungan"></div>
        <div><button class="btn">Simpan</button></div>
    </form>
</div>
@endsection