@extends('perpus.layout')
@section('content')
<div class="page-header">
    <div>
        <h1>Edit Kunjungan</h1>
        <p class="page-description">Ubah data kunjungan yang sudah tersimpan.</p>
    </div>
</div>
<div class="card">
    <form method="post" action="/kunjungan/{{ $kunjungan->id_kunjungan }}" class="form-grid">
        @csrf
        @method('PUT')
        <div class="form-group"><label>Pilih Anggota</label><select name="id_anggota" required>@foreach($anggota as $a)<option value="{{ $a->id_anggota }}" @if($a->id_anggota == $kunjungan->id_anggota) selected @endif>{{ $a->username_anggota }}</option>@endforeach</select></div>
        <div class="form-group"><label>Tanggal</label><input type="date" name="tgl_kunjungan" value="{{ $kunjungan->tgl_kunjungan }}"></div>
        <div>
            <button class="btn">Simpan</button>
            <a href="/kunjungan" class="btn" style="background-color: #6c757d;">Batal</a>
        </div>
    </form>
</div>
@endsection
