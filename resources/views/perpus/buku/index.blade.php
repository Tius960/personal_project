@extends('perpus.layout')
@section('content')
<div class="page-header">
    <div>
        <h1>Daftar Buku</h1>
        <p class="page-description">Kelola koleksi buku perpustakaan dan lihat detail setiap buku.</p>
    </div>
    <a class="btn" href="/buku/create">Tambah Buku</a>
</div>
<div class="card">
    <table>
        <thead>
            <tr><th>Judul</th><th>Pengarang</th><th>Penerbit</th><th>Tahun</th><th>Jumlah</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @foreach($buku as $b)
            <tr>
                <td>{{ $b->judul_buku }}</td>
                <td>{{ $b->pengarang_buku }}</td>
                <td>{{ $b->penerbit_buku }}</td>
                <td>{{ $b->tahun_terbit }}</td>
                <td>{{ $b->jumlah_buku }}</td>
                <td style="display: flex; gap: 8px;">
                    <a href="/buku/{{ $b->id_buku }}/edit" class="btn" style="padding: 5px 10px; font-size: 12px;">Edit</a>
                    <form method="post" action="/buku/{{ $b->id_buku }}" style="margin: 0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn" style="padding: 5px 10px; font-size: 12px; background-color: #dc3545;" onclick="return confirm('Yakin ingin menghapus buku ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection