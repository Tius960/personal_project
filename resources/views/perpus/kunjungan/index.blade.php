@extends('perpus.layout')
@section('content')
<div class="page-header">
    <div>
        <h1>Daftar Kunjungan</h1>
        <p class="page-description">Lihat catatan kunjungan anggota ke perpustakaan.</p>
    </div>
    <a class="btn" href="/kunjungan/create">Tambah Kunjungan</a>
</div>
<div class="card">
    <table>
        <thead>
            <tr><th>Username</th><th>Nama</th><th>Tanggal</th></tr>
        </thead>
        <tbody>
            @foreach($kunj as $k)
            <tr>
                <td>{{ $k->anggota->username_anggota ?? $k->id_anggota }}</td>
                <td>{{ $k->anggota->siswa->nama_siswa ?? '-' }}</td>
                <td>{{ $k->tgl_kunjungan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection