@extends('perpus.layout')
@section('content')
<div class="page-header">
    <div>
        <h1>Riwayat Peminjaman</h1>
        <p class="page-description">Lihat riwayat peminjaman berdasarkan anggota yang dipilih.</p>
    </div>
</div>
<div class="card">
    <table>
        <thead>
            <tr><th>Buku</th><th>Keterangan</th><th>Tgl Pinjam</th><th>Tgl Kembali</th></tr>
        </thead>
        <tbody>
            @foreach($pinjam as $p)
            <tr>
                <td>{{ $buku[$p->id_buku] ?? $p->id_buku }}</td>
                <td>{{ $detailKeterangan[$p->id_pinjam] ?? '-' }}</td>
                <td>{{ $p->tgl_pinjam }}</td>
                <td>{{ $p->tgl_pengembalian }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection