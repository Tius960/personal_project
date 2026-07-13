@extends('perpus.layout')
@section('content')
<div class="page-header">
    <div>
        <h1>Daftar Buku</h1>
        <p class="page-description">Lihat koleksi buku yang tersedia untuk anggota perpustakaan.</p>
    </div>
</div>
<div class="card">
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Pengarang</th>
                <th>Penerbit</th>
                <th>Tahun</th>
                <th>Jumlah</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($buku as $b)
            <tr>
                <td>{{ $b->judul_buku }}</td>
                <td>{{ $b->pengarang_buku }}</td>
                <td>{{ $b->penerbit_buku }}</td>
                <td>{{ $b->tahun_terbit }}</td>
                <td>{{ $b->jumlah_buku }}</td>
                <td>
                    @if($b->jumlah_buku > 0)
                        <span style="display:inline-block;padding:6px 10px;border-radius:999px;background:#dff3e8;color:#1e7e34;font-weight:600;">Tersedia</span>
                    @else
                        <span style="display:inline-block;padding:6px 10px;border-radius:999px;background:#f8d7da;color:#b42318;font-weight:600;">Habis</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection