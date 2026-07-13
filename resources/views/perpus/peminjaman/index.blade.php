@extends('perpus.layout')
@section('content')
<div class="page-header">
    <div>
        <h1>Daftar Peminjaman</h1>
        <p class="page-description">Lihat semua peminjaman dan status pengembalian buku.</p>
    </div>
    <a class="btn" href="/peminjaman/create">Tambah Peminjaman</a>
</div>
<div class="card">
    <table>
        <thead>
            <tr><th>Username</th><th>Nama</th><th>Buku</th><th>Jumlah</th><th>Tgl Pinjam</th><th>Tgl Kembali</th></tr>
        </thead>
        <tbody>
            @foreach($pinjam as $p)
            <tr>
                <td>{{ $p->anggota->username_anggota ?? $p->id_anggota }}</td>
                <td>{{ $p->anggota->siswa->nama_siswa ?? '-' }}</td>
                <td>{{ $p->buku->judul_buku ?? $p->id_buku }}</td>
                <td>{{ $p->detail->jumlah_pinjam ?? 1 }}</td>
                <td>{{ $p->tgl_pinjam }}</td>
                <td>{{ $p->tgl_pengembalian }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection